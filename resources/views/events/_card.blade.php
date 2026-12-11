<div class="scallop d-flex flex-column"><span class="badge-status align-self-start mb-2">{{ $e->category->category_name }}</span>
<h3 class="h5">{{ $e->title }}</h3><div class="small mb-2">{{ $e->start_date->format('d M Y') }} · {{ $e->city ?? 'Online' }}</div>
<div class="mt-auto d-flex justify-content-between align-items-center"><span class="sticker pink py-1 px-3">{{ $e->min_price ? 'Rp'.number_format($e->min_price,0,',','.') : 'GRATIS' }}</span>
<a href="/events/{{ $e->slug }}" class="btn btn-nectar btn-sm">Lihat</a></div></div>
