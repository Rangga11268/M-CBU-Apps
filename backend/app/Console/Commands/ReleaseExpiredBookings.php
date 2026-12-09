<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class ReleaseExpiredBookings extends Command
{
    protected $signature = 'bookings:release-expired';

    protected $description = 'Melepas kursi dari booking pending_payment yang sudah melewati batas waktu 15 menit';

    public function handle(): int
    {
        $unpaidCount = Booking::where('status', 'pending_payment')
            ->where('locked_until', '<=', now())
            ->update(['status' => 'expired']);

        $forfeitedCount = Booking::where('status', 'paid')
            ->whereHas('schedule', fn ($q) => $q->where('departure_at', '<', today()))
            ->update(['status' => 'expired']);

        $this->info("Released {$unpaidCount} unpaid and {$forfeitedCount} forfeited booking(s).");

        return self::SUCCESS;
    }
}
