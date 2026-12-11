@extends('layouts.app')@section('title','Dashboard Admin')@section('content')
<div class="container py-4">
  <h1>Dashboard Admin</h1>
  @include('partials.admin-nav')
  <div class="row g-3 mb-4">
    @foreach($stats as $label => $v)
      <div class="col-6 col-md-3"><div class="stat"><div class="n">{{ $v }}</div><div class="l">{{ $label }}</div></div></div>
    @endforeach
  </div>
  @if($stats['Acara menunggu review'] || $stats['Organizer menunggu'])
    <div class="tip mb-4">Ada yang menunggu keputusan: <strong>{{ $stats['Organizer menunggu'] }}</strong> organizer dan <strong>{{ $stats['Acara menunggu review'] }}</strong> acara. <a href="{{ route('admin.review') }}">Buka halaman review &rarr;</a></div>
  @endif
  <div class="row g-3">
    <div class="col-lg-6"><div class="paper h-100"><h2 class="h5">Penjualan 7 hari terakhir (Rp)</h2><canvas id="salesChart" height="200"></canvas></div></div>
    <div class="col-lg-6"><h2 class="h5">Transaksi terbaru</h2>
      <table class="tbl"><thead><tr><th>Kode</th><th>Acara</th><th>Total</th><th>Status</th></tr></thead><tbody>
      @forelse($recent as $b)
        <tr><td>{{ $b->booking_code }}<br><span class="small">{{ $b->user->name }}</span></td><td>{{ $b->event->title }}</td><td>Rp{{ number_format($b->total_amount,0,',','.') }}</td><td><span class="badge-status">{{ $b->status }}</span></td></tr>
      @empty<tr><td colspan="4" class="text-center py-3">Belum ada transaksi.</td></tr>@endforelse
      </tbody></table></div>
  </div>
</div>
<script src="{{ asset('vendor/chart.umd.js') }}"></script>
<script>
new Chart(document.getElementById('salesChart'),{type:'bar',data:{labels:@json($labels),datasets:[{label:'Pendapatan kotor',data:@json($sales),backgroundColor:'#C8282E',borderRadius:6}]},
 options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>
@endsection
