<?php
namespace App\Http\Controllers;

use App\Models\{CheckIn, EventStaff};
use App\Services\CheckInService;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function __construct(private CheckInService $svc) {}

    public function index()
    {
        $events = $this->svc->eventsFor(auth()->user());
        $gates = EventStaff::where('staff_id', auth()->id())->pluck('gate', 'event_id');
        return view('checkin.index', ['events' => $events, 'gates' => $gates]);
    }

    public function validateTicket(Request $r)
    {
        $d = $r->validate(['code' => 'required|string|max:100', 'session_id' => 'required|integer', 'gate' => 'nullable|string|max:60']);
        return response()->json($this->svc->scan($d['code'], (int) $d['session_id'], $r->user(), $d['gate'] ?? null));
    }

    /** Riwayat check-in terakhir pada sesi terpilih (untuk panel riwayat scanner). */
    public function history(Request $r)
    {
        $sid = (int) $r->query('session_id');
        abort_unless($this->svc->eventsFor($r->user())->flatMap->sessions->contains('id', $sid), 403);
        $rows = CheckIn::with('eTicket.attendee')->where('event_session_id', $sid)->latest('checkin_time')->take(20)->get()
            ->map(fn ($c) => ['name' => $c->eTicket->attendee->holder_name, 'code' => $c->eTicket->ticket_code, 'time' => $c->checkin_time->format('H:i:s'), 'gate' => $c->gate]);
        return response()->json([
            'rows' => $rows,
            'total' => CheckIn::where('event_session_id', $sid)->count(),
        ]);
    }
}
