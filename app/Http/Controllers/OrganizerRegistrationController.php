<?php
namespace App\Http\Controllers;

use App\Models\{OrganizerProfile, Role, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

/** Pendaftaran organizer (FR-064): tamu mendaftar sekaligus membuat akun; customer cukup melengkapi profil. */
class OrganizerRegistrationController extends Controller
{
    private function guardRole(): void
    {
        $u = auth()->user();
        abort_if($u && !in_array($u->role->role_name, ['customer', 'organizer'], true), 403, 'Peran akunmu tidak bisa mendaftar sebagai organizer.');
    }

    public function create()
    {
        $this->guardRole();
        if (auth()->user()?->organizerProfile) return redirect()->route('organizer.dashboard');
        return view('organizer.register');
    }

    public function store(Request $r)
    {
        $this->guardRole();
        $user = auth()->user();
        if ($user?->organizerProfile) return redirect()->route('organizer.dashboard');

        $rules = [
            'org_name'          => 'required|max:120',
            'contact_phone'     => 'required|max:20',
            'legal_doc'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'bank_name'         => 'required|max:40',
            'bank_account_name' => 'required|max:100',
            'bank_account_no'   => 'required|digits_between:6,25',
        ];
        if (!$user) $rules += ['name' => 'required|max:100', 'email' => 'required|email|unique:users', 'phone' => 'required|max:20', 'password' => 'required|min:8|confirmed'];

        $d = $r->validate($rules, [
            'required' => ':attribute wajib diisi.', 'mimes' => 'Dokumen harus PDF, JPG, atau PNG.', 'legal_doc.max' => 'Dokumen maksimal 2 MB.',
            'digits_between' => 'Nomor rekening hanya angka (6–25 digit).', 'email.unique' => 'Email sudah terdaftar. Masuk dulu, lalu daftar organizer dari akunmu.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], [
            'org_name' => 'Nama organisasi', 'contact_phone' => 'Kontak organisasi', 'legal_doc' => 'Dokumen legalitas', 'bank_name' => 'Nama bank',
            'bank_account_name' => 'Nama pemilik rekening', 'bank_account_no' => 'Nomor rekening', 'name' => 'Nama', 'email' => 'Email', 'phone' => 'No. HP', 'password' => 'Password',
        ]);

        DB::transaction(function () use ($r, $d, &$user) {
            $orgRole = Role::where('role_name', 'organizer')->value('id');
            if ($user) $user->update(['role_id' => $orgRole]);   // customer tetap bisa membeli tiket (lihat routes)
            else $user = User::create(['name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'], 'password' => $d['password'], 'role_id' => $orgRole]);

            OrganizerProfile::create([
                'user_id' => $user->id, 'org_name' => $d['org_name'], 'contact_phone' => $d['contact_phone'],
                'legal_doc' => $r->file('legal_doc')->store('legal-docs'), // disk privat, tidak bisa diakses publik
                'bank_name' => $d['bank_name'], 'bank_account_name' => $d['bank_account_name'], 'bank_account_no' => $d['bank_account_no'],
                'verification_status' => 'pending',
            ]);
        });

        if (!auth()->check()) { Auth::login($user); $r->session()->regenerate(); }
        return redirect()->route('organizer.dashboard')->with('ok', 'Pendaftaran terkirim. Admin akan memverifikasi organisasimu; sementara itu kamu sudah bisa menyimpan acara sebagai draft.');
    }
}
