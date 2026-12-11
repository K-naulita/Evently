<?php
namespace App\Services;

use App\Models\{Attendee, Booking, ETicket};
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Terbitkan satu e-ticket per peserta. Idempoten: peserta yang sudah
     * punya tiket dilewati, jadi aman dipanggil ulang (webhook ganda).
     */
    public function issue(Booking $b): void
    {
        $b->loadMissing('items.attendees.eTicket', 'user');

        foreach ($b->items as $item) {
            // Booking lama/tanpa data peserta: pakai data pembeli.
            if ($item->attendees->isEmpty()) {
                for ($i = 0; $i < $item->quantity; $i++) {
                    $item->attendees()->create([
                        'holder_name' => $b->user->name, 'holder_email' => $b->user->email, 'holder_phone' => $b->user->phone,
                    ]);
                }
                $item->load('attendees.eTicket');
            }
            foreach ($item->attendees as $a) {
                if ($a->eTicket) continue;
                ETicket::create([
                    'attendee_id' => $a->id,
                    'ticket_code' => $this->uniqueCode(),
                    'qr_token'    => Str::random(40),
                    'status'      => 'Valid',
                    'issued_at'   => now(),
                ]);
            }
        }
    }

    private function uniqueCode(): string
    {
        do { $code = 'TKT-' . strtoupper(Str::random(8)); } while (ETicket::where('ticket_code', $code)->exists());
        return $code;
    }

    /** Isi QR hanya token acak; semua keputusan diambil di server. */
    public function qrSvgDataUri(ETicket $t, int $size = 220): string
    {
        $svg = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size($size)->margin(1)->errorCorrection('M')->generate($t->qr_token);
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /** Tiket milik user (lewat booking Paid), lengkap dengan relasinya. */
    public function forUser(int $userId)
    {
        return ETicket::with(['attendee.item.ticketType', 'attendee.item.booking.event', 'checkIns'])
            ->whereHas('attendee.item.booking', fn ($q) => $q->where('user_id', $userId)->where('status', 'Paid'))
            ->latest('issued_at')->get();
    }
}
