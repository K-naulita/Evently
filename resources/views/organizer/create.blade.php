@extends('layouts.app')@section('title','Buat Acara')@section('content')
<div class="container py-4 organizer-form" style="max-width:860px">
  <a href="{{ route('organizer.dashboard') }}" class="small">&larr; Kembali ke dashboard</a>
  <h1 class="mt-2">Buat acara baru</h1>
  <p>Ada 3 langkah. Kolom bertanda <span class="text-danger">*</span> wajib diisi. Belum yakin? Klik <strong>Simpan draft</strong> saja — acara belum tayang sebelum kamu mengajukan dan admin menyetujui.</p>

  @unless($profile->isVerified())
    <div class="tip mb-3"><strong>Akun belum diverifikasi admin.</strong> Kamu bisa simpan draft, tapi tombol "Ajukan ke admin" belum aktif.</div>
  @endunless

  <form method="POST" action="{{ route('organizer.events.store') }}" id="eventForm">@csrf

  {{-- LANGKAH 1 --}}
  <div class="paper mb-4">
    <h2 class="h4"><span class="step-no">1</span>Tentang acara</h2>

    <div class="mb-3">
      <label class="form-label" for="title">Nama acara <span class="text-danger">*</span></label>
      <input id="title" name="title" class="form-control" value="{{ old('title') }}" maxlength="120" placeholder="Contoh: Workshop Laravel untuk Pemula" required>
    </div>

    <div class="mb-3">
      <label class="form-label" for="category_id">Kategori <span class="text-danger">*</span></label>
      <select id="category_id" name="category_id" class="form-select" required>
        <option value="">— pilih kategori —</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->category_name }}</option>@endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label" for="description">Deskripsi <span class="text-danger">*</span></label>
      <textarea id="description" name="description" rows="4" class="form-control" placeholder="Ceritakan: acaranya tentang apa, siapa pembicara/pengisi acaranya, dan apa yang didapat peserta.">{{ old('description') }}</textarea>
      <div class="form-hint">Minimal 20 huruf. Kalau acaranya beberapa hari atau ada beberapa sesi, tulis jadwal lengkapnya di sini (mis. "Hari 1: 09.00 Pembukaan…").</div>
    </div>

    <div class="mb-3">
      <label class="form-label d-block">Acaranya di mana? <span class="text-danger">*</span></label>
      <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="mode" id="m_off" value="offline" @checked(old('mode','offline')=='offline')><label class="form-check-label" for="m_off">Tatap muka (offline)</label></div>
      <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="mode" id="m_on" value="online" @checked(old('mode')=='online')><label class="form-check-label" for="m_on">Daring (online)</label></div>
    </div>

    <div class="row g-3 mb-3" id="lokasi">
      <div class="col-md-7">
        <label class="form-label" for="venue">Nama tempat <span class="text-danger">*</span></label>
        <input id="venue" name="venue" class="form-control" value="{{ old('venue') }}" placeholder="Contoh: Gedung Auditorium Lt. 2">
      </div>
      <div class="col-md-5">
        <label class="form-label" for="city">Kota <span class="text-danger">*</span></label>
        <input id="city" name="city" class="form-control" value="{{ old('city') }}" placeholder="Contoh: Surabaya">
      </div>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-7">
        <label class="form-label" for="start_date">Tanggal &amp; jam mulai <span class="text-danger">*</span></label>
        <input id="start_date" type="datetime-local" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
      </div>
      <div class="col-md-5">
        <label class="form-label" for="age_limit">Batas usia</label>
        <input id="age_limit" type="number" min="0" max="99" name="age_limit" class="form-control" value="{{ old('age_limit',0) }}">
        <div class="form-hint">0 = semua umur boleh ikut.</div>
      </div>
    </div>

    <div>
      <label class="form-label" for="terms">Ketentuan (opsional)</label>
      <textarea id="terms" name="terms" rows="2" class="form-control" placeholder="Contoh: Tiket tidak bisa direfund. Bawa kartu identitas.">{{ old('terms') }}</textarea>
    </div>
  </div>

  {{-- LANGKAH 2 --}}
  <div class="paper mb-4">
    <h2 class="h4"><span class="step-no">2</span>Tiket</h2>
    <p class="mb-2">Satu acara boleh punya beberapa jenis tiket, misalnya <em>Early Bird</em> dan <em>Reguler</em>. Acara gratis? Isi harga <strong>0</strong>.</p>
    <div class="mb-3 d-flex flex-wrap gap-2 align-items-center"><span class="small">Tambah cepat:</span>
      <button type="button" class="chip" data-ticket="free">+ Tiket gratis</button>
      <button type="button" class="chip" data-ticket="early">+ Early Bird</button>
      <button type="button" class="chip" data-ticket="regular">+ Reguler</button>
      <button type="button" class="chip" data-ticket="blank">+ Tiket lain</button>
    </div>
    <div id="tickets"></div>
    <div class="small mt-2" id="ticketTotal"></div>
  </div>

  {{-- LANGKAH 3 --}}
  <div class="paper mb-4">
    <h2 class="h4"><span class="step-no">3</span>Pertanyaan untuk peserta <span class="small">(opsional)</span></h2>
    <div class="tip mb-3">Nama, email, dan no. HP pembeli <strong>otomatis diambil dari akun mereka</strong> — tidak perlu ditanyakan lagi. Tambahkan pertanyaan hanya kalau kamu memang butuh jawabannya. Boleh dikosongkan.</div>
    <div class="mb-3 d-flex flex-wrap gap-2 align-items-center"><span class="small">Contoh pertanyaan:</span>
      <button type="button" class="chip" data-q="shirt">+ Ukuran kaos</button>
      <button type="button" class="chip" data-q="org">+ Asal instansi</button>
      <button type="button" class="chip" data-q="allergy">+ Alergi makanan</button>
      <button type="button" class="chip" data-q="blank">+ Pertanyaan sendiri</button>
    </div>
    <div id="questions"></div>
  </div>

  {{-- KIRIM --}}
  <div class="d-flex flex-wrap gap-2">
    <button name="action" value="draft" class="btn btn-lav">Simpan draft</button>
    <button name="action" value="submit" class="btn btn-nectar" @unless($profile->isVerified()) disabled @endunless>Ajukan ke admin</button>
  </div>
  <div class="form-hint mt-2">Setelah diajukan, acara akan dicek admin. Acara baru tampil untuk pengunjung setelah disetujui.</div>
  </form>
</div>

<script>
(() => {
  const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const oldTickets = @json(old('tickets', []));
  const oldQuestions = @json(old('questions', []));

  // ---- Lokasi: sembunyikan kalau acara online
  const lokasi = document.getElementById('lokasi');
  const syncMode = () => { lokasi.style.display = document.getElementById('m_on').checked ? 'none' : ''; };
  document.querySelectorAll('[name=mode]').forEach(r => r.addEventListener('change', syncMode)); syncMode();

  // ---- Tiket
  const presets = { free:{name:'Gratis',price:0}, early:{name:'Early Bird'}, regular:{name:'Reguler'}, blank:{} };
  const tBox = document.getElementById('tickets'); let ti = 0;
  function addTicket(v = {}) {
    const i = ti++;
    const el = document.createElement('div');
    el.className = 'scallop mb-3 ticket-row';
    el.innerHTML = `
      <div class="d-flex justify-content-between align-items-center mb-2"><strong class="t-title"></strong>
        <button type="button" class="btn btn-sm btn-outline-secondary t-del">Hapus</button></div>
      <div class="row g-2">
        <div class="col-md-6"><label class="form-label small">Nama tiket <span class="text-danger">*</span></label>
          <input name="tickets[${i}][name]" class="form-control" maxlength="60" required placeholder="Contoh: Early Bird" value="${esc(v.name)}"></div>
        <div class="col-6 col-md-3"><label class="form-label small">Harga (Rp) <span class="text-danger">*</span></label>
          <input type="number" min="0" name="tickets[${i}][price]" class="form-control" required placeholder="0 = gratis" value="${esc(v.price)}"></div>
        <div class="col-6 col-md-3"><label class="form-label small">Jumlah tiket <span class="text-danger">*</span></label>
          <input type="number" min="1" name="tickets[${i}][quota]" class="form-control t-quota" required placeholder="Contoh: 100" value="${esc(v.quota)}"></div>
      </div>
      <details class="mt-2" ${(v.sale_start||v.sale_end||v.max_per_order) ? 'open' : ''}><summary class="small">Pengaturan lanjutan (boleh dilewati)</summary>
        <div class="row g-2 mt-1">
          <div class="col-md-4"><label class="form-label small">Maks. beli per transaksi</label>
            <input type="number" min="1" max="10" name="tickets[${i}][max_per_order]" class="form-control" placeholder="4" value="${esc(v.max_per_order)}"></div>
          <div class="col-md-4"><label class="form-label small">Mulai jual</label>
            <input type="datetime-local" name="tickets[${i}][sale_start]" class="form-control" value="${esc(v.sale_start)}"></div>
          <div class="col-md-4"><label class="form-label small">Selesai jual</label>
            <input type="datetime-local" name="tickets[${i}][sale_end]" class="form-control" value="${esc(v.sale_end)}"></div>
        </div>
        <div class="form-hint">Kalau tanggal jual dikosongkan, tiket dijual dari sekarang sampai acara dimulai. Isi hanya kalau mau membatasi (mis. Early Bird sampai akhir bulan).</div>
      </details>`;
    el.querySelector('.t-del').onclick = () => { el.remove(); refreshTickets(); };
    el.querySelector('.t-quota').addEventListener('input', refreshTickets);
    tBox.appendChild(el); refreshTickets();
  }
  function refreshTickets() {
    const rows = tBox.querySelectorAll('.ticket-row'); let total = 0;
    rows.forEach((r, n) => {
      r.querySelector('.t-title').textContent = 'Tiket ' + (n + 1);
      r.querySelector('.t-del').style.display = rows.length > 1 ? '' : 'none';
      total += parseInt(r.querySelector('.t-quota').value) || 0;
    });
    document.getElementById('ticketTotal').textContent = total ? 'Total kapasitas: ' + total + ' tiket' : '';
  }
  document.querySelectorAll('[data-ticket]').forEach(b => b.onclick = () => {
    // Baris kosong bawaan diganti, bukan ditumpuk.
    const rows = tBox.querySelectorAll('.ticket-row');
    if (rows.length === 1 && [...rows[0].querySelectorAll('input')].every(i => !i.value)) { rows[0].remove(); }
    addTicket(presets[b.dataset.ticket]);
  });
  (Object.values(oldTickets).length ? Object.values(oldTickets) : [{}]).forEach(addTicket);

  // ---- Pertanyaan peserta
  const qPresets = {
    shirt:   { label:'Ukuran kaos', type:'select', options:'S, M, L, XL', required:'1' },
    org:     { label:'Asal instansi / kampus', type:'text' },
    allergy: { label:'Alergi makanan', type:'text' },
    blank:   {}
  };
  const qBox = document.getElementById('questions'); let qi = 0;
  function addQuestion(v = {}) {
    const i = qi++;
    const el = document.createElement('div');
    el.className = 'scallop mb-3';
    el.innerHTML = `
      <div class="row g-2 align-items-end">
        <div class="col-md-5"><label class="form-label small">Pertanyaan</label>
          <input name="questions[${i}][label]" class="form-control" maxlength="100" required placeholder="Contoh: Ukuran kaos" value="${esc(v.label)}"></div>
        <div class="col-md-3"><label class="form-label small">Jenis jawaban</label>
          <select name="questions[${i}][type]" class="form-select q-type">
            <option value="text" ${v.type==='select'?'':'selected'}>Ketik sendiri</option>
            <option value="select" ${v.type==='select'?'selected':''}>Pilih dari daftar</option></select></div>
        <div class="col-6 col-md-2"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="qr${i}" name="questions[${i}][required]" value="1" ${v.required?'checked':''}><label class="form-check-label small" for="qr${i}">Wajib dijawab</label></div></div>
        <div class="col-6 col-md-2 text-end"><button type="button" class="btn btn-sm btn-outline-secondary q-del">Hapus</button></div>
        <div class="col-12 q-opt"><label class="form-label small">Daftar pilihan (pisahkan dengan koma)</label>
          <input name="questions[${i}][options]" class="form-control" placeholder="Contoh: S, M, L, XL" value="${esc(v.options)}"></div>
      </div>`;
    const sync = () => { el.querySelector('.q-opt').style.display = el.querySelector('.q-type').value === 'select' ? '' : 'none'; };
    el.querySelector('.q-type').onchange = sync; sync();
    el.querySelector('.q-del').onclick = () => el.remove();
    qBox.appendChild(el);
  }
  document.querySelectorAll('[data-q]').forEach(b => b.onclick = () => addQuestion(qPresets[b.dataset.q]));
  Object.values(oldQuestions).forEach(addQuestion);
})();
</script>
@endsection
