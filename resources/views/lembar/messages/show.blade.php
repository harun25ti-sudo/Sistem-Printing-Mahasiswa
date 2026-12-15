@extends('layouts.admin.app')

@section('content')
<div class="py-4 max-w-4xl">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li><a href="{{ route('lembar.messages.index') }}" class="hover:text-gray-900 transition-colors">Pesan</a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900 truncate">{{ $thread->subject }}</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-gray-900">{{ $thread->subject }}</h1>
            <p class="text-xs text-muted-foreground mt-0.5">
                @if($thread->is_broadcast)
                    Pengumuman Pusat Bantuan oleh <strong>{{ $thread->sender?->name ?? 'Admin' }}</strong>
                @else
                    Percakapan dengan Admin
                    @if($thread->order) · Pesanan: <strong>{{ $thread->order->order_number }}</strong>@endif
                @endif
            </p>
        </div>
        <a href="{{ route('lembar.messages.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="space-y-3 mb-6">
        {{-- Pesan Utama --}}
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-sm font-bold text-gray-900">{{ $thread->sender?->name ?? 'Sistem' }} <span class="text-xs font-normal text-muted-foreground">({{ ucfirst($thread->sender?->role ?? '-') }})</span></span>
                <span class="text-xs text-muted-foreground">{{ $thread->created_at->format('d M Y, H:i') }}</span>
            </div>
            <p class="text-sm text-gray-800 whitespace-pre-line">{{ $thread->body }}</p>
            @if($thread->attachment_path)
                <a href="{{ asset('storage/' . $thread->attachment_path) }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#194333] hover:underline">
                    <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> {{ $thread->attachment_name ?? 'Lihat Lampiran' }}
                </a>
            @endif
        </div>

        {{-- Balasan --}}
        @foreach($thread->replies as $reply)
            <div class="rounded-xl border border-border bg-white p-4 shadow-sm {{ $reply->sender_id === $user->id ? 'ml-6 border-l-4 border-l-[#194333]' : '' }}">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-sm font-bold text-gray-900">{{ $reply->sender?->name ?? 'Admin' }} <span class="text-xs font-normal text-muted-foreground">({{ ucfirst($reply->sender?->role ?? '-') }})</span></span>
                    <span class="text-xs text-muted-foreground">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                </div>
                <p class="text-sm text-gray-800 whitespace-pre-line">{{ $reply->body }}</p>
                @if($reply->attachment_path)
                    <a href="{{ asset('storage/' . $reply->attachment_path) }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-[#194333] hover:underline">
                        <i data-lucide="paperclip" class="h-3.5 w-3.5"></i> {{ $reply->attachment_name ?? 'Lihat Lampiran' }}
                    </a>
                @endif
            </div>
        @endforeach
    </div>

    <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
        <h2 class="text-sm font-bold text-gray-900 mb-3">Balas Pesan</h2>
        <form action="{{ route('lembar.messages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="hidden" name="parent_id" value="{{ $thread->id }}">
            <textarea name="body" rows="3" placeholder="Tulis balasan..." class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <input type="file" name="attachment" class="text-xs">
                <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Balasan</button>
            </div>
        </form>
    </div>
</div>
@endsection
