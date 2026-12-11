@extends('layouts.app')@section('title','Bayar '.$b->booking_code)@section('content')
@php $rp = fn($n) => 'Rp'.number_format($n,0,',','.'); @endphp
<div class="container py-4" style="max-width:760px">
  <a href="{{ route('customer.dashboard') }}" class="small">&larr; Pesanan saya</a>
  <h1 class="mt-2">Pembayaran</h1>

  <div class="paper mb-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
      <div><strong>{{ $b->event->title }}</strong><br><span class="small">Kode pesanan: {{ $b->booking_code }}</span></div>
      <div class="text-end"><div class="small">Total bayar</div>
        <div class="h3 mb-0">{{ $rp($b->total_amount) }}</div>
        <button type="button" class="chip" data-copy="{{ $b->total_amount }}">Salin nominal</button></div>
    </div>
    <hr>
    @foreach($b->items as $i)<div class="small d-flex justify-content-between"><span>{{ \App\Models\TicketType::find($i->ticket_type_id)->name }} × {{ $i->quantity }}</span><span>{{ $rp($i->subtotal) }}</span></div>@endforeach
    @if($b->service_fee)<div class="small d-flex justify-content-between"><span>Biaya layanan</span><span>{{ $rp($b->service_fee) }}</span></div>@endif
  </div>

  @if($b->status==='Pending')
    <div class="tip mb-3">Bayar sebelum <strong>{{ $b->expired_at->format('H:i') }}</strong> — sisa waktu <span class="countdown" data-t="{{ $b->expired_at->toIso8601String() }}"></span>. Lewat dari itu pesanan dibatalkan dan tiket dilepas kembali.</div>

    <ul class="nav nav-pills mb-3 gap-2" id="payTabs">
      <li><button type="button" class="btn btn-nectar btn-sm" data-tab="qris">QR / QRIS</button></li>
      <li><button type="button" class="btn btn-lav btn-sm" data-tab="va">Virtual Account</button></li>
      <li><button type="button" class="btn btn-lav btn-sm" data-tab="transfer">Transfer Bank</button></li>
    </ul>

    {{-- QRIS: langsung tampil --}}
    <div class="scallop mb-3 pay-panel" data-panel="qris">
      <h2 class="h5">Scan QR</h2>
      <p class="small">Buka aplikasi e-wallet atau m-banking apa saja yang mendukung QRIS, lalu scan kode ini. Nominal {{ $rp($b->total_amount) }}.</p>
      <div class="text-center"><div id="qr" class="d-inline-block bg-white p-3 rounded" data-payload="{{ $qrPayload }}"></div></div>
    </div>

    {{-- Virtual Account: pilih bank, nomor langsung tampil --}}
    <div class="scallop mb-3 pay-panel" data-panel="va" hidden>
      <h2 class="h5">Virtual Account</h2>
      <p class="small">Pilih bank, lalu bayar ke nomor VA di bawah lewat m-banking / ATM, menu <em>Transfer → Virtual Account</em>. Nominal otomatis {{ $rp($b->total_amount) }}.</p>
      @foreach($vaNumbers as $bank => $no)
        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom py-2">
          <div><strong>{{ $bank }}</strong><br><span class="h5 mb-0" style="letter-spacing:.05em">{{ $no }}</span></div>
          <button type="button" class="chip" data-copy="{{ $no }}">Salin nomor</button>
        </div>
      @endforeach
    </div>

    {{-- Transfer bank --}}
    <div class="scallop mb-3 pay-panel" data-panel="transfer" hidden>
      <h2 class="h5">Transfer Bank</h2>
      <p class="small">Transfer <strong>tepat {{ $rp($b->total_amount) }}</strong> ke rekening berikut. Tulis kode pesanan <strong>{{ $b->booking_code }}</strong> di berita transfer.</p>
      <div class="row g-2">
        <div class="col-sm-4"><div class="small">Bank</div><strong>{{ $transfer['bank'] }}</strong></div>
        <div class="col-sm-5"><div class="small">No. rekening</div><span class="h5" style="letter-spacing:.05em">{{ $transfer['number'] }}</span><br><button type="button" class="chip" data-copy="{{ $transfer['number'] }}">Salin nomor</button></div>
        <div class="col-sm-3"><div class="small">Atas nama</div><strong>{{ $transfer['holder'] }}</strong></div>
      </div>
    </div>

    @if($simulate)
      <form method="POST" action="{{ route('payments.simulate',$b->booking_code) }}" class="tip">@csrf<input type="hidden" name="method" id="method" value="qris">
        <strong>Mode demo:</strong> belum terhubung ke payment gateway, jadi pembayaran tidak terdeteksi otomatis. Klik untuk menandai pesanan ini sudah dibayar.
        <div class="mt-2"><button class="btn btn-nectar btn-sm">Simulasi: tandai sudah dibayar</button></div></form>
    @endif
  @else
    <div class="paper">Status pesanan: <span class="badge-status">{{ $b->status }}</span>@if($b->status==='Expired') — waktu bayar habis. <a href="/events/{{ $b->event->slug }}">Pesan lagi</a>.@endif</div>
  @endif
</div>

<script src="{{ asset('vendor/qrcode.js') }}"></script>
<script>
(() => {
  // QR
  const qrEl = document.getElementById('qr');
  if (qrEl && window.qrcode) { const q = qrcode(0,'M'); q.addData(qrEl.dataset.payload); q.make(); qrEl.innerHTML = q.createSvgTag({cellSize:5,margin:0,scalable:true}); const s=qrEl.querySelector('svg'); s.style.width='240px'; s.style.height='240px'; }
  // Tab metode
  const tabs = document.querySelectorAll('[data-tab]');
  tabs.forEach(b => b.onclick = () => {
    tabs.forEach(t => { t.classList.toggle('btn-nectar', t===b); t.classList.toggle('btn-lav', t!==b); });
    document.querySelectorAll('.pay-panel').forEach(p => p.hidden = p.dataset.panel !== b.dataset.tab);
    const m = document.getElementById('method'); if (m) m.value = b.dataset.tab;
  });
  // Salin
  document.querySelectorAll('[data-copy]').forEach(b => b.onclick = async () => {
    try { await navigator.clipboard.writeText(b.dataset.copy); const o=b.textContent; b.textContent='Tersalin ✓'; setTimeout(()=>b.textContent=o,1200); } catch(e) {}
  });
  // Hitung mundur
  document.querySelectorAll('.countdown').forEach(el => { const t=new Date(el.dataset.t); const tick=()=>{let d=t-new Date(); if(d<=0){el.textContent='habis'; return;} el.textContent=Math.floor(d/6e4)+' menit '+Math.floor(d%6e4/1e3)+' detik';}; tick(); setInterval(tick,1000); });
})();
</script>
@endsection
