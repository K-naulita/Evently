<?php
use Illuminate\Support\Facades\Schedule;

// Batalkan booking yang lewat batas bayar (FR-034). Produksi: cron `* * * * * php artisan schedule:run`
Schedule::command('bookings:expire')->everyMinute();
