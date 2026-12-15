@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Pesan</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Kotak Masuk Pesan</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                @if($user->role === 'admin')
                    Kelola semua pesan, komplain masuk, dan kirim pesan Pusat Bantuan.
                @else
                    Klik pesan untuk membaca riwayat dan membalas ke Admin. Untuk komplain baru, gunakan menu Komplain.
                @endif
            </p>
        </div>
        @if($user->role !== 'admin')
            <a href="{{ route('lembar.complaints.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">
                <i data-lucide="message-square-warning" class="h-4 w-4"></i> Ajukan Komplain
            </a>
        @endif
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

    <div class="grid grid-cols-1 gap-6 {{ $user->role === 'admin' ? 'lg:grid-cols-3' : '' }}">
        @if($user->role === 'admin')
            <div class="rounded-xl border border-border bg-white p-5 shadow-sm h-fit">
                <h2 class="text-base font-bold text-gray-900 mb-4">Kirim Pesan Baru</h2>
                <form action="{{ route('lembar.messages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kepada</label>
                        <select name="recipient_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
                            <option value="all">Semua Akun (Pusat Bantuan)</option>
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
                        <input type="text" name="subject" value="{{ old('subject', request('subject')) }}" placeholder="Subjek pesan" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Isi Pesan</label>
                        <textarea name="body" rows="4" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Lampiran (maks 10 MB)</label>
                        <input type="file" name="attachment" class="w-full text-xs">
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Pesan</button>
                </form>
            </div>
        @endif

        <div class="{{ $user->role === 'admin' ? 'lg:col-span-2' : '' }} space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('lembar.messages.index', ['filter' => 'all', 'from' => request('from'), 'to' => request('to')]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'all' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Semua</a>
                    <a href="{{ route('lembar.messages.index', ['filter' => 'complaint', 'from' => request('from'), 'to' => request('to')]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'complaint' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Komplain</a>
                    <a href="{{ route('lembar.messages.index', ['filter' => 'chat', 'from' => request('from'), 'to' => request('to')]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'chat' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Chat</a>
                    <a href="{{ route('lembar.messages.index', ['filter' => 'system', 'from' => request('from'), 'to' => request('to')]) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $filter === 'system' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Sistem</a>
                </div>
                <form method="GET" action="{{ route('lembar.messages.index') }}" class="flex flex-wrap items-center gap-1.5">
                    <input type="hidden" name="filter" value="{{ $filter }}">
                    <input type="datetime-local" name="from" value="{{ request('from') }}" class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700" title="Dari tanggal & jam">
                    <input type="datetime-local" name="to" value="{{ request('to') }}" class="rounded-lg border border-gray-200 bg-white px-2 py-1 text-xs text-gray-700" title="Sampai tanggal & jam">
                    <button type="submit" class="rounded-lg bg-[#194333] px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#143528]">Filter</button>
                    @if(request()->filled('from') || request()->filled('to'))
                        <a href="{{ route('lembar.messages.index', ['filter' => $filter]) }}" class="rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-semibold text-gray-600 hover:bg-gray-50">Reset</a>
                    @endif
                </form>
            </div>

            <div class="rounded-xl border border-border bg-white shadow-sm divide-y divide-border overflow-hidden">
                @forelse($messages as $msg)
                    <a href="{{ route('lembar.messages.show', $msg->id) }}" class="flex items-center justify-between gap-4 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-gray-900 truncate">{{ $msg->subject }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $msg->type === 'complaint' ? 'bg-red-50 text-red-700' : ($msg->type === 'system' ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700') }}">
                                    {{ ucfirst($msg->type) }}
                                </span>
                                @if($msg->is_broadcast)
                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Pusat Bantuan</span>
                                @endif
                                @if($msg->replies->count() > 0)
                                    <span class="text-xs text-muted-foreground">({{ $msg->replies->count() + 1 }})</span>
                                @endif
                            </div>
                            <p class="text-xs text-muted-foreground truncate mt-0.5">
                                <strong>{{ $msg->sender?->name ?? 'Sistem' }}</strong>: {{ $msg->body }}
                            </p>
                        </div>
                        <span class="text-xs text-muted-foreground whitespace-nowrap">{{ $msg->created_at->format('d M, H:i') }}</span>
                    </a>
                @empty
                    <div class="p-8 text-center text-sm text-muted-foreground">
                        Belum ada pesan di kotak masuk.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
