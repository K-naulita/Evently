<div class="admin-nav">
  @foreach([['admin.dashboard','Ringkasan'],['admin.review','Verifikasi & Review'],['admin.bookings','Transaksi'],['admin.users','Pengguna'],['admin.categories','Kategori']] as [$r,$l])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($r) ? 'active' : '' }}">{{ $l }}</a>
  @endforeach
</div>
