@extends('layouts.app')@section('title','Kategori')@section('content')
<div class="container py-4" style="max-width:760px">
  <h1>Kategori Acara</h1>
  @include('partials.admin-nav')
  <table class="tbl mb-3"><thead><tr><th>Nama</th><th>Acara</th><th></th></tr></thead><tbody>
  @foreach($categories as $c)
    <tr><td><form method="POST" action="{{ route('admin.categories.update',$c) }}" class="d-flex gap-2">@csrf @method('PUT')
        <input name="category_name" value="{{ $c->category_name }}" class="form-control form-control-sm" required><button class="chip">Simpan</button></form></td>
      <td>{{ $c->events_count }}</td>
      <td class="text-end"><form method="POST" action="{{ route('admin.categories.destroy',$c) }}" onsubmit="return confirm('Hapus kategori {{ $c->category_name }}?')">@csrf @method('DELETE')<button class="chip">Hapus</button></form></td></tr>
  @endforeach
  </tbody></table>
  <form method="POST" action="{{ route('admin.categories.store') }}" class="paper d-flex gap-2 align-items-end">@csrf
    <div class="flex-grow-1"><label class="small">Kategori baru</label><input name="category_name" class="form-control" required></div><button class="btn btn-nectar">Tambah</button></form>
</div>
@endsection
