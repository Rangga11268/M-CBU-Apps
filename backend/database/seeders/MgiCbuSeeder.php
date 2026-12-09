<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Bus;
use App\Models\Payment;
use App\Models\Route;
use App\Models\RouteStop;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MgiCbuSeeder extends Seeder
{
    public function run(): void
    {
        // Demo users
        User::firstOrCreate(
            ['email' => 'passenger@cbu.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'passenger',
            ]
        );

        User::firstOrCreate(
            ['email' => 'crew@cbu.test'],
            [
                'name' => 'Kondektur CBU',
                'phone' => '081298765432',
                'password' => Hash::make('password'),
                'role' => 'crew',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@cbu.test'],
            [
                'name' => 'Admin MGI-CBU',
                'phone' => '081200001111',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $layout22 = [
            'config' => '2-2',
            'rows' => 10,
            'has_toilet' => true,
            'toilet_position' => 'rear_left',
            'seats' => collect(range(1, 10))->flatMap(fn ($r) => [
                "{$r}A", "{$r}B", "{$r}C", "{$r}D",
            ])->values()->all(),
        ];

        $layout23 = [
            'config' => '2-3',
            'rows' => 11,
            'has_toilet' => false,
            'seats' => collect(range(1, 11))->flatMap(fn ($r) => [
                "{$r}A", "{$r}B", "{$r}C", "{$r}D", "{$r}E",
            ])->values()->all(),
        ];

        $mgiAc = Bus::firstOrCreate(
            ['fleet_code' => 'MGI-01'],
            [
                'plate_number' => 'D 7501 AA',
                'operator_brand' => 'MGI',
                'bus_class' => 'AC Bisnis 2-2',
                'total_seats' => 40,
                'description' => 'Armada MGI AC Bisnis 2-2 dengan port USB dan bagasi luas.',
                'facilities' => ['AC', 'Reclining Seat', 'USB', 'Bagasi'],
                'seat_layout' => $layout22,
            ]
        );

        $cbuBisnis = Bus::firstOrCreate(
            ['fleet_code' => 'CBU-01'],
            [
                'plate_number' => 'D 7601 BB',
                'operator_brand' => 'CBU',
                'bus_class' => 'AC Bisnis 2-2',
                'total_seats' => 40,
                'description' => 'Armada CBU AC Bisnis 2-2 dilengkapi toilet dan stopkontak.',
                'facilities' => ['AC', 'Toilet', 'Reclining Seat', 'Power Outlet'],
                'seat_layout' => $layout22,
            ]
        );

        $cbuEko = Bus::firstOrCreate(
            ['fleet_code' => 'CBU-02'],
            [
                'plate_number' => 'E 7702 CC',
                'operator_brand' => 'CBU',
                'bus_class' => 'AC Ekonomi 2-3',
                'total_seats' => 50,
                'description' => 'Armada CBU AC Ekonomi 2-3 hemat untuk perjalanan harian.',
                'facilities' => ['AC', 'Bagasi'],
                'seat_layout' => $layout23,
            ]
        );

        $routesData = [
            ['Bandung', 'Bogor', 180, 95000, $mgiAc->id, ['Terminal Leuwipanjang', 'Rest Area KM 125'], ['Terminal Baranangsiang']],
            ['Bandung', 'Cileungsi', 180, 95000, $mgiAc->id, ['Terminal Leuwipanjang'], ['Cibubur Junction', 'Terminal Cileungsi']],
            ['Bandung', 'Depok', 180, 95000, $mgiAc->id, ['Terminal Leuwipanjang', 'GT Pasirkoja'], ['Lenteng Agung', 'Terminal Margonda Depok', 'Terminal Jatijajar']],
            ['Bandung', 'Cibinong', 180, 95000, $mgiAc->id, ['Terminal Leuwipanjang'], ['GT Citeureup', 'Terminal Cibinong']],
            ['Bandung', 'Leuwiliang', 210, 100000, $mgiAc->id, ['Terminal Leuwipanjang'], ['Sentul City', 'Terminal Leuwiliang']],
            ['Bandung', 'Sukabumi', 180, 50000, $mgiAc->id, ['Terminal Leuwipanjang', 'Padalarang'], ['Cianjur', 'Terminal Sukabumi']],
            ['Garut', 'Bogor', 240, 110000, $mgiAc->id, ['Terminal Guntur Garut', 'Nagreg'], ['Terminal Baranangsiang']],
            ['Pelabuhan Ratu', 'Bogor', 180, 60000, $mgiAc->id, ['Terminal Palabuhanratu', 'Cikembang'], ['Cibadak', 'Terminal Baranangsiang']],
            ['Pelabuhan Ratu', 'Sukabumi', 120, 45000, $mgiAc->id, ['Terminal Palabuhanratu', 'Cikembang'], ['Terminal Sukabumi']],
            ['Sumber', 'Cikarang', 210, 95000, $cbuEko->id, ['Terminal Sumber Cirebon', 'Kadipaten'], ['Cikopo', 'Terminal Cikarang']],
            ['Sumedang', 'Bekasi', 180, 90000, $cbuBisnis->id, ['Terminal Ciakar Sumedang', 'Jatinangor'], ['Cileunyi', 'Terminal Bekasi']],
            ['Sumedang', 'Kp. Rambutan', 210, 100000, $cbuBisnis->id, ['Terminal Ciakar Sumedang', 'Jatinangor'], ['Pasar Rebo', 'Terminal Kp. Rambutan']],
            ['Wado', 'Bekasi', 210, 100000, $cbuBisnis->id, ['Wado', 'Terminal Ciakar Sumedang'], ['GT Bekasi Timur', 'Terminal Bekasi']],
            ['Wado', 'Kp. Rambutan', 240, 110000, $cbuBisnis->id, ['Wado', 'Terminal Ciakar Sumedang'], ['Pasar Rebo', 'Terminal Kp. Rambutan']],
        ];

        $dates = [now()->startOfDay(), now()->addDay()->startOfDay()];
        $times = ['06:00', '09:00', '13:00', '17:00'];

        foreach ($routesData as [$origin, $dest, $duration, $price, $busId, $pickups, $dropoffs]) {
            $route = Route::firstOrCreate(
                ['origin_city' => $origin, 'destination_city' => $dest],
                ['estimated_duration_minutes' => $duration, 'is_active' => true]
            );

            if ($route->stops()->count() === 0) {
                $seq = 1;
                foreach ($pickups as $i => $stop) {
                    RouteStop::create([
                        'route_id' => $route->id,
                        'stop_name' => $stop,
                        'stop_type' => 'pickup',
                        'sequence_order' => $seq++,
                        'offset_minutes' => $i * 20,
                    ]);
                }
                foreach ($dropoffs as $i => $stop) {
                    RouteStop::create([
                        'route_id' => $route->id,
                        'stop_name' => $stop,
                        'stop_type' => 'dropoff',
                        'sequence_order' => $seq++,
                        'offset_minutes' => $duration - ((count($dropoffs) - 1 - $i) * 15),
                    ]);
                }
            }

            foreach ($dates as $date) {
                foreach ($times as $time) {
                    $departure = $date->copy()->setTimeFromTimeString($time);
                    Schedule::firstOrCreate(
                        ['route_id' => $route->id, 'bus_id' => $busId, 'departure_at' => $departure],
                        [
                            'arrival_estimate_at' => $departure->copy()->addMinutes($duration),
                            'price' => $price,
                            'status' => 'scheduled',
                        ]
                    );
                }
        }
        }

        // Sample bookings for demo dashboard & reports
        if (Booking::count() === 0) {
            $passenger = User::where('email', 'passenger@cbu.test')->first();
            $schedules = Schedule::with('route.stops')->limit(4)->get();
            $statuses = ['paid', 'checked_in', 'pending_payment', 'paid'];

            foreach ($schedules as $idx => $sch) {
                $pickup = $sch->route->stops->where('stop_type', 'pickup')->first();
                $dropoff = $sch->route->stops->where('stop_type', 'dropoff')->first();
                if (! $passenger || ! $pickup || ! $dropoff) {
                    continue;
                }

                $code = 'CBU-' . now()->format('Ymd') . '-DM0' . ($idx + 1);
                $status = $statuses[$idx] ?? 'paid';
                $booking = Booking::create([
                    'booking_code' => $code,
                    'user_id' => $passenger->id,
                    'schedule_id' => $sch->id,
                    'pickup_stop_id' => $pickup->id,
                    'dropoff_stop_id' => $dropoff->id,
                    'total_amount' => $sch->price,
                    'status' => $status,
                    'locked_until' => $status === 'pending_payment' ? now()->addMinutes(15) : null,
                    'qr_token' => hash('sha256', $code),
                ]);

                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'schedule_id' => $sch->id,
                    'seat_number' => ($idx + 1) . 'A',
                    'passenger_name' => $passenger->name,
                    'passenger_phone' => $passenger->phone ?? '081234567890',
                    'passenger_gender' => $idx % 2 === 0 ? 'L' : 'P',
                ]);

                Payment::create([
                    'booking_id' => $booking->id,
                    'gateway_reference' => 'SIM-DEMO-' . ($idx + 1),
                    'payment_method' => 'qris',
                    'amount' => $sch->price,
                    'status' => in_array($status, ['paid', 'checked_in']) ? 'settlement' : 'pending',
                    'paid_at' => in_array($status, ['paid', 'checked_in']) ? now() : null,
                ]);
            }
        }
    }
}
