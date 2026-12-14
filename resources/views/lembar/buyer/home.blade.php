@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.buyer.home') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Beranda Pembeli</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Selamat datang, {{ explode(' ', $user->name)[0] }}.</h1>
            <p class="mt-1 text-sm text-muted-foreground">Butuh cetak sesuatu hari ini? Temukan mitra dan pantau pesananmu di sini.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('lembar.buyer.marketplace') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                <i data-lucide="store" class="h-4 w-4"></i> Jelajahi Mitra
            </a>
            <a href="{{ route('lembar.buyer.orders') }}#new-order" class="inline-flex items-center gap-2 rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">
                <i data-lucide="plus" class="h-4 w-4"></i> Buat Pesanan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-6">
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><i data-lucide="file-text" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-emerald-600">Riwayat</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $totalOrders }}</strong>
            <small class="text-xs text-muted-foreground">Total pesanan</small>
        </div>

        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-amber-50 p-2 text-amber-600"><i data-lucide="clock" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-amber-600">Aktif</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $activeOrders }}</strong>
            <small class="text-xs text-muted-foreground">Pesanan berjalan</small>
        </div>

        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600"><i data-lucide="map-pin" class="h-4 w-4"></i></span>
                <a href="{{ route('lembar.buyer.addresses') }}" class="text-xs font-semibold text-blue-600 hover:underline">Kelola</a>
            </div>
            <strong class="block text-base font-bold tracking-tight text-gray-900 truncate">{{ $primaryAddress ? $primaryAddress->label : 'Belum ada alamat utama' }}</strong>
            <small class="text-xs text-muted-foreground block truncate">{{ $primaryAddress ? $primaryAddress->address_line : 'Tambahkan alamat pengiriman' }}</small>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-6">
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Pesanan Terbaru</h2>
                    <p class="text-xs text-muted-foreground">Perkembangan pesanan terbarumu</p>
                </div>
                <a href="{{ route('lembar.buyer.orders') }}" class="text-xs font-semibold text-[#194333] hover:underline">Lihat semua</a>
            </div>
            @if($latestOrder)
                <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-100 bg-gray-50 p-3">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $latestOrder->file_name }}</p>
                        <p class="text-xs text-muted-foreground">{{ $latestOrder->order_number }} · {{ $latestOrder->partner_name }}</p>
                        <p class="text-xs text-gray-600 mt-1">{{ $latestOrder->print_specs }} · <strong>Rp{{ number_format($latestOrder->total_amount, 0, ',', '.') }}</strong></p>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ ucwords(str_replace('_', ' ', $latestOrder->status)) }}</span>
                </div>
            @else
                <p class="text-sm text-muted-foreground py-4">Belum ada pesanan. Yuk buat pesanan pertamamu!</p>
            @endif
        </div>

        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Rekomendasi Mitra</h2>
                    <p class="text-xs text-muted-foreground">Pilihan layanan printing di sekitar kampus</p>
                </div>
                <a href="{{ route('lembar.buyer.marketplace') }}" class="text-xs font-semibold text-[#194333] hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @forelse($partners as $partner)
                    <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-100 p-3">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $partner->nama_toko }}</p>
                            <p class="text-xs text-muted-foreground">BW Rp{{ number_format($partner->harga_bw, 0, ',', '.') }}/hal · Warna Rp{{ number_format($partner->harga_warna, 0, ',', '.') }}/hal</p>
                        </div>
                        <a href="{{ route('lembar.buyer.orders', ['mitra_id' => $partner->mitra_id]) }}#new-order" class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Pesan</a>
                    </div>
                @empty
                    <p class="text-sm text-muted-foreground">Belum ada mitra terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
