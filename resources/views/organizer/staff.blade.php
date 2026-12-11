@extends('layouts.app')@section('title','Panitia')@section('content')
<div class="container py-4" style="max-width:820px">
  <a href="{{ route('organizer.dashboard') }}" class="small">&larr; Dashboard</a>
  <h1 class="mt-2">Panitia: {{ $event->title }}</h1>
  <table class="tbl mb-3"><thead><tr><th>Nama</th><th>Email</th><th>Pos</th><th></th></tr></thead><tbody>
  @forelse($assigned as $s)
    <tr><td>{{ $s->user->name }}</td><td>{{ $s->user->email }}</td><td>{{ $s->gate ?: '—' }}</td>
      <td class="text-end"><form method="POST" action="{{ route('organizer.staff.remove',[$event->id,$s->staff_id]) }}">@csrf @method('DELETE')<button class="chip">Hapus</button></form></td></tr>
  @empty<tr><td colspan="4" class="text-center py-3">Belum ada panitia ditugaskan.</td></tr>@endforelse
  </tbody></table>
  <form method="POST" action="{{ route('organizer.staff.add',$event->id) }}" class="paper organizer-form row g-2">@csrf
    <h2 class="h5">Tugaskan panitia</h2>
    <div class="col-md-6"><label class="small">Email</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
    <div class="col-md-6"><label class="small">Pos check-in (mis. Gerbang A)</label><input name="gate" class="form-control" value="{{ old('gate') }}"></div>
    <div class="col-12 form-hint">Jika email belum terdaftar sebagai panitia, isi data di bawah untuk membuat akun baru.</div>
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Nama (akun baru)" value="{{ old('name') }}"></div>
    <div class="col-md-4"><input name="phone" class="form-control" placeholder="No. HP (akun baru)" value="{{ old('phone') }}"></div>
    <div class="col-md-4"><input name="password" type="password" class="form-control" placeholder="Password sementara"></div>
    <div class="col-12"><button class="btn btn-nectar">Tugaskan</button></div>
  </form>
</div>
@endsection
