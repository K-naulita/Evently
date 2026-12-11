<?php
namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Console\Command;

// Jadwalkan di routes/console.php:  Schedule::command('bookings:expire')->everyMinute();
class ExpireBookings extends Command
{
    protected $signature = 'bookings:expire';
    protected $description = 'Batalkan booking Pending yang lewat batas bayar dan kembalikan kuota';

    public function handle(BookingService $svc): int
    {
        $n = 0;
        Booking::where('status', 'Pending')->where('expired_at', '<=', now())->each(function ($b) use ($svc, &$n) {
            $svc->expireIfNeeded($b);
            $n++;
        });
        $this->info("$n booking kedaluwarsa diproses.");
        return self::SUCCESS;
    }
}
