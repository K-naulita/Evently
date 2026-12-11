@extends('layouts.app')@section('title','Tiket Saya')@section('content')
<div class="container py-4">
  <a href="{{ route('customer.dashboard') }}" class="small">&larr; Pesanan saya</a>
  <h1 class="mt-2">Tiket Saya</h1>
  @forelse($tickets as $t)
    @php($ev = $t->attendee->item->booking->event)
    <div class="ticket-card mb-3">
      <div id="qr-{{ $t->id }}" class="qr-box" data-payload="{{ $t->qr_token }}" style="width:130px;height:130px"></div>
      <div class="flex-grow-1">
        <span class="badge-status">{{ $t->attendee->item->ticketType->name }}</span>
        <h2 class="h4 mb-0 mt-1">{{ $ev->title }}</h2>
        <div class="small">{{ $ev->start_date->format('d M Y H:i') }} · {{ $ev->mode==='online' ? 'Daring' : $ev->venue.', '.$ev->city }}</div>
        <div class="mt-2"><strong>{{ $t->attendee->holder_name }}</strong><br><span class="small">Kode: {{ $t->ticket_code }}</span></div>
        @if($t->status==='Cancelled')<span class="badge-status mt-1 d-inline-block">Dibatalkan</span>
        @elseif($t->checkIns->isNotEmpty())<span class="badge-status mt-1 d-inline-block">Sudah dipakai {{ $t->checkIns->first()->checkin_time->format('d M H:i') }}</span>@endif
      </div>
      @if($t->status!=='Cancelled')<a class="btn btn-nectar" href="{{ route('tickets.pdf',$t->ticket_code) }}">Unduh PDF</a>@endif
    </div>
  @empty
    <div class="paper">Belum ada tiket. E-ticket muncul di sini setelah pembayaran berhasil. <a href="/events">Cari acara</a>.</div>
  @endforelse
</div>
<script src="{{ asset('vendor/qrcode.js') }}"></script>
<script>
document.querySelectorAll('.qr-box').forEach(el=>{const q=qrcode(0,'M');q.addData(el.dataset.payload);q.make();el.innerHTML=q.createSvgTag({cellSize:4,margin:0,scalable:true});const s=el.querySelector('svg');s.style.width='130px';s.style.height='130px'});
</script>
@endsection
