<?php
namespace App\Services;

use App\Models\{CheckIn, ETicket, Event, EventSession, User};
use Illuminate\Database\QueryException;

class CheckInService
{
    /** Acara yang boleh dipindai oleh user ini. */
    public function eventsFor(User $u)
    {
        $q = Event::with('sessions')->whereIn('status', ['Published', 'Sold Out', 'Finished'])->orderBy('start_date');
        return match ($u->role->role_name) {
            'admin'     => $q->get(),
            'organizer' => $q->whereIn('organizer_id', $u->organizerProfile ? [$u->organizerProfile->id] : [])->get(),
            default     => $q->whereHas('staff', fn ($s) => $s->where('staff_id', $u->id))->get(),
        };
    }

    /**
     * Validasi QR/kode tiket. Hasil: status ok | used | invalid, beserta pesan.
     * Check-in dicatat atomik: unique (e_ticket_id, event_session_id) menolak pemindaian ganda.
     */
    public function scan(string $input, int $sessionId, User $staff, ?string $gate): array
    {
        $session = EventSession::with('event')->find($sessionId);
        if (!$session || !$this->eventsFor($staff)->contains('id', $session->event_id)) {
            return $this->result('invalid', 'Kamu tidak ditugaskan pada acara/sesi ini.');
        }

        $input = trim($input);
        $ticket = ETicket::with(['attendee.item.ticketType', 'attendee.item.booking'])
            ->where('qr_token', $input)->orWhere('ticket_code', strtoupper($input))->first();
        if (!$ticket) return $this->result('invalid', 'Tiket tidak dikenal.');

        $holder  = $ticket->attendee->holder_name;
        $type    = $ticket->attendee->item->ticketType->name;
        $booking = $ticket->attendee->item->booking;

        if ($booking->event_id !== $session->event_id) return $this->result('invalid', 'Tiket ini untuk acara lain.', $holder, $type);
        if ($booking->status !== 'Paid' || $ticket->status === 'Cancelled') return $this->result('invalid', 'Tiket dibatalkan atau belum lunas.', $holder, $type);

        try {
            CheckIn::create([
                'e_ticket_id' => $ticket->id, 'event_session_id' => $session->id,
                'staff_id' => $staff->id, 'gate' => $gate, 'checkin_time' => now(),
            ]);
        } catch (QueryException $e) {
            $prev = CheckIn::where('e_ticket_id', $ticket->id)->where('event_session_id', $session->id)->first();
            if (!$prev) throw $e;
            return $this->result('used', 'Sudah check-in pada ' . $prev->checkin_time->format('H:i:s') . ($prev->gate ? ' di pos ' . $prev->gate : '') . '.', $holder, $type);
        }
        return $this->result('ok', 'Tiket sah. Silakan masuk.', $holder, $type);
    }

    private function result(string $status, string $message, ?string $holder = null, ?string $type = null): array
    {
        return compact('status', 'message', 'holder', 'type');
    }
}
