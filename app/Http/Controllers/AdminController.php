<?php
namespace App\Http\Controllers;

use App\Models\{ActivityLog, Booking, CheckIn, ETicket, Event, EventCategory, OrganizerProfile, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $paid = Booking::where('status', 'Paid');
        $days = collect(range(6, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $sales = $days->map(fn ($d) => (int) Booking::where('status', 'Paid')->whereBetween('paid_at', [$d, $d->copy()->endOfDay()])->sum('total_amount'));

        return view('admin.dashboard', [
            'stats' => [
                'Pengguna'            => User::count(),
                'Acara tayang'        => Event::public()->count(),
                'Acara menunggu review' => Event::where('status', 'Pending Review')->count(),
                'Organizer menunggu'  => OrganizerProfile::where('verification_status', 'pending')->count(),
                'Booking lunas'       => (clone $paid)->count(),
                'Pendapatan kotor'    => 'Rp' . number_format((clone $paid)->sum('total_amount'), 0, ',', '.'),
                'E-ticket terbit'     => ETicket::count(),
                'Check-in'            => CheckIn::count(),
            ],
            'labels' => $days->map(fn ($d) => $d->format('d M'))->all(),
            'sales'  => $sales->all(),
            'recent' => Booking::with(['event', 'user'])->latest()->take(8)->get(),
        ]);
    }

    /* ---------- Verifikasi organizer & review acara ---------- */

    public function review()
    {
        return view('admin.review', [
            'organizers' => OrganizerProfile::with('user')->where('verification_status', 'pending')->get(),
            'events'     => Event::with(['organizer', 'category', 'ticketTypes'])->where('status', 'Pending Review')->latest()->get(),
        ]);
    }

    /** Dokumen legalitas hanya bisa dibuka Admin (disk privat). */
    public function legalDoc(OrganizerProfile $organizer)
    {
        abort_unless($organizer->legal_doc && \Illuminate\Support\Facades\Storage::exists($organizer->legal_doc), 404);
        return \Illuminate\Support\Facades\Storage::download($organizer->legal_doc);
    }

    public function verifyOrganizer(Request $r, OrganizerProfile $organizer)
    {
        $r->validate(['decision' => 'required|in:verified,rejected']);
        $organizer->update(['verification_status' => $r->decision, 'verified_at' => $r->decision === 'verified' ? now() : null]);
        ActivityLog::record('organizer.' . $r->decision, "Organizer #{$organizer->id} {$organizer->org_name}");
        return back()->with('ok', "Organizer {$organizer->org_name}: {$r->decision}.");
    }

    public function reviewEvent(Request $r, Event $event)
    {
        $r->validate(['decision' => 'required|in:approve,reject', 'note' => 'required_if:decision,reject|nullable|max:500'], ['note.required_if' => 'Catatan wajib diisi saat menolak acara.']);
        abort_unless($event->status === 'Pending Review', 422, 'Acara ini tidak sedang menunggu review.');
        if ($r->decision === 'approve') {
            abort_unless($event->organizer->isVerified(), 422, 'Organizer belum terverifikasi.');
            $event->update(['review_status' => 'approved', 'status' => 'Published', 'review_note' => $r->note]);
        } else {
            $event->update(['review_status' => 'rejected', 'status' => 'Draft', 'review_note' => $r->note]);
        }
        ActivityLog::record('event.' . $r->decision, "Acara #{$event->id} {$event->title}");
        return back()->with('ok', $r->decision === 'approve' ? "\"{$event->title}\" disetujui dan tayang." : "\"{$event->title}\" ditolak dan dikembalikan ke draft.");
    }

    /* ---------- Pengguna ---------- */

    public function users(Request $r)
    {
        $users = User::with('role')->when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->when($r->role, fn ($q, $v) => $q->whereHas('role', fn ($x) => $x->where('role_name', $v)))->orderBy('id')->paginate(15)->withQueryString();
        return view('admin.users', ['users' => $users, 'roles' => Role::all()]);
    }

    public function storeUser(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'required|max:20', 'password' => 'required|min:8', 'role_id' => 'required|exists:roles,id']);
        $u = User::create($d);
        ActivityLog::record('user.create', "User #{$u->id} {$u->email}");
        return back()->with('ok', "Akun {$u->email} dibuat.");
    }

    public function toggleUser(User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Tidak bisa menonaktifkan akun sendiri.');
        $user->update(['status' => $user->status === 'active' ? 'inactive' : 'active']);
        ActivityLog::record('user.toggle', "User #{$user->id} -> {$user->status}");
        return back()->with('ok', "Akun {$user->email} sekarang {$user->status}.");
    }

    /* ---------- Kategori ---------- */

    public function categories()
    {
        return view('admin.categories', ['categories' => EventCategory::withCount('events')->get()]);
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['category_name' => 'required|max:60|unique:event_categories,category_name']);
        EventCategory::create($d + ['slug' => Str::slug($d['category_name'])]);
        ActivityLog::record('category.create', $d['category_name']);
        return back()->with('ok', 'Kategori ditambahkan.');
    }

    public function updateCategory(Request $r, EventCategory $category)
    {
        $d = $r->validate(['category_name' => "required|max:60|unique:event_categories,category_name,{$category->id}"]);
        $category->update($d + ['slug' => Str::slug($d['category_name'])]);
        ActivityLog::record('category.update', "#{$category->id} {$d['category_name']}");
        return back()->with('ok', 'Kategori diperbarui.');
    }

    public function destroyCategory(EventCategory $category)
    {
        if ($category->events()->exists()) return back()->withErrors('Kategori masih dipakai acara, tidak bisa dihapus.');
        $category->delete();
        ActivityLog::record('category.delete', "#{$category->id} {$category->category_name}");
        return back()->with('ok', 'Kategori dihapus.');
    }

    /* ---------- Transaksi ---------- */

    public function bookings(Request $r)
    {
        $rows = Booking::with(['event', 'user'])->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->when($r->q, fn ($q, $v) => $q->where('booking_code', 'like', "%$v%"))->latest()->paginate(15)->withQueryString();
        return view('admin.bookings', ['bookings' => $rows]);
    }

    /** Admin membatalkan pesanan (anti-calo): tiket Cancelled, kuota kembali. */
    public function cancelBooking(Booking $booking)
    {
        abort_unless(in_array($booking->status, ['Pending', 'Paid']), 422, 'Hanya booking Pending/Paid yang bisa dibatalkan.');
        DB::transaction(function () use ($booking) {
            $b = Booking::lockForUpdate()->with('items')->find($booking->id);
            $col = $b->status === 'Paid' ? 'sold_qty' : 'reserved_qty';
            foreach ($b->items as $i) DB::table('ticket_types')->where('id', $i->ticket_type_id)->decrement($col, $i->quantity);
            ETicket::whereIn('attendee_id', DB::table('attendees')->whereIn('booking_item_id', $b->items->pluck('id'))->pluck('id'))->update(['status' => 'Cancelled']);
            $b->update(['status' => 'Cancelled']);
        });
        ActivityLog::record('booking.cancel', "Booking {$booking->booking_code}");
        return back()->with('ok', "Booking {$booking->booking_code} dibatalkan. Refund diproses manual.");
    }
}
