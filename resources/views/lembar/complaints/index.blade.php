@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Komplain</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Komplain & Laporan Masalah</h1>
        <p class="mt-1 text-sm text-muted-foreground">Ajukan komplain ke Admin. Semua balasan admin akan masuk ke menu Pesan.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm h-fit">
            <h2 class="text-base font-bold text-gray-900 mb-4">Ajukan Komplain</h2>
            <form action="{{ route('lembar.messages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="type" value="complaint">
                <input type="hidden" name="redirect_to" value="complaints">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Terkait Pesanan (opsional)</label>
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
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Detail Masalah</label>
                    <textarea name="body" rows="4" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Bukti Foto / File (maks 10 MB)</label>
                    <input type="file" name="attachment" class="w-full text-xs">
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Komplain</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-3">
            @forelse($complaints as $c)
                <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <strong class="text-sm text-gray-900">{{ $c->subject }}</strong>
                        <span class="text-xs text-muted-foreground">{{ $c->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    @if($c->order)
                        <p class="text-xs text-muted-foreground mb-2">Pesanan: {{ $c->order->order_number }}</p>
                    @endif
                    <p class="text-sm text-gray-700 whitespace-pre-line">{{ $c->body }}</p>
                    @if($c->attachment_path)
                        <a href="{{ asset('storage/' . $c->attachment_path) }}" target="_blank" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#194333] hover:underline">
                            <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> {{ $c->attachment_name ?? 'Lampiran' }}
                        </a>
                    @endif
                </div>
            @empty
                <div class="rounded-xl border border-border bg-white p-8 text-center text-sm text-muted-foreground">
                    Belum ada komplain yang diajukan.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
