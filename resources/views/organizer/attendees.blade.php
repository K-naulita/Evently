@extends('layouts.app')@section('title','Peserta')@section('content')
<div class="container py-4">
  <a href="{{ route('organizer.dashboard') }}" class="small">&larr; Dashboard</a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mb-3"><h1 class="mb-0">Peserta: {{ $event->title }}</h1>
    <a href="{{ route('organizer.attendees.export',$event->id) }}" class="btn btn-nectar btn-sm">Ekspor (CSV/Excel)</a></div>
  <form class="mb-3 d-flex gap-2" method="GET"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, email, atau kode tiket"><button class="btn btn-nectar">Cari</button></form>
  <div class="small mb-2">{{ $rows->count() }} peserta · hadir {{ $rows->filter(fn($a)=>$a->eTicket->checkIns->isNotEmpty())->count() }}</div>
  <table class="tbl"><thead><tr><th>Nama</th><th>Kode</th><th>Jenis</th><th>Jawaban</th><th>Hadir</th></tr></thead><tbody>
  @forelse($rows as $a)
    <tr><td>{{ $a->holder_name }}<br><span class="small">{{ $a->holder_email }}</span></td><td>{{ $a->eTicket->ticket_code }}</td><td>{{ $a->item->ticketType->name }}</td>
      <td class="small">@foreach($a->answers as $ans){{ $ans->answer }}@if(!$loop->last), @endif @endforeach</td>
      <td>{!! $a->eTicket->checkIns->isNotEmpty() ? '<span class="badge-status">'.$a->eTicket->checkIns->first()->checkin_time->format('H:i').'</span>' : '—' !!}</td></tr>
  @empty<tr><td colspan="5" class="text-center py-3">Belum ada peserta dengan tiket terbit.</td></tr>@endforelse
  </tbody></table>
</div>
@endsection
