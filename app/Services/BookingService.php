<?php
namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function __construct(private TicketService $tickets) {}

    /** Batalkan booking yang lewat batas bayar dan kembalikan kuota. */
    public function expireIfNeeded(Booking $b): void
    {
        if ($b->status !== 'Pending' || $b->expired_at->isFuture()) return;
        DB::transaction(function () use ($b) {
            $fresh = Booking::lockForUpdate()->find($b->id);
            if ($fresh->status !== 'Pending') return;
            foreach ($fresh->items as $i) {
                DB::table('ticket_types')->where('id', $i->ticket_type_id)->decrement('reserved_qty', $i->quantity);
            }
            $fresh->update(['status' => 'Expired']);
        });
        $b->refresh();
    }

    /**
     * Pindahkan reservasi menjadi terjual, tandai Paid, terbitkan e-ticket.
     * Mengembalikan false bila booking sudah tidak Pending (idempoten).
     */
    public function markPaid(Booking $b, ?string $method = null): bool
    {
        return DB::transaction(function () use ($b, $method) {
            $fresh = Booking::lockForUpdate()->with('items')->find($b->id);
            if ($fresh->status !== 'Pending') return false;
            foreach ($fresh->items as $i) {
                DB::table('ticket_types')->where('id', $i->ticket_type_id)->update([
                    'reserved_qty' => DB::raw('reserved_qty - ' . (int) $i->quantity),
                    'sold_qty'     => DB::raw('sold_qty + ' . (int) $i->quantity),
                ]);
            }
            $fresh->update(['status' => 'Paid', 'payment_method' => $method, 'paid_at' => now()]);
            $this->tickets->issue($fresh);
            return true;
        });
    }
}
