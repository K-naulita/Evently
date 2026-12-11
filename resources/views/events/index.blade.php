@extends('layouts.app')@section('content')<div class="container py-4"><h1>Daftar Acara</h1>
<form class="row g-2 mb-4"><div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari"></div>
<div class="col-md-3"><select name="category" class="form-select"><option value="">Semua kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category')==$c->id)>{{ $c->category_name }}</option>@endforeach</select></div>
<div class="col-md-2"><input name="city" value="{{ request('city') }}" class="form-control" placeholder="Kota"></div>
<div class="col-md-2"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
<div class="col-md-2"><button class="btn btn-nectar w-100">Filter</button></div></form>
<div class="row g-3">@forelse($events as $e)<div class="col-md-4">@include('events._card',['e'=>$e])</div>
@empty<div class="paper text-center">Tidak ada acara yang cocok. Coba ubah filter.</div>@endforelse</div>{{ $events->withQueryString()->links() }}</div>@endsection
