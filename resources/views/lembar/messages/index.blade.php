@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Pesan & Kotak Masuk</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pesan & Kotak Masuk</h1>
            <p class="mt-1 text-sm text-muted-foreground">Komunikasi dengan admin, notifikasi sistem, dan tindak lanjut komplain (lampiran maks 10 MB).</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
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

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Compose Form --}}
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm h-fit">
            <h2 class="text-base font-bold text-gray-900 mb-4">Kirim Pesan Baru</h2>
            <form action="{{ route('lembar.messages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kepada</label>
                    <select name="recipient_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                        <option value="">Admin / Pusat Bantuan</option>
                        @foreach($recipients as $r)
                            <option value="{{ $r->id }}" {{ (string) request('to') === (string) $r->id ? 'selected' : '' }}>
                                {{ $r->name }} ({{ ucfirst($r->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Terkait Pesanan (opsional)</label>
                    <select name="order_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                        <option value="">-- Tidak ada --</option>
                        @foreach($orders as $o)
                            <option value="{{ $o->id }}" {{ (string) request('order_id') === (string) $o->id ? 'selected' : '' }}>
                                {{ $o->order_number }} — {{ $o->buyer_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Subjek</label>
                    <input type="text" name="subject" value="{{ old('subject', request('subject')) }}" placeholder="Contoh: Tindak lanjut pesanan" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan</label>
                    <textarea name="body" rows="4" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Lampiran File (maks 10 MB)</label>
                    <input type="file" name="attachment" class="w-full text-xs">
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Pesan</button>
            </form>
        </div>

        {{-- Inbox List --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('lembar.messages.index', ['filter' => 'all']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'all' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Semua</a>
                <a href="{{ route('lembar.messages.index', ['filter' => 'complaint']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'complaint' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Komplain</a>
                <a href="{{ route('lembar.messages.index', ['filter' => 'chat']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'chat' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Chat</a>
                <a href="{{ route('lembar.messages.index', ['filter' => 'system']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'system' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Sistem</a>
            </div>

            <div class="space-y-3">
                @forelse($messages as $msg)
                    <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-sm text-gray-900">{{ $msg->subject }}</span>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $msg->type === 'complaint' ? 'bg-red-50 text-red-700' : ($msg->type === 'system' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ ucfirst($msg->type) }}
                                    </span>
                                </div>
                                <p class="text-xs text-muted-foreground mt-0.5">
                                    Dari: <strong>{{ $msg->sender?->name ?? 'Sistem' }}</strong> ({{ $msg->sender?->role ?? '-' }})
                                    → Kepada: <strong>{{ $msg->recipient?->name ?? 'Admin / Pusat Bantuan' }}</strong>
                                    @if($msg->order) · Pesanan: <strong>{{ $msg->order->order_number }}</strong>@endif
                                </p>
                            </div>
                            <span class="text-xs text-muted-foreground">{{ $msg->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-sm text-gray-700 whitespace-pre-line">{{ $msg->body }}</p>
                        @if($msg->attachment_path)
                            <div class="mt-3 pt-2 border-t border-gray-100">
                                <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#194333] hover:underline">
                                    <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> {{ $msg->attachment_name ?? 'Lihat Lampiran' }}
                                </a>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-xl border border-border bg-white p-8 text-center text-sm text-muted-foreground">
                        Belum ada pesan di kotak masuk.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
