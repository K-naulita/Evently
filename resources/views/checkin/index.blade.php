@extends('layouts.app')@section('title','Scanner Check-in')@section('content')
<div class="container py-4" style="max-width:860px">
  <h1>Scanner Check-in</h1>
  @if($events->isEmpty())
    <div class="paper">Belum ada acara yang bisa dipindai. Panitia perlu ditugaskan oleh organizer pada acara yang sudah tayang.</div>
  @else
  <div class="paper mb-3 organizer-form"><div class="row g-2">
    <div class="col-md-5"><label class="small">Acara</label><select id="event" class="form-select">@foreach($events as $e)<option value="{{ $e->id }}">{{ $e->title }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="small">Sesi</label><select id="session" class="form-select"></select></div>
    <div class="col-md-3"><label class="small">Pos</label><input id="gate" class="form-control" placeholder="mis. Gerbang A" maxlength="60"></div>
  </div></div>

  <div class="row g-3">
    <div class="col-lg-7">
      <video id="video" class="scan-video" playsinline muted></video><canvas id="canvas" hidden></canvas>
      <div class="d-flex gap-2 mt-2"><button id="camBtn" class="btn btn-nectar btn-sm">Nyalakan kamera</button><span id="camMsg" class="small align-self-center"></span></div>
      <form id="manual" class="d-flex gap-2 mt-3"><input id="code" class="form-control" placeholder="Kode tiket manual (TKT-XXXXXXXX)" autocomplete="off"><button class="btn btn-lav">Cek</button></form>
      <div id="result" class="scan-result idle mt-3" role="status" aria-live="polite">Arahkan kamera ke QR tiket, atau ketik kodenya.</div>
    </div>
    <div class="col-lg-5">
      <div class="d-flex justify-content-between align-items-baseline"><h2 class="h5 mb-2">Riwayat</h2><span class="small">Masuk: <strong id="total">0</strong></span></div>
      <table class="tbl"><tbody id="history"><tr><td class="small text-center py-3">Belum ada check-in.</td></tr></tbody></table>
    </div>
  </div>
  @endif
</div>

@if($events->isNotEmpty())
<script src="{{ asset('vendor/jsQR.js') }}"></script>
<script>
(() => {
  const EVENTS = @json($events->map(fn($e)=>['id'=>$e->id,'sessions'=>$e->sessions->map(fn($s)=>['id'=>$s->id,'title'=>$s->title.' · '.$s->starts_at->format('d M H:i')])->values()])->values());
  const GATES = @json($gates);
  const $ = id => document.getElementById(id);
  const evSel = $('event'), seSel = $('session'), gate = $('gate'), res = $('result');
  const csrf = document.querySelector('meta[name=csrf-token]')?.content || '{{ csrf_token() }}';
  let busy = false, last = {code:'', at:0};

  function fillSessions() {
    const ev = EVENTS.find(e => e.id == evSel.value);
    seSel.innerHTML = ev.sessions.map(s => `<option value="${s.id}">${s.title}</option>`).join('');
    gate.value = GATES[evSel.value] || gate.value;
    loadHistory();
  }
  evSel.onchange = fillSessions; seSel.onchange = loadHistory; fillSessions();

  function show(kind, big, msg, holder, type) {
    res.className = 'scan-result mt-3 ' + kind;
    res.innerHTML = `<div class="big"></div><div class="msg"></div><div class="small mt-1 who"></div>`;
    res.querySelector('.big').textContent = big;
    res.querySelector('.msg').textContent = msg;
    res.querySelector('.who').textContent = holder ? `${holder} · ${type || ''}` : '';
    if (navigator.vibrate) navigator.vibrate(kind === 'ok' ? 80 : [120, 60, 120]);
  }

  async function submit(code) {
    code = code.trim(); if (!code || busy) return;
    if (code === last.code && Date.now() - last.at < 3000) return; // abaikan frame QR yang sama
    last = {code, at: Date.now()}; busy = true;
    try {
      const r = await fetch('{{ route('checkin.validate') }}', {method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf},
        body: JSON.stringify({code, session_id: seSel.value, gate: gate.value})});
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const d = await r.json();
      show(d.status, {ok:'✔ SAH', used:'⚠ SUDAH DIPAKAI', invalid:'✖ DITOLAK'}[d.status], d.message, d.holder, d.type);
      loadHistory();
    } catch (e) { show('invalid', '✖ GAGAL', 'Tidak bisa menghubungi server. Cek koneksi lalu coba lagi.'); }
    finally { busy = false; }
  }

  $('manual').onsubmit = e => { e.preventDefault(); last = {code:'',at:0}; submit($('code').value); $('code').value = ''; };

  async function loadHistory() {
    const r = await fetch('{{ route('checkin.history') }}?session_id=' + seSel.value, {headers:{'Accept':'application/json'}});
    if (!r.ok) return; const d = await r.json();
    $('total').textContent = d.total;
    const tb = $('history'); tb.innerHTML = '';
    if (!d.rows.length) { tb.innerHTML = '<tr><td class="small text-center py-3">Belum ada check-in.</td></tr>'; return; }
    d.rows.forEach(x => { const tr = tb.insertRow(); tr.innerHTML = '<td></td><td class="small text-end"></td>';
      tr.cells[0].textContent = x.name + ' (' + x.code + ')'; tr.cells[1].textContent = x.time + (x.gate ? ' · ' + x.gate : ''); });
  }

  // Kamera: BarcodeDetector bila ada, jika tidak jsQR
  let stream = null, detector = ('BarcodeDetector' in window) ? new BarcodeDetector({formats:['qr_code']}) : null;
  const video = $('video'), canvas = $('canvas'), ctx = canvas.getContext('2d', {willReadFrequently:true});
  $('camBtn').onclick = async () => {
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; video.srcObject = null; $('camBtn').textContent = 'Nyalakan kamera'; return; }
    try {
      stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:'environment'}});
      video.srcObject = stream; await video.play(); $('camBtn').textContent = 'Matikan kamera'; $('camMsg').textContent = ''; tick();
    } catch (e) { $('camMsg').textContent = 'Kamera tidak bisa dipakai (butuh HTTPS & izin kamera). Gunakan input manual.'; }
  };
  async function tick() {
    if (!stream) return;
    if (video.readyState >= 2 && !busy) {
      try {
        let value = null;
        if (detector) { const f = await detector.detect(video); if (f.length) value = f[0].rawValue; }
        else {
          canvas.width = video.videoWidth; canvas.height = video.videoHeight; ctx.drawImage(video, 0, 0);
          const img = ctx.getImageData(0, 0, canvas.width, canvas.height); const q = jsQR(img.data, img.width, img.height);
          if (q) value = q.data;
        }
        if (value) submit(value);
      } catch (e) {}
    }
    setTimeout(() => requestAnimationFrame(tick), 200);
  }
})();
</script>
@endif
@endsection
