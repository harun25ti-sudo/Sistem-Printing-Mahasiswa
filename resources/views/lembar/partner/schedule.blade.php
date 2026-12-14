@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.partner.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Jadwal & Kapasitas</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Jadwal & Kapasitas</h1>
        <p class="mt-1 text-sm text-muted-foreground">Atur status buka/tutup toko dan batas antrean cetak aktif ({{ $activeQueue }}/{{ $mitra->kapasitas_maks }} sedang berjalan).</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 max-w-xl">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-border bg-white p-6 shadow-sm max-w-xl">
        <form action="{{ route('lembar.partner.schedule.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Status Operasional Toko</label>
                <select name="status" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                    <option value="aktif" {{ $mitra->status === 'aktif' ? 'selected' : '' }}>Buka (Menerima pesanan)</option>
                    <option value="nonaktif" {{ $mitra->status !== 'aktif' ? 'selected' : '' }}>Tutup sementara</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kapasitas Maksimal Antrean Cetak</label>
                <input type="number" name="kapasitas_maks" value="{{ old('kapasitas_maks', $mitra->kapasitas_maks ?? 6) }}" min="1" max="100" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
            </div>
            <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
