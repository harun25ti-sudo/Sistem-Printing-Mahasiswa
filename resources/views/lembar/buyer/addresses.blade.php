@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.buyer.home') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Alamat Saya</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Alamat Pengiriman</h1>
            <p class="mt-1 text-sm text-muted-foreground">Kelola lokasi untuk pengantaran hasil cetakan.</p>
        </div>
        <a href="#add-address" class="inline-flex items-center gap-2 rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Alamat
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3 mb-6">
        @forelse($addresses as $address)
            <div class="rounded-xl border border-border bg-white p-5 shadow-sm flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <strong class="text-base font-bold text-gray-900">{{ $address->label }}</strong>
                        @if($address->is_primary)
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Utama</span>
                        @endif
                    </div>
                    <p class="text-sm font-medium text-gray-800">{{ $address->recipient_name }} · {{ $address->phone }}</p>
                    <p class="text-xs text-muted-foreground mt-1">{{ $address->address_line }}</p>
                    @if($address->notes)
                        <p class="text-xs text-gray-500 mt-2">Catatan: {{ $address->notes }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-100">
                    @if(!$address->is_primary)
                        <form action="{{ route('lembar.buyer.addresses.primary', $address->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Jadikan utama</button>
                        </form>
                    @endif
                    <form action="{{ route('lembar.buyer.addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Hapus alamat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-xl border border-border bg-white p-8 text-center text-sm text-muted-foreground">
                Belum ada alamat tersimpan.
            </div>
        @endforelse
    </div>

    <div id="add-address" class="rounded-xl border border-border bg-white p-6 shadow-sm max-w-2xl">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Tambah Alamat Baru</h2>
        <form action="{{ route('lembar.buyer.addresses.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Label Alamat</label>
                    <input type="text" name="label" placeholder="Kos, Rumah, Kampus" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Penerima</label>
                    <input type="text" name="recipient_name" value="{{ auth()->user()->name }}" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" placeholder="0812..." class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan (opsional)</label>
                    <input type="text" name="notes" placeholder="Patokan / gerbang" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address_line" rows="2" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="is_primary" value="1" class="rounded border-gray-300">
                        <span>Jadikan alamat utama</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Simpan Alamat</button>
        </form>
    </div>
</div>
@endsection
