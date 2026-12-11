@extends('layouts.app')@section('title','Verifikasi & Review')@section('content')
<div class="container py-4">
  <h1>Verifikasi &amp; Review</h1>
  @include('partials.admin-nav')

  <h2 class="h4">Organizer menunggu verifikasi</h2>
  @forelse($organizers as $o)
    <div class="scallop mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div><strong>{{ $o->org_name }}</strong><br><span class="small">{{ $o->user->name }} · {{ $o->user->email }} · kontak {{ $o->contact_phone ?: $o->user->phone }}</span><br>
        <span class="small">Rekening: {{ $o->bank_name ?: '—' }} a.n. {{ $o->bank_account_name ?: '—' }}@if($o->legal_doc) · <a href="{{ route('admin.organizers.legal',$o) }}">Lihat dokumen legalitas</a>@endif</span></div>
      <form method="POST" action="{{ route('admin.organizers.verify',$o) }}" class="d-flex gap-2">@csrf
        <button name="decision" value="verified" class="btn btn-nectar btn-sm">Verifikasi</button>
        <button name="decision" value="rejected" class="btn btn-lav btn-sm">Tolak</button></form>
    </div>
  @empty<div class="paper mb-4">Tidak ada organizer yang menunggu.</div>@endforelse

  <h2 class="h4 mt-4">Acara menunggu review</h2>
  @forelse($events as $e)
    <div class="scallop mb-3">
      <div class="d-flex flex-wrap justify-content-between gap-2">
        <div><strong>{{ $e->title }}</strong> <span class="badge-status">{{ $e->category->category_name }}</span><br>
          <span class="small">{{ $e->organizer->org_name }} · {{ $e->start_date->format('d M Y H:i') }} · {{ $e->mode==='online' ? 'Daring' : $e->venue.', '.$e->city }}</span></div>
        <div class="small text-end">@foreach($e->ticketTypes as $t){{ $t->name }}: {{ $t->price ? 'Rp'.number_format($t->price,0,',','.') : 'Gratis' }} × {{ $t->quota }}<br>@endforeach</div>
      </div>
      <p class="small mt-2 mb-2">{{ \Illuminate\Support\Str::limit($e->description, 220) }}</p>
      @unless($e->organizer->isVerified())<div class="tip mb-2">Organizer belum terverifikasi — verifikasi dulu sebelum menyetujui acara.</div>@endunless
      <form method="POST" action="{{ route('admin.events.review',$e) }}" class="row g-2 align-items-end">@csrf
        <div class="col-md-7"><label class="small">Catatan (wajib bila ditolak)</label><input name="note" class="form-control form-control-sm" maxlength="500"></div>
        <div class="col-md-5 d-flex gap-2"><button name="decision" value="approve" class="btn btn-nectar btn-sm" @disabled(!$e->organizer->isVerified())>Setujui &amp; tayangkan</button><button name="decision" value="reject" class="btn btn-lav btn-sm">Tolak</button></div>
      </form>
    </div>
  @empty<div class="paper">Tidak ada acara yang menunggu review.</div>@endforelse
</div>
@endsection
