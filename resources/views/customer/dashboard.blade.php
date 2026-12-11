@extends('layouts.app')@section('content')
<div class="container py-4"><h1>Halo, {{ auth()->user()->name }}!</h1>
@if($tickets->isNotEmpty())<div class="tip mb-3">Kamu punya <strong>{{ $tickets->where('status','Valid')->count() }}</strong> e-ticket aktif. <a href="{{ route('tickets.index') }}">Lihat &amp; unduh tiket &rarr;</a></div>@endif
@if(auth()->user()->hasRole('customer'))<div class="tip mb-3">Mau menjual tiket acaramu sendiri? <a href="{{ route('organizer.register') }}">Daftar jadi organizer &rarr;</a></div>@endif
<h2 class="h4">Pesanan Saya</h2>
@forelse($bookings as $b)<div class="scallop mb-2 d-flex justify-content-between"><div><strong>{{ $b->booking_code }}</strong> · {{ $b->event->title }}<br>Total Rp{{ number_format($b->total_amount,0,',','.') }}
@if($b->status=='Pending')<br><span class="countdown" data-t="{{ $b->expired_at->toIso8601String() }}"></span> batas bayar · <a href="{{ route($b->terms_accepted_at ? 'payments.show' : 'checkout.show',$b->booking_code) }}">{{ $b->terms_accepted_at ? 'Bayar sekarang' : 'Lengkapi data peserta' }}</a>@endif
@if($b->status=='Paid')<br><a href="{{ route('tickets.index') }}">Lihat e-ticket</a>@endif</div><span class="badge-status align-self-center">{{ $b->status }}</span></div>
@empty<div class="paper">Belum ada pesanan. <a href="/events">Cari acara</a>.</div>@endforelse</div>
<script>document.querySelectorAll('.countdown').forEach(el=>{const t=new Date(el.dataset.t);const f=()=>{let d=t-new Date();if(d<=0){el.textContent='habis';return}el.textContent=Math.floor(d/6e4)+' mnt '+Math.floor(d%6e4/1e3)+' dtk'};f();setInterval(f,1000)})</script>
@endsection
