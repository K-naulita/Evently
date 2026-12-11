<?php
namespace App\Http\Controllers;

use App\Models\ETicket;
use App\Services\TicketService;
use Barryvdh\DomPDF\Facade\Pdf;

class ETicketController extends Controller
{
    public function __construct(private TicketService $tickets) {}

    public function index()
    {
        return view('tickets.index', ['tickets' => $this->tickets->forUser(auth()->id())]);
    }

    /** Unduh e-ticket PDF. Hanya pemilik booking (Paid) yang boleh. */
    public function pdf(string $code)
    {
        $t = ETicket::with(['attendee.item.ticketType', 'attendee.item.booking.event', 'attendee.answers.question'])
            ->where('ticket_code', $code)
            ->whereHas('attendee.item.booking', fn ($q) => $q->where('user_id', auth()->id())->where('status', 'Paid'))
            ->firstOrFail();

        $pdf = Pdf::loadView('tickets.pdf', ['t' => $t, 'qr' => $this->tickets->qrSvgDataUri($t)])->setPaper('a5', 'portrait');
        return $pdf->download("e-ticket-{$t->ticket_code}.pdf");
    }
}
