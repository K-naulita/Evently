@extends('layouts.app')@section('content')<div class="container py-5" style="max-width:460px"><div class="paper"><h1 class="h3">Daftar</h1>
<form method="POST" action="/register">@csrf<input name="name" class="form-control mb-2" placeholder="Nama" required><input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
<input name="phone" class="form-control mb-2" placeholder="No. HP" required><input name="password" type="password" class="form-control mb-3" placeholder="Password (min. 8)" required>
<button class="btn btn-nectar w-100">DAFTAR</button></form></div></div>@endsection
