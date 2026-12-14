@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.partner.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Layanan & Harga</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Layanan & Harga</h1>
        <p class="mt-1 text-sm text-muted-foreground">Atur profil toko, tarif cetak hitam putih/warna, dan fasilitas layanan.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 max-w-2xl">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-border bg-white p-6 shadow-sm max-w-2xl">
        <form action="{{ route('lembar.partner.services.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Toko</label>
                    <input type="text" name="nama_toko" value="{{ old('nama_toko', $mitra->nama_toko) }}" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi Singkat</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $mitra->lokasi) }}" placeholder="Contoh: Rumbai / Dekat PCR" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Hitam Putih (Rp/hal)</label>
                    <input type="number" name="harga_bw" value="{{ old('harga_bw', (int) $mitra->harga_bw) }}" min="50" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Cetak Warna (Rp/hal)</label>
                    <input type="number" name="harga_warna" value="{{ old('harga_warna', (int) $mitra->harga_warna) }}" min="100" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <input type="text" name="alamat" value="{{ old('alamat', $mitra->alamat) }}" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Toko</label>
                    <textarea name="deskripsi" rows="2" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">{{ old('deskripsi', $mitra->deskripsi) }}</textarea>
                </div>
                <div class="sm:col-span-2 flex flex-wrap gap-4">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="cetak_warna" value="1" {{ $mitra->cetak_warna ? 'checked' : '' }} class="rounded border-gray-300">
                        <span>Tersedia cetak warna</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="layanan_antar" value="1" {{ $mitra->layanan_antar ? 'checked' : '' }} class="rounded border-gray-300">
                        <span>Bisa antar</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="near_campus" value="1" {{ $mitra->near_campus ? 'checked' : '' }} class="rounded border-gray-300">
                        <span>Sekitar kampus</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Simpan Layanan</button>
        </form>
    </div>
</div>
@endsection
