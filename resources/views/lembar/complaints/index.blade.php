@extends('layouts.admin.app')

@section('content')
<div class="py-4 max-w-2xl">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Komplain ke Admin</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Komplain ke Admin</h1>
        <p class="mt-1 text-sm text-muted-foreground">Kirim laporan masalah pesananmu langsung ke Admin. Balasan admin akan masuk ke menu Pesan.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-border bg-white p-6 shadow-sm mb-6">
        <form action="{{ route('lembar.messages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="complaint">
            <input type="hidden" name="redirect_to" value="complaints">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Pesanan Anda (opsional)</label>
                <select name="order_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                    <option value="">-- Pilih Pesanan --</option>
                    @foreach($orders as $o)
                        <option value="{{ $o->id }}">{{ $o->order_number }} — {{ $o->partner_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Komplain</label>
                <input type="text" name="subject" placeholder="Contoh: Hasil cetak buram / Salah halaman" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Pesan Komplain ke Admin</label>
                <textarea name="body" rows="4" placeholder="Jelaskan kendala Anda..." class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lampiran Foto / File (maks 10 MB)</label>
                <input type="file" name="attachment" class="w-full text-xs">
            </div>
            <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Komplain ke Admin</button>
        </form>
    </div>

    @if($complaints->isNotEmpty())
        <div class="rounded-xl border border-border bg-white shadow-sm divide-y divide-border overflow-hidden">
            <div class="px-5 py-3 bg-gray-50 text-xs font-bold uppercase text-muted-foreground">Riwayat Komplain Anda</div>
            @foreach($complaints as $c)
                <a href="{{ route('lembar.messages.show', $c->id) }}" class="flex items-center justify-between gap-4 px-5 py-3 hover:bg-gray-50">
                    <div class="min-w-0">
                        <strong class="text-sm text-gray-900 block truncate">{{ $c->subject }}</strong>
                        <span class="text-xs text-muted-foreground">{{ $c->replies->count() }} balasan</span>
                    </div>
                    <span class="text-xs text-muted-foreground">{{ $c->created_at->format('d M, H:i') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
