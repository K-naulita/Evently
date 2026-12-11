<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','EVENTLY')</title>
<link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/nectar.css') }}" rel="stylesheet"></head><body>
<header class="topbar"><div class="container d-flex flex-wrap justify-content-between align-items-center">
<nav><a href="/events">Cari Acara</a><a href="/#jadwal">Minggu Ini</a></nav>
<a class="brand" href="/" style="font-size:1.9rem;letter-spacing:0;text-transform:none">evently</a>
<nav>@auth
@php($role = auth()->user()->role->role_name)
@if($role==='customer')<a href="{{ route('tickets.index') }}">Tiket Saya</a>@endif
@if(in_array($role,['admin','organizer']))<a href="{{ route('checkin.index') }}">Scanner</a>@endif
<a href="{{ route(auth()->user()->home()) }}">{{ $role==='staff' ? 'Scanner' : 'Dashboard' }}</a>
<form method="POST" action="/logout" class="d-inline">@csrf<button class="btn btn-link p-0 text-decoration-none" style="font-size:.8rem;color:var(--maroon)">KELUAR</button></form>
@else<a href="/login">Masuk</a><a href="/register">Daftar</a>@endauth</nav></div></header>
@if(session('ok'))<div class="container mt-3"><div class="alert alert-success">{{ session('ok') }}</div></div>@endif
@if(session('err'))<div class="container mt-3"><div class="alert alert-danger">{{ session('err') }}</div></div>@endif
@if($errors->any())<div class="container mt-3"><div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
@yield('content')
<div class="checker mt-5"></div><footer class="py-4 text-center small">© 2026 EVENTLY · Kartika Nana Naulita &amp; Via Hana Nurma Putri</footer>
</body></html>
