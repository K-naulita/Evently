@extends('layouts.app')@section('title','Pengguna')@section('content')
<div class="container py-4">
  <h1>Pengguna</h1>
  @include('partials.admin-nav')
  <form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email"></div>
    <div class="col-md-3"><select name="role" class="form-select"><option value="">Semua peran</option>@foreach($roles as $r)<option value="{{ $r->role_name }}" @selected(request('role')===$r->role_name)>{{ $r->role_name }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-nectar w-100">Cari</button></div>
  </form>
  <table class="tbl mb-3"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead><tbody>
  @forelse($users as $u)
    <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role->role_name }}</td><td><span class="badge-status">{{ $u->status==='active' ? 'Aktif' : 'Nonaktif' }}</span></td>
      <td class="text-end">@if($u->id!==auth()->id())<form method="POST" action="{{ route('admin.users.toggle',$u) }}">@csrf<button class="chip">{{ $u->status==='active' ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>@endif</td></tr>
  @empty<tr><td colspan="5" class="text-center py-3">Tidak ada pengguna yang cocok.</td></tr>@endforelse
  </tbody></table>
  {{ $users->links() }}
  <div class="paper mt-3"><h2 class="h5">Tambah akun</h2>
    <form method="POST" action="{{ route('admin.users.store') }}" class="row g-2">@csrf
      <div class="col-md-3"><input name="name" class="form-control" placeholder="Nama" required></div>
      <div class="col-md-3"><input name="email" type="email" class="form-control" placeholder="Email" required></div>
      <div class="col-md-2"><input name="phone" class="form-control" placeholder="No. HP" required></div>
      <div class="col-md-2"><input name="password" type="password" class="form-control" placeholder="Password (min 8)" required></div>
      <div class="col-md-2"><select name="role_id" class="form-select">@foreach($roles as $r)<option value="{{ $r->id }}">{{ $r->role_name }}</option>@endforeach</select></div>
      <div class="col-12"><button class="btn btn-nectar btn-sm">Simpan akun</button></div>
    </form></div>
</div>
@endsection
