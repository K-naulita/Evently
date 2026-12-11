@extends('layouts.app')@section('title','Daftar Organizer')@section('content')
<div class="container py-4" style="max-width:760px">
  <h1>Daftar Jadi Organizer</h1>
  <p class="small">Isi data organisasimu. Admin akan memverifikasinya sebelum acaramu bisa diajukan untuk tayang. Selama menunggu, kamu bisa menyimpan acara sebagai draft.</p>
  <form method="POST" action="{{ route('organizer.register.store') }}" enctype="multipart/form-data" class="organizer-form">@csrf
    @guest
      <div class="paper mb-3"><h2 class="h5">Akun</h2><div class="row g-2">
        <div class="col-md-6"><label class="small">Nama</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
        <div class="col-md-6"><label class="small">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
        <div class="col-md-4"><label class="small">No. HP</label><input name="phone" class="form-control" value="{{ old('phone') }}" required></div>
        <div class="col-md-4"><label class="small">Password (min 8)</label><input type="password" name="password" class="form-control" required></div>
        <div class="col-md-4"><label class="small">Ulangi password</label><input type="password" name="password_confirmation" class="form-control" required></div>
      </div><div class="form-hint">Sudah punya akun? <a href="/login">Masuk</a> dulu, datamu tidak perlu diisi ulang.</div></div>
    @else
      <div class="tip mb-3">Mendaftar sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}). Kamu tetap bisa membeli tiket dengan akun ini.</div>
    @endguest

    <div class="paper mb-3"><h2 class="h5">Organisasi</h2><div class="row g-2">
      <div class="col-md-7"><label class="small">Nama organisasi / penyelenggara</label><input name="org_name" class="form-control" value="{{ old('org_name') }}" required maxlength="120"></div>
      <div class="col-md-5"><label class="small">Kontak organisasi</label><input name="contact_phone" class="form-control" value="{{ old('contact_phone') }}" required maxlength="20"></div>
      <div class="col-12"><label class="small">Dokumen legalitas (KTP/KTM, SK, atau akta) — PDF/JPG/PNG, maks 2 MB</label><input type="file" name="legal_doc" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required></div>
    </div></div>

    <div class="paper mb-3"><h2 class="h5">Rekening pencairan</h2><div class="row g-2">
      <div class="col-md-3"><label class="small">Bank</label><input name="bank_name" class="form-control" value="{{ old('bank_name') }}" placeholder="BCA" required maxlength="40"></div>
      <div class="col-md-5"><label class="small">Nama pemilik rekening</label><input name="bank_account_name" class="form-control" value="{{ old('bank_account_name') }}" required maxlength="100"></div>
      <div class="col-md-4"><label class="small">Nomor rekening</label><input name="bank_account_no" class="form-control" value="{{ old('bank_account_no') }}" inputmode="numeric" required></div>
    </div><div class="form-hint">Nomor rekening disimpan terenkripsi dan hanya dipakai untuk pencairan dana.</div></div>

    <button class="btn btn-nectar btn-lg">Kirim pendaftaran</button>
  </form>
</div>
@endsection
