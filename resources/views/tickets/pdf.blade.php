<!doctype html><html lang="id"><head><meta charset="utf-8"><title>E-ticket {{ $t->ticket_code }}</title>
<style>
  @page { margin: 0 }
  body { font-family: DejaVu Sans, sans-serif; color:#7A0F26; margin:0; background:#FDF6EC }
  .top { background:#FBC9D6; padding:22px 28px 16px; border-bottom:6px solid #C8282E }
  .brand { font-size:22px; font-weight:bold; letter-spacing:1px }
  .box { margin:22px 28px; border:2px dashed #7A0F26; border-radius:12px; padding:18px; background:#fff }
  h1 { font-size:20px; margin:0 0 6px }
  .muted { font-size:11px; color:#a4506a }
  .row td { vertical-align:top; padding:3px 0; font-size:12px }
  .lbl { font-size:9px; text-transform:uppercase; letter-spacing:1px; color:#a4506a }
  .code { font-size:16px; font-weight:bold; letter-spacing:2px; margin-top:6px }
  .foot { margin:0 28px; font-size:9px; color:#a4506a }
  .tag { display:inline-block; border:1px solid #7A0F26; border-radius:10px; padding:1px 8px; font-size:10px }
</style></head><body>
@php($ev = $t->attendee->item->booking->event)
<div class="top"><div class="brand">evently</div><div class="muted">E-ticket resmi · 1 tiket = 1 peserta</div></div>
<div class="box">
  <span class="tag">{{ $t->attendee->item->ticketType->name }}</span>
  <h1 style="margin-top:8px">{{ $ev->title }}</h1>
  <table width="100%" style="margin-top:8px"><tr class="row"><td width="60%">
    <div class="lbl">Tanggal &amp; waktu</div>{{ $ev->start_date->format('d M Y, H:i') }} WIB<br><br>
    <div class="lbl">Lokasi</div>{{ $ev->mode==='online' ? 'Daring' : $ev->venue.', '.$ev->city }}<br><br>
    <div class="lbl">Nama peserta</div><strong>{{ $t->attendee->holder_name }}</strong><br>{{ $t->attendee->holder_email }}<br><br>
    @foreach($t->attendee->answers as $a)<div class="lbl">{{ $a->question->label }}</div>{{ $a->answer }}<br>@endforeach
    <div class="lbl" style="margin-top:8px">Kode booking</div>{{ $t->attendee->item->booking->booking_code }}
  </td><td align="center">
    <img src="{{ $qr }}" width="170" height="170"><div class="code">{{ $t->ticket_code }}</div>
    <div class="muted">Tunjukkan QR ini ke panitia</div>
  </td></tr></table>
</div>
<div class="foot">Tiket hanya berlaku satu kali masuk per sesi dan terikat pada acara ini. Jangan bagikan QR kepada orang lain.@if($ev->age_limit) Batas usia {{ $ev->age_limit }}+.@endif @if($ev->terms) {{ $ev->terms }}@endif</div>
</body></html>
