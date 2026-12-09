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
        $count = Booking::where('status', 'pending_payment')
            ->where('locked_until', '<=', now())
            ->update(['status' => 'expired']);

        $this->info("Released {$count} expired booking(s).");

        return self::SUCCESS;
    }
}
