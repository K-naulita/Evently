<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Event, EventCategory, EventStaff, OrganizerProfile, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrganizerController extends Controller
{
    private function profile(): OrganizerProfile
    {
        return auth()->user()->organizerProfile ?? abort(403, 'Profil organizer belum ada.');
    }

    public function dashboard()
    {
        $p = $this->profile();
        $events = Event::where('organizer_id', $p->id)
            ->withSum('ticketTypes as total_quota', 'quota')
            ->withSum('ticketTypes as total_sold', 'sold_qty')
            ->latest()->get();
        return view('organizer.dashboard', ['profile' => $p, 'events' => $events]);
    }

    public function create()
    {
        return view('organizer.create', ['profile' => $this->profile(), 'categories' => EventCategory::all()]);
    }

    public function store(Request $r)
    {
        $p = $this->profile();

        $d = $r->validate([
            'title'       => 'required|max:120',
            'category_id' => 'required|exists:event_categories,id',
            'description' => 'required|min:20',
            'mode'        => 'required|in:offline,online',
            'venue'       => 'required_if:mode,offline|nullable|max:150',
            'city'        => 'required_if:mode,offline|nullable|max:80',
            'start_date'  => 'required|date|after:now',
            'age_limit'   => 'nullable|integer|min:0|max:99',
            'terms'       => 'nullable|max:2000',
            'action'      => 'required|in:draft,submit',

            'tickets'                    => 'required|array|min:1',
            'tickets.*.name'             => 'required|max:60',
            'tickets.*.price'            => 'required|integer|min:0',
            'tickets.*.quota'            => 'required|integer|min:1',
            'tickets.*.max_per_order'    => 'nullable|integer|min:1|max:10',
            'tickets.*.sale_start'       => 'nullable|date',
            'tickets.*.sale_end'         => 'nullable|date',

            'questions'                  => 'nullable|array',
            'questions.*.label'          => 'required|max:100',
            'questions.*.type'           => 'required|in:text,select',
            'questions.*.options'        => 'required_if:questions.*.type,select|nullable|max:255',
        ], $this->messages(), $this->attributes());

        // Pilihan jawaban: minimal 2 supaya masuk akal sebagai "pilihan".
        $questions = [];
        foreach (array_values($d['questions'] ?? []) as $i => $q) {
            $opts = null;
            if ($q['type'] === 'select') {
                $list = array_values(array_filter(array_map('trim', explode(',', $q['options'] ?? ''))));
                if (count($list) < 2) {
                    throw ValidationException::withMessages(["questions.$i.options" => "Pertanyaan \"{$q['label']}\": isi minimal 2 pilihan, dipisah koma (mis. S, M, L)."]);
                }
                $opts = implode(',', $list);
            }
            $questions[] = ['label' => $q['label'], 'type' => $q['type'], 'options' => $opts, 'is_required' => !empty($q['required'])];
        }

        foreach (array_values($d['tickets']) as $i => $t) {
            if (!empty($t['sale_start']) && !empty($t['sale_end']) && strtotime($t['sale_end']) <= strtotime($t['sale_start'])) {
                throw ValidationException::withMessages(["tickets.$i.sale_end" => "Tiket \"{$t['name']}\": 'Selesai jual' harus setelah 'Mulai jual'."]);
            }
        }

        $submit = $d['action'] === 'submit';
        if ($submit && !$p->isVerified()) {
            return back()->withInput()->withErrors('Akun organizer kamu belum diverifikasi admin, jadi acara belum bisa diajukan. Simpan sebagai draft dulu.');
        }

        $online = $d['mode'] === 'online';
        $event = DB::transaction(function () use ($d, $p, $online, $submit, $questions) {
            $e = Event::create([
                'organizer_id' => $p->id,
                'category_id'  => $d['category_id'],
                'title'        => $d['title'],
                'slug'         => Str::slug($d['title']) . '-' . Str::lower(Str::random(5)),
                'description'  => $d['description'],
                'mode'         => $d['mode'],
                'venue'        => $online ? null : $d['venue'],
                'city'         => $online ? null : $d['city'],
                'start_date'   => $d['start_date'],
                'age_limit'    => (int) ($d['age_limit'] ?? 0),
                'terms'        => $d['terms'] ?? null,
                'status'       => $submit ? 'Pending Review' : 'Draft',
                'review_status' => 'pending',
            ]);
            foreach (array_values($d['tickets']) as $t) {
                $e->ticketTypes()->create([
                    'name'          => $t['name'],
                    'price'         => (int) $t['price'],
                    'quota'         => (int) $t['quota'],
                    // Kosong = dijual mulai sekarang sampai acara dimulai.
                    'sale_start'    => $t['sale_start'] ?: now(),
                    'sale_end'      => $t['sale_end'] ?: $d['start_date'],
                    'max_per_order' => (int) ($t['max_per_order'] ?: 4),
                    'status'        => 'active',
                ]);
            }
            // Satu sesi bawaan; check-in dicatat per sesi.
            $e->sessions()->create(['title' => 'Sesi utama', 'starts_at' => $d['start_date']]);
            if ($questions) $e->questions()->createMany($questions);
            return $e;
        });

        return redirect()->route('organizer.dashboard')->with('ok', $submit
            ? "Acara \"{$event->title}\" sudah diajukan. Tunggu persetujuan admin sebelum tayang."
            : "Draft \"{$event->title}\" tersimpan. Belum tayang dan belum diajukan ke admin.");
    }

    /** Acara milik organizer ini saja; milik orang lain -> 404. */
    private function ownEvent(int $id): Event
    {
        return Event::where('organizer_id', $this->profile()->id)->findOrFail($id);
    }

    public function attendees(Request $r, int $id)
    {
        $event = $this->ownEvent($id);
        $rows = $this->attendeeRows($event, $r->q);
        return view('organizer.attendees', ['event' => $event, 'rows' => $rows]);
    }

    public function exportAttendees(int $id)
    {
        $event = $this->ownEvent($id);
        $rows = $this->attendeeRows($event, null);
        $questions = $event->questions;
        return response()->streamDownload(function () use ($rows, $questions) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, array_merge(['Kode tiket', 'Nama', 'Email', 'HP', 'Jenis tiket', 'Booking', 'Hadir', 'Waktu check-in'], $questions->pluck('label')->all()));
            foreach ($rows as $a) {
                $ci = $a->eTicket->checkIns->first();
                $ans = $a->answers->pluck('answer', 'event_question_id');
                fputcsv($out, array_merge([
                    $a->eTicket->ticket_code, $a->holder_name, $a->holder_email, $a->holder_phone, $a->item->ticketType->name,
                    $a->item->booking->booking_code, $ci ? 'Ya' : 'Belum', $ci?->checkin_time->format('Y-m-d H:i:s'),
                ], $questions->map(fn ($q) => $ans[$q->id] ?? '')->all()));
            }
            fclose($out);
        }, 'peserta-' . $event->slug . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function attendeeRows(Event $event, ?string $q)
    {
        return \App\Models\Attendee::with(['eTicket.checkIns', 'item.ticketType', 'item.booking', 'answers'])
            ->whereHas('eTicket')
            ->whereHas('item.booking', fn ($b) => $b->where('event_id', $event->id)->where('status', 'Paid'))
            ->when($q, fn ($x, $v) => $x->where(fn ($w) => $w->where('holder_name', 'like', "%$v%")->orWhere('holder_email', 'like', "%$v%")
                ->orWhereHas('eTicket', fn ($t) => $t->where('ticket_code', 'like', "%$v%"))))
            ->orderBy('holder_name')->get();
    }

    public function staff(int $id)
    {
        $event = $this->ownEvent($id);
        return view('organizer.staff', ['event' => $event, 'assigned' => EventStaff::with('user')->where('event_id', $event->id)->get()]);
    }

    /** Buat akun panitia baru (atau tautkan akun panitia yang sudah ada) ke acara + pos check-in. */
    public function addStaff(Request $r, int $id)
    {
        $event = $this->ownEvent($id);
        $d = $r->validate(['email' => 'required|email', 'name' => 'nullable|max:100', 'phone' => 'nullable|max:20', 'password' => 'nullable|min:8', 'gate' => 'nullable|max:60']);

        $user = User::where('email', $d['email'])->first();
        if ($user && !$user->hasRole('staff')) return back()->withInput()->withErrors('Email itu sudah dipakai akun non-panitia.');
        if (!$user) {
            if (empty($d['name']) || empty($d['password'])) return back()->withInput()->withErrors('Akun baru: isi nama dan password sementara.');
            $user = User::create(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'] ?? '-', 'password' => $d['password'], 'role_id' => Role::where('role_name', 'staff')->value('id')]);
        }
        EventStaff::updateOrCreate(['event_id' => $event->id, 'staff_id' => $user->id], ['gate' => $d['gate'] ?? null, 'assigned_at' => now()]);
        ActivityLog::record('staff.assign', "Panitia {$user->email} -> acara #{$event->id}");
        return back()->with('ok', "{$user->name} ditugaskan ke \"{$event->title}\".");
    }

    public function removeStaff(int $id, int $staffId)
    {
        $event = $this->ownEvent($id);
        EventStaff::where('event_id', $event->id)->where('staff_id', $staffId)->delete();
        return back()->with('ok', 'Penugasan panitia dihapus.');
    }

    private function messages(): array
    {
        return [
            'required'        => ':attribute wajib diisi.',
            'required_if'     => ':attribute wajib diisi.',
            'integer'         => ':attribute harus berupa angka bulat.',
            'date'            => ':attribute bukan tanggal yang valid.',
            'after'           => ':attribute harus setelah waktu yang dibandingkan.',
            'exists'          => ':attribute tidak valid.',
            'in'              => ':attribute tidak valid.',
            'min.string'      => ':attribute minimal :min huruf.',
            'min.numeric'     => ':attribute minimal :min.',
            'min.array'       => 'Minimal ada :min :attribute.',
            'max.string'      => ':attribute maksimal :max huruf.',
            'max.numeric'     => ':attribute maksimal :max.',
            'start_date.after' => 'Tanggal & jam mulai harus di masa depan.',
        ];
    }

    private function attributes(): array
    {
        return [
            'title' => 'Nama acara', 'category_id' => 'Kategori', 'description' => 'Deskripsi',
            'mode' => 'Jenis acara', 'venue' => 'Nama tempat', 'city' => 'Kota',
            'start_date' => 'Tanggal & jam mulai', 'age_limit' => 'Batas usia', 'terms' => 'Ketentuan',
            'tickets' => 'tipe tiket',
            'tickets.*.name' => 'Nama tiket', 'tickets.*.price' => 'Harga tiket', 'tickets.*.quota' => 'Jumlah tiket',
            'tickets.*.max_per_order' => 'Maks. beli per transaksi',
            'tickets.*.sale_start' => 'Mulai jual', 'tickets.*.sale_end' => 'Selesai jual',
            'questions.*.label' => 'Pertanyaan', 'questions.*.type' => 'Jenis jawaban', 'questions.*.options' => 'Pilihan jawaban',
        ];
    }
}
