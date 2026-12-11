<?php
namespace App\Http\Controllers;

use App\Models\{Booking, TicketType};
use App\Services\{BookingService, TicketService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(private BookingService $bookings, private TicketService $tickets) {}

    public function dashboard()
    {
        $bookings = Booking::with('event')->where('user_id', auth()->id())->latest()->get();
        $bookings->each(fn ($b) => $this->bookings->expireIfNeeded($b));
        return view('customer.dashboard', [
            'bookings' => $bookings,
            'tickets'  => $this->tickets->forUser(auth()->id()),
        ]);
    }

    /** Langkah 1: pilih tiket, kuota direservasi atomik, booking Pending dibuat. */
    public function store(Request $r)
    {
        $r->validate(['event_id' => 'required|exists:events,id', 'qty' => 'required|array']);
        $qty = array_filter(array_map('intval', $r->qty), fn ($v) => $v > 0);
        abort_if(!$qty, 422, 'Pilih minimal satu tiket.');
        abort_if(array_sum($qty) > 4, 422, 'Maksimal 4 tiket per transaksi.');

        try {
            $b = DB::transaction(function () use ($r, $qty) {
                $sub = 0; $items = [];
                foreach ($qty as $id => $n) {
                    // Reservasi atomik sesuai PRD 5.1
                    $ok = DB::update("UPDATE ticket_types SET reserved_qty=reserved_qty+? WHERE id=? AND event_id=? AND status='active' AND NOW() BETWEEN sale_start AND sale_end AND (quota-reserved_qty-sold_qty)>=? AND ?<=max_per_order", [$n, $id, $r->event_id, $n, $n]);
                    if (!$ok) throw new \RuntimeException('Kuota tidak cukup atau penjualan ditutup.');
                    $t = TicketType::find($id);
                    $items[] = ['ticket_type_id' => $id, 'quantity' => $n, 'unit_price' => $t->price, 'subtotal' => $t->price * $n];
                    $sub += $t->price * $n;
                }
                $fee = $sub > 0 ? 5000 : 0;
                $b = Booking::create([
                    'booking_code' => 'EVT-' . strtoupper(Str::random(8)), 'user_id' => auth()->id(), 'event_id' => $r->event_id,
                    'subtotal' => $sub, 'service_fee' => $fee, 'total_amount' => $sub + $fee,
                    'status' => 'Pending', 'expired_at' => now()->addMinutes(15),
                ]);
                $b->items()->createMany($items);
                return $b;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors($e->getMessage());
        }
        return redirect()->route('checkout.show', $b->booking_code);
    }

    private function pending(string $code): Booking
    {
        $b = Booking::with(['event.questions', 'items.ticketType'])->where('booking_code', $code)->where('user_id', auth()->id())->firstOrFail();
        $this->bookings->expireIfNeeded($b);
        return $b;
    }

    /** Satu baris per tiket yang dibeli: [nama jenis tiket, id item]. */
    private function slots(Booking $b): array
    {
        $slots = [];
        foreach ($b->items as $item) {
            for ($i = 0; $i < $item->quantity; $i++) $slots[] = ['item' => $item, 'type' => $item->ticketType->name];
        }
        return $slots;
    }

    /** Langkah 2: data peserta, formulir kustom, CAPTCHA, persetujuan. */
    public function checkout(string $code)
    {
        $b = $this->pending($code);
        if ($b->status !== 'Pending') return redirect()->route('customer.dashboard')->with('err', 'Pesanan ini sudah tidak bisa diproses (kedaluwarsa atau sudah dibayar).');

        $a = random_int(1, 9); $c = random_int(1, 9);
        session(['captcha_answer' => $a + $c]);
        return view('customer.checkout', ['b' => $b, 'slots' => $this->slots($b), 'captcha' => "$a + $c"]);
    }

    /** Simpan peserta; acara gratis langsung terbit, berbayar lanjut ke pembayaran. */
    public function finalize(Request $r, string $code)
    {
        $b = $this->pending($code);
        if ($b->status !== 'Pending') return redirect()->route('customer.dashboard')->with('err', 'Pesanan ini sudah kedaluwarsa.');

        $r->validate([
            'attendees'         => 'required|array',
            'attendees.*.name'  => 'required|max:100',
            'attendees.*.email' => 'required|email|max:150',
            'attendees.*.phone' => 'nullable|max:20',
            'terms'             => 'accepted',
            'captcha'           => 'required|integer',
        ], [
            'attendees.*.name.required'  => 'Nama peserta wajib diisi untuk setiap tiket.',
            'attendees.*.email.required' => 'Email peserta wajib diisi untuk setiap tiket.',
            'attendees.*.email.email'    => 'Format email peserta tidak valid.',
            'terms.accepted'             => 'Setujui syarat dan ketentuan dulu.',
        ]);
        if ((int) $r->captcha !== (int) session('captcha_answer')) {
            return back()->withInput()->withErrors(['captcha' => 'Jawaban CAPTCHA salah.']);
        }

        $slots = $this->slots($b);
        foreach (array_keys($slots) as $k) {
            if (!isset($r->attendees[$k])) return back()->withInput()->withErrors('Data peserta belum lengkap: isi satu data untuk setiap tiket.');
        }
        $answers = $r->input('answers', []);
        foreach ($slots as $k => $s) {
            foreach ($b->event->questions as $q) {
                $v = trim((string) ($answers[$k][$q->id] ?? ''));
                if ($q->is_required && $v === '') {
                    throw ValidationException::withMessages(["answers.$k.{$q->id}" => "Tiket " . ($k + 1) . ": \"{$q->label}\" wajib diisi."]);
                }
                if ($q->type === 'select' && $v !== '' && !in_array($v, $q->choices(), true)) {
                    throw ValidationException::withMessages(["answers.$k.{$q->id}" => "Tiket " . ($k + 1) . ": pilihan \"{$q->label}\" tidak valid."]);
                }
            }
        }

        DB::transaction(function () use ($b, $slots, $r, $answers) {
            // Kirim ulang form = ganti data peserta lama (belum ada tiket karena belum Paid).
            foreach ($b->items as $item) $item->attendees()->delete();
            foreach ($slots as $k => $s) {
                $a = $s['item']->attendees()->create([
                    'holder_name' => $r->attendees[$k]['name'], 'holder_email' => $r->attendees[$k]['email'], 'holder_phone' => $r->attendees[$k]['phone'] ?? null,
                ]);
                foreach ($b->event->questions as $q) {
                    $v = trim((string) ($answers[$k][$q->id] ?? ''));
                    if ($v !== '') $a->answers()->create(['event_question_id' => $q->id, 'answer' => $v]);
                }
            }
            $b->update(['terms_accepted_at' => now()]);
        });
        session()->forget('captcha_answer');

        if ($b->total_amount == 0) {
            $this->bookings->markPaid($b, 'free');
            return redirect()->route('tickets.index')->with('ok', 'Booking ' . $b->booking_code . ' berhasil. E-ticket kamu sudah terbit.');
        }
        return redirect()->route('payments.show', $b->booking_code);
    }
}
