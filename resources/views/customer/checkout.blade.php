@extends('layouts.app')@section('title','Checkout '.$b->booking_code)@section('content')
@php $rp = fn($n) => 'Rp'.number_format($n,0,',','.'); @endphp
<div class="container py-4" style="max-width:820px">
  <h1>Data Peserta</h1>
  <div class="tip mb-3">Kuota sudah dipegang untukmu. Selesaikan sebelum <strong>{{ $b->expired_at->format('H:i') }}</strong> — sisa <span class="countdown" data-t="{{ $b->expired_at->toIso8601String() }}"></span>.</div>
  <div class="paper mb-3"><strong>{{ $b->event->title }}</strong> <span class="small">· {{ $b->booking_code }}</span>
    @foreach($b->items as $i)<div class="small d-flex justify-content-between"><span>{{ $i->ticketType->name }} × {{ $i->quantity }}</span><span>{{ $rp($i->subtotal) }}</span></div>@endforeach
    @if($b->service_fee)<div class="small d-flex justify-content-between"><span>Biaya layanan</span><span>{{ $rp($b->service_fee) }}</span></div>@endif
    <div class="d-flex justify-content-between fw-bold border-top mt-2 pt-2"><span>Total</span><span>{{ $b->total_amount ? $rp($b->total_amount) : 'Gratis' }}</span></div></div>

  <form method="POST" action="{{ route('checkout.finalize',$b->booking_code) }}" class="organizer-form">@csrf
    @foreach($slots as $k => $s)
      <div class="scallop mb-3">
        <strong>Tiket {{ $k+1 }}</strong> <span class="badge-status">{{ $s['type'] }}</span>
        <div class="row g-2 mt-1">
          <div class="col-md-5"><label class="small">Nama sesuai identitas</label><input name="attendees[{{ $k }}][name]" class="form-control" value="{{ old("attendees.$k.name", $k===0 ? auth()->user()->name : '') }}" required maxlength="100"></div>
          <div class="col-md-4"><label class="small">Email</label><input type="email" name="attendees[{{ $k }}][email]" class="form-control" value="{{ old("attendees.$k.email", $k===0 ? auth()->user()->email : '') }}" required></div>
          <div class="col-md-3"><label class="small">No. HP (opsional)</label><input name="attendees[{{ $k }}][phone]" class="form-control" value="{{ old("attendees.$k.phone", $k===0 ? auth()->user()->phone : '') }}"></div>
          @foreach($b->event->questions as $q)
            <div class="col-md-6"><label class="small">{{ $q->label }} @if($q->is_required)<span class="text-danger">*</span>@endif</label>
              @if($q->type==='select')
                <select name="answers[{{ $k }}][{{ $q->id }}]" class="form-select"><option value="">— pilih —</option>@foreach($q->choices() as $c)<option @selected(old("answers.$k.{$q->id}")===$c)>{{ $c }}</option>@endforeach</select>
              @else
                <input name="answers[{{ $k }}][{{ $q->id }}]" class="form-control" maxlength="255" value="{{ old("answers.$k.{$q->id}") }}">
              @endif</div>
          @endforeach
        </div>
      </div>
    @endforeach

    <div class="paper mb-3">
      <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="terms" value="1" id="terms" required><label class="form-check-label" for="terms">Saya setuju dengan syarat dan ketentuan acara. @if($b->event->terms)<em class="small">{{ $b->event->terms }}</em>@endif</label></div>
      <label class="small" for="captcha">Berapa {{ $captcha }} ?</label>
      <input id="captcha" name="captcha" type="number" class="form-control" style="max-width:140px" required autocomplete="off">
    </div>
    <button class="btn btn-nectar btn-lg">{{ $b->total_amount ? 'Lanjut ke pembayaran' : 'Ambil tiket gratis' }}</button>
  </form>
</div>
<script>document.querySelectorAll('.countdown').forEach(el=>{const t=new Date(el.dataset.t);const f=()=>{let d=t-new Date();if(d<=0){el.textContent='habis — muat ulang halaman';return}el.textContent=Math.floor(d/6e4)+' menit '+Math.floor(d%6e4/1e3)+' detik'};f();setInterval(f,1000)})</script>
@endsection
