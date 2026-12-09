<?php

namespace Tests\Feature;

use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\MgiCbuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MgiCbuSeeder::class);
    }

    public function test_public_cities_and_schedules_can_be_fetched(): void
    {
        $this->getJson('/api/v1/cities')
            ->assertOk()
            ->assertJsonStructure(['origins', 'destinations']);

        $this->getJson('/api/v1/schedules?origin=Bandung&destination=Bogor')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_booking_locks_seat_prevents_double_booking_and_allows_crew_checkin(): void
    {
        $passenger = User::where('email', 'passenger@cbu.test')->firstOrFail();
        $crew = User::where('email', 'crew@cbu.test')->firstOrFail();
        $schedule = Schedule::with('route.stops')->where('departure_at', '>', now())->firstOrFail();
        $pickup = $schedule->route->stops->where('stop_type', 'pickup')->firstOrFail();
        $dropoff = $schedule->route->stops->where('stop_type', 'dropoff')->firstOrFail();

        $token = $passenger->createToken('test')->plainTextToken;

        // 1. Booking seat 9A succeeds
        $bookingRes = $this->withToken($token)->postJson('/api/v1/bookings', [
            'schedule_id' => $schedule->id,
            'pickup_stop_id' => $pickup->id,
            'dropoff_stop_id' => $dropoff->id,
            'payment_method' => 'qris',
            'seats' => [
                [
                    'seat_number' => '9A',
                    'passenger_name' => 'Budi Santoso',
                    'passenger_phone' => '081234567890',
                    'passenger_gender' => 'L',
                ],
            ],
        ]);

        $bookingRes->assertCreated();
        $bookingCode = $bookingRes->json('data.booking_code');
        $qrToken = $bookingRes->json('data.qr_token');

        // 2. Second booking on same seat 9A is rejected (409 Conflict)
        $this->withToken($token)->postJson('/api/v1/bookings', [
            'schedule_id' => $schedule->id,
            'pickup_stop_id' => $pickup->id,
            'dropoff_stop_id' => $dropoff->id,
            'seats' => [
                [
                    'seat_number' => '9A',
                    'passenger_name' => 'Orang Lain',
                    'passenger_phone' => '081200000000',
                    'passenger_gender' => 'P',
                ],
            ],
        ])->assertStatus(409);

        // 3. Simulate payment
        $this->withToken($token)
            ->postJson("/api/v1/bookings/{$bookingCode}/simulate-pay")
            ->assertOk()
            ->assertJsonPath('data.status', 'paid');

        // 4. Passenger cannot check-in
        $this->withToken($token)
            ->postJson('/api/v1/crew/check-in', ['qr_token' => $qrToken])
            ->assertStatus(403);

        // 5. Crew check-in succeeds
        $this->app['auth']->forgetGuards();
        $crewToken = $crew->createToken('crew')->plainTextToken;
        $this->withToken($crewToken)
            ->postJson('/api/v1/crew/check-in', ['qr_token' => $qrToken])
            ->assertOk()
            ->assertJsonPath('data.status', 'checked_in');
    }
}
