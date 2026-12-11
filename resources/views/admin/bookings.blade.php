@extends('layouts.app')@section('title','Transaksi')@section('content')
<div class="container py-4">
  <h1>Transaksi</h1>
  @include('partials.admin-nav')
  <form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode booking"></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>@foreach(['Pending','Paid','Expired','Cancelled','Refunded'] as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-nectar w-100">Filter</button></div>
  </form>
  <table class="tbl mb-3"><thead><tr><th>Kode</th><th>Pembeli</th><th>Acara</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse($bookings as $b)
    <tr><td>{{ $b->booking_code }}<br><span class="small">{{ $b->created_at->format('d M H:i') }}</span></td><td>{{ $b->user->name }}</td><td>{{ $b->event->title }}</td>
      <td>Rp{{ number_format($b->total_amount,0,',','.') }}</td><td><span class="badge-status">{{ $b->status }}</span></td>
      <td class="text-end">@if(in_array($b->status,['Pending','Paid']))<form method="POST" action="{{ route('admin.bookings.cancel',$b) }}" onsubmit="return confirm('Batalkan {{ $b->booking_code }}? Tiket jadi tidak berlaku.')">@csrf<button class="chip">Batalkan</button></form>@endif</td></tr>
  @empty<tr><td colspan="6" class="text-center py-3">Belum ada transaksi.</td></tr>@endforelse
  </tbody></table>
  {{ $bookings->links() }}
</div>
@endsection
