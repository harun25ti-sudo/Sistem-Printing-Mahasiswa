@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.buyer.home') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Cari Mitra</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Cari Mitra Printing</h1>
            <p class="mt-1 text-sm text-muted-foreground">Pilih tempat cetak yang sesuai kebutuhan dan lokasimu.</p>
        </div>
    </div>

    @php
        $currentFilter = request('filter', 'all');
        $currentSort = request('sort', 'recommended');
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('lembar.buyer.marketplace', ['filter' => 'all', 'sort' => $currentSort]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'all' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Semua</a>
            <a href="{{ route('lembar.buyer.marketplace', ['filter' => 'near', 'sort' => $currentSort]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'near' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Sekitar kampus</a>
            <a href="{{ route('lembar.buyer.marketplace', ['filter' => 'color', 'sort' => $currentSort]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'color' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Cetak warna</a>
            <a href="{{ route('lembar.buyer.marketplace', ['filter' => 'delivery', 'sort' => $currentSort]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'delivery' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Bisa antar</a>
        </div>
        <form method="GET" action="{{ route('lembar.buyer.marketplace') }}">
            <input type="hidden" name="filter" value="{{ $currentFilter }}">
            <select name="sort" onchange="this.form.submit()" class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700">
                <option value="recommended" {{ $currentSort === 'recommended' ? 'selected' : '' }}>Direkomendasikan</option>
                <option value="price" {{ $currentSort === 'price' ? 'selected' : '' }}>Harga terendah</option>
                <option value="name" {{ $currentSort === 'name' ? 'selected' : '' }}>Nama A–Z</option>
            </select>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($partners as $partner)
            <div class="rounded-xl border border-border bg-white p-5 shadow-sm flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">{{ $partner->nama_toko }}</h3>
                            <p class="text-xs text-muted-foreground mt-0.5">{{ $partner->lokasi ?? $partner->alamat }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">★ {{ number_format($partner->rating ?? 4.8, 1) }}</span>
                    </div>
                    @if($partner->deskripsi)
                        <p class="text-xs text-gray-600 mt-3">{{ $partner->deskripsi }}</p>
                    @endif
                </div>
                <div>
                    <div class="flex flex-wrap gap-1.5 mb-3">
                        @if($partner->near_campus)<span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-medium text-blue-700">Dekat kampus</span>@endif
                        @if($partner->cetak_warna)<span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-amber-700">Cetak warna</span>@endif
                        @if($partner->layanan_antar)<span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700">Bisa antar</span>@endif
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                        <span class="text-xs text-gray-700"><strong>BW Rp{{ number_format($partner->harga_bw, 0, ',', '.') }}</strong> · Warna Rp{{ number_format($partner->harga_warna, 0, ',', '.') }}</span>
                        <a href="{{ route('lembar.buyer.orders', ['mitra_id' => $partner->mitra_id]) }}#new-order" class="rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">Pesan</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-border bg-white p-8 text-center text-sm text-muted-foreground">
                Tidak ada mitra yang sesuai filter.
            </div>
        @endforelse
    </div>
</div>
@endsection
