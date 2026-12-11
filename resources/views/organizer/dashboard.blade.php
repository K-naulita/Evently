@extends('layouts.app')@section('title','Dashboard Organizer')@section('content')
@php
  $label = [
    'Draft'          => ['Draft',            'Baru disimpan, belum diajukan.'],
    'Pending Review' => ['Menunggu admin',   'Sedang dicek admin, belum tayang.'],
    'Published'      => ['Tayang',           'Sudah bisa dibeli pengunjung.'],
    'Sold Out'       => ['Habis',            'Semua tiket terjual.'],
    'Finished'       => ['Selesai',          'Acara sudah lewat.'],
    'Cancelled'      => ['Dibatalkan',       ''],
  ];
@endphp
<div class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div><h1 class="mb-0">Halo, {{ auth()->user()->name }}!</h1><div class="small">{{ $profile->org_name }}</div></div>
    <a href="{{ route('organizer.events.create') }}" class="btn btn-nectar">+ Buat acara baru</a>
  </div>

  @unless($profile->isVerified())
    <div class="tip mb-3"><strong>Akun belum diverifikasi admin.</strong> Kamu tetap bisa membuat acara dan menyimpannya sebagai draft, tapi belum bisa mengajukannya untuk tayang.</div>
  @endunless

  <div class="row g-3 mb-4">
    @foreach([['1','Buat acara','Isi info acara, tiket, dan (kalau perlu) pertanyaan untuk peserta.'],['2','Ajukan ke admin','Admin mengecek acaramu dulu sebelum tayang.'],['3','Tiket mulai dijual','Setelah disetujui, acara tampil di halaman Cari Acara.']] as [$n,$t,$d])
      <div class="col-md-4"><div class="scallop"><span class="step-no">{{ $n }}</span><strong>{{ $t }}</strong><div class="small mt-1">{{ $d }}</div></div></div>
    @endforeach
  </div>

  <h2 class="h4">Acara saya</h2>
  @forelse($events as $e)
    @php([$name,$hint]=$label[$e->status] ?? [$e->status,''])
    <div class="scallop mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
      <div>
        <strong>{{ $e->title }}</strong><br>
        <span class="small">{{ $e->start_date->format('d M Y H:i') }} · Tiket terjual {{ (int)$e->total_sold }}/{{ (int)$e->total_quota }}</span>
      </div>
      <div class="text-end"><span class="badge-status">{{ $name }}</span>@if($hint)<div class="small mt-1">{{ $hint }}</div>@endif
        @if($e->review_note && $e->review_status==='rejected')<div class="small mt-1 text-danger">Ditolak admin: {{ $e->review_note }}</div>@endif
        @if(in_array($e->status,['Published','Sold Out','Finished']))<div class="mt-1"><a class="chip text-decoration-none" href="{{ route('organizer.attendees',$e->id) }}">Peserta</a> <a class="chip text-decoration-none" href="{{ route('organizer.staff',$e->id) }}">Panitia</a></div>@endif</div>
    </div>
  @empty
    <div class="paper">Belum ada acara. Klik <strong>+ Buat acara baru</strong> untuk mulai — hanya butuh beberapa menit.</div>
  @endforelse
</div>
@endsection
