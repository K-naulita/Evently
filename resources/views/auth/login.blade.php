@extends('layouts.app')@section('content')<div class="container py-5" style="max-width:460px"><div class="paper"><h1 class="h3">Masuk</h1>
<form method="POST" action="/login">@csrf<input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
<div class="input-group mb-3"><input id="pw" name="password" type="password" class="form-control" placeholder="Password" required><button type="button" class="btn btn-lav" onclick="pw.type=pw.type=='password'?'text':'password'">Lihat</button></div>
<button class="btn btn-nectar w-100">MASUK</button></form></div></div>@endsection
