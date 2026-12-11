<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{Role, User, OrganizerProfile, EventCategory, Event, TicketType, EventStaff, EventQuestion};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'organizer', 'customer', 'staff'] as $r) Role::create(['role_name' => $r]);
        $mk = fn ($n, $e, $r) => User::create(['name' => $n, 'email' => $e, 'password' => 'password', 'phone' => '0811111111', 'role_id' => Role::where('role_name', $r)->value('id')]);
        $mk('Admin', 'admin@evently.test', 'admin');
        $o = $mk('Organizer', 'organizer@evently.test', 'organizer');
        $mk('Customer', 'customer@evently.test', 'customer');
        $staff = $mk('Panitia Gerbang A', 'staff@evently.test', 'staff');
        $o2 = $mk('Organizer Baru', 'organizer2@evently.test', 'organizer'); // belum diverifikasi: untuk demo halaman Verifikasi admin

        $op = OrganizerProfile::create(['user_id' => $o->id, 'org_name' => 'HMTC ITS', 'verification_status' => 'verified', 'verified_at' => now()]);
        OrganizerProfile::create(['user_id' => $o2->id, 'org_name' => 'Komunitas Baru', 'verification_status' => 'pending']);
        foreach (['Seminar', 'Workshop', 'Kompetisi', 'Konser', 'Bazar'] as $c) EventCategory::create(['category_name' => $c, 'slug' => strtolower($c)]);

        foreach ([['Seminar AI Nasional', 1, 'Surabaya', 2, 0], ['Workshop Laravel', 2, 'Surabaya', 3, 75000], ['Konser Kampus Manis', 4, 'Malang', 5, 150000], ['Bazar Permen', 5, 'Surabaya', 1, 0]] as [$t, $c, $city, $d, $p]) {
            $e = $this->event($op, $t, $c, $city, $d, $p, 'Published', 'approved');
            EventStaff::create(['event_id' => $e->id, 'staff_id' => $staff->id, 'gate' => 'Gerbang A', 'assigned_at' => now()]);
            if ($t === 'Workshop Laravel') {
                EventQuestion::create(['event_id' => $e->id, 'label' => 'Ukuran kaos', 'type' => 'select', 'options' => 'S,M,L,XL', 'is_required' => true]);
                EventQuestion::create(['event_id' => $e->id, 'label' => 'Asal instansi', 'type' => 'text', 'is_required' => false]);
            }
        }
        // Acara menunggu review admin (untuk demo).
        $this->event($op, 'Kompetisi Desain Poster', 3, 'Surabaya', 10, 25000, 'Pending Review', 'pending');
    }

    private function event($op, $title, $cat, $city, $days, $price, $status, $review): Event
    {
        $e = Event::create([
            'organizer_id' => $op->id, 'category_id' => $cat, 'title' => $title, 'slug' => Str::slug($title),
            'description' => 'Acara seru untuk semua. Deskripsi contoh.', 'venue' => 'Gedung Utama', 'city' => $city,
            'start_date' => now()->addDays($days)->setTime(15, 0), 'age_limit' => 0, 'terms' => 'Dilarang membawa barang berbahaya.',
            'status' => $status, 'review_status' => $review,
        ]);
        $e->sessions()->create(['title' => 'Sesi utama', 'starts_at' => $e->start_date]);
        TicketType::create(['event_id' => $e->id, 'name' => $price ? 'Regular' : 'Gratis', 'price' => $price, 'quota' => 50, 'sale_start' => now()->subDay(), 'sale_end' => now()->addDays(30)]);
        return $e;
    }
}
