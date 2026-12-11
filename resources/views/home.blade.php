@extends('layouts.app')@section('content')
<section class="container hero py-5"><div class="row align-items-center g-4"><div class="col-md-7">
<div class="small text-uppercase">(Platform event &amp; tiket)</div>
<h1>Acara Impianmu,<br>Tiketnya Manis!</h1>
<p>Temukan seminar, workshop, kompetisi, konser, dan bazar. Pesan tiket, bayar, dan masuk dengan QR Code.</p>
<form action="/events" class="d-flex gap-2"><input name="q" class="form-control" placeholder="Cari acara..."><button class="btn btn-nectar">Cari</button></form></div>
<div class="col-md-5 text-center"><span class="sticker pink hand fs-3">catch me<br>if you can!</span></div></div></section>
<section class="band-red" id="jadwal"><div class="container"><div class="paper">
<p class="text-center small text-uppercase mb-0">Acara yang bisa kamu hadiri</p><h2 class="text-center mb-4">MINGGU INI</h2>
<div class="table-responsive"><table class="week w-100"><tr>
@forelse($thisWeek as $e)<td><div class="small">{{ $e->start_date->format('D, d M') }}</div><a href="/events/{{ $e->slug }}" class="text-reset">{{ $e->title }}</a></td>
@empty<td>Belum ada acara pekan ini</td>@endforelse</tr></table></div></div></div></section>
<section class="container py-5"><h2>Kategori</h2><div class="d-flex flex-wrap gap-2 mb-4">
@foreach($categories as $c)<a class="btn btn-lav" href="/events?category={{ $c->id }}">{{ $c->category_name }}</a>@endforeach</div>
<h2>Acara Terbaru</h2><div class="row g-3">@foreach($latest as $e)<div class="col-md-4">@include('events._card',['e'=>$e])</div>@endforeach</div></section>
<section class="band-lav"><div class="container text-center"><div class="paper"><h2>Punya acara? Jadi organizer!</h2><p>Kelola acara, jual tiket, dan pantau peserta dalam satu tempat.</p><a href="/register" class="btn btn-nectar">DAFTAR SEKARANG</a></div></div></section>
@endsection
