<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    private function mine(string $code): Booking
    {
        return Booking::with(['event', 'items'])->where('booking_code', $code)->where('user_id', auth()->id())->firstOrFail();
    }

    public function show(string $code)
    {
        $b = $this->mine($code);
        $this->bookings->expireIfNeeded($b);
        if ($b->status === 'Pending' && !$b->terms_accepted_at) return redirect()->route('checkout.show', $code);

        $banks = [];
        foreach (config('evently.va_banks') as $bank => $prefix) {
            $banks[$bank] = $prefix . str_pad((string) $b->id, 10, '0', STR_PAD_LEFT);
        }
        return view('customer.pay', [
            'b'        => $b,
            'vaNumbers' => $banks,
            'transfer' => config('evently.bank_transfer'),
            'simulate' => config('evently.simulate_payment'),
            // Isi QR: pada produksi ganti dengan string QRIS dinamis dari payment gateway.
            'qrPayload' => 'EVENTLY|' . $b->booking_code . '|' . $b->total_amount,
        ]);
    }

    /** Mode demo: menggantikan webhook dari payment gateway. */
    public function simulatePaid(Request $r, string $code)
    {
        abort_unless(config('evently.simulate_payment'), 404);
        $r->validate(['method' => 'required|in:qris,va,transfer']);
        $b = $this->mine($code);
        $this->bookings->expireIfNeeded($b);

        // Tandai Paid + terbitkan e-ticket (idempoten). Pada produksi dipanggil dari webhook gateway.
        $ok = $this->bookings->markPaid($b, $r->method);

        return redirect()->route($ok ? 'tickets.index' : 'customer.dashboard')->with($ok ? 'ok' : 'err', $ok
            ? "Pembayaran {$b->booking_code} diterima. E-ticket kamu sudah terbit."
            : 'Pesanan ini sudah tidak bisa dibayar (kedaluwarsa atau sudah dibayar).');
    }
}
