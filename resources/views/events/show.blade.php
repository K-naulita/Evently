@extends('layouts.app')@section('title',$event->title)@section('content')<div class="container py-4"><div class="row g-4"><div class="col-lg-7">
<span class="badge-status">{{ $event->category->category_name }}</span><h1 class="mt-2">{{ $event->title }}</h1>
<p>{{ $event->description }}</p><p><strong>Lokasi:</strong> {{ $event->mode=='online' ? 'Daring' : $event->venue.', '.$event->city }}<br>
<strong>Tanggal:</strong> {{ $event->start_date->format('d M Y H:i') }}<br><strong>Mulai dalam:</strong> <span class="countdown" data-t="{{ $event->start_date->toIso8601String() }}"></span><br>
<strong>Organizer:</strong> {{ $event->organizer->org_name }}</p><h2 class="h4">Ketentuan</h2><p>Batas usia {{ $event->age_limit }}+. {{ $event->terms }}</p></div>
<div class="col-lg-5"><div class="paper"><h2 class="h4">Pilih Tiket</h2>
<form method="POST" action="{{ route('bookings.store') }}">@csrf<input type="hidden" name="event_id" value="{{ $event->id }}">
@foreach($event->ticketTypes as $t)@php($left=$t->available())<div class="d-flex justify-content-between align-items-center border-bottom py-2">
<div><strong>{{ $t->name }}</strong><br><span class="small">{{ $t->price?'Rp'.number_format($t->price,0,',','.'):'Gratis' }} ·
<span class="badge-status">{{ $left<=0?'Habis':($left<=$t->quota*0.1?'Terbatas':'Tersedia') }}</span> (sisa {{ max($left,0) }})</span></div>
<input type="number" min="0" max="{{ min($left,$t->max_per_order) }}" value="0" name="qty[{{ $t->id }}]" class="form-control" style="width:80px" @disabled($left<=0)></div>@endforeach
<button class="btn btn-nectar w-100 mt-3" @guest disabled @endguest>BELI TIKET</button>@guest<div class="small mt-2"><a href="/login">Masuk</a> dulu untuk membeli.</div>@endguest</form></div></div></div></div>
<script>document.querySelectorAll('.countdown').forEach(el=>{const t=new Date(el.dataset.t);setInterval(()=>{let d=t-new Date();if(d<0){el.textContent='Sudah dimulai';return}let h=Math.floor(d/36e5),m=Math.floor(d%36e5/6e4),s=Math.floor(d%6e4/1e3);el.textContent=Math.floor(h/24)+'h '+h%24+'j '+m+'m '+s+'d'},1000)})</script>@endsection
