@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Semua Pesanan</li>
        </ol>
    </nav>

    {{-- Page Header --}}
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Semua Pesanan Cetak</h1>
            <p class="mt-1 text-sm text-muted-foreground">Pemantauan transaksi dan status pencetakan lintas pembeli dan mitra.</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Monitoring Aktif
            </span>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 mb-6">
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><i data-lucide="file-text" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-emerald-600">Total</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $counts['total'] }}</strong>
            <small class="text-xs text-muted-foreground">Pesanan terdaftar</small>
        </div>

        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600"><i data-lucide="printer" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-blue-600">Proses</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $counts['proses'] }}</strong>
            <small class="text-xs text-muted-foreground">Sedang dicetak/diantar</small>
        </div>

        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-amber-50 p-2 text-amber-600"><i data-lucide="clock" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-amber-600">Menunggu</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $counts['menunggu'] }}</strong>
            <small class="text-xs text-muted-foreground">Menunggu bayar/mitra</small>
        </div>

        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-green-50 p-2 text-green-600"><i data-lucide="check-circle" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-green-600">Selesai</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $counts['selesai'] }}</strong>
            <small class="text-xs text-muted-foreground">Pesanan tuntas</small>
        </div>
    </div>

    {{-- Filter Toolbar --}}
    <div class="flex items-center justify-between gap-4 mb-4 flex-wrap">
        <div class="flex items-center gap-1.5 bg-[#edf0eb] p-1 rounded-lg">
            <a href="{{ route('lembar.admin.orders', ['status' => 'all', 'from' => request('from'), 'to' => request('to')]) }}" class="px-3 py-1.5 text-xs rounded-md {{ $filter === 'all' ? 'font-semibold bg-white text-gray-900 shadow-sm' : 'font-medium text-[#5d6b62] hover:text-gray-900' }}">Semua</a>
            <a href="{{ route('lembar.admin.orders', ['status' => 'berjalan', 'from' => request('from'), 'to' => request('to')]) }}" class="px-3 py-1.5 text-xs rounded-md {{ $filter === 'berjalan' ? 'font-semibold bg-white text-gray-900 shadow-sm' : 'font-medium text-[#5d6b62] hover:text-gray-900' }}">Berjalan</a>
            <a href="{{ route('lembar.admin.orders', ['status' => 'selesai', 'from' => request('from'), 'to' => request('to')]) }}" class="px-3 py-1.5 text-xs rounded-md {{ $filter === 'selesai' ? 'font-semibold bg-white text-gray-900 shadow-sm' : 'font-medium text-[#5d6b62] hover:text-gray-900' }}">Selesai</a>
        </div>
        <form method="GET" action="{{ route('lembar.admin.orders') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="status" value="{{ $filter }}">
            <input type="datetime-local" name="from" value="{{ request('from') }}" class="rounded-lg border border-border bg-white px-2.5 py-1.5 text-xs text-gray-700" title="Dari tanggal & jam">
            <input type="datetime-local" name="to" value="{{ request('to') }}" class="rounded-lg border border-border bg-white px-2.5 py-1.5 text-xs text-gray-700" title="Sampai tanggal & jam">
            <button type="submit" class="rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">Filter</button>
            @if(request()->filled('from') || request()->filled('to'))
                <a href="{{ route('lembar.admin.orders', ['status' => $filter]) }}" class="rounded-lg border border-border bg-white px-2.5 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Reset</a>
            @endif
        </form>
        <div class="text-xs text-muted-foreground">
            Menampilkan <strong>{{ $orders->count() }} pesanan</strong>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="border-b border-border bg-gray-50/80">
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Nomor Pesanan</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">File Dokumen</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Pembeli</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Mitra</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Total</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Status</th>
                        <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($orders as $order)
                    @php
                        $statusMap = [
                            'sedang_dicetak' => ['label' => 'Sedang dicetak', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500'],
                            'siap_diantar'   => ['label' => 'Siap diantar kurir', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'dot' => 'bg-blue-500'],
                            'menunggu_bayar' => ['label' => 'Menunggu bayar', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
                            'menunggu_mitra' => ['label' => 'Menunggu respons mitra', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'dot' => 'bg-amber-500'],
                            'selesai'        => ['label' => 'Selesai', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'dot' => 'bg-green-500'],
                            'dibatalkan'     => ['label' => 'Dibatalkan', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'dot' => 'bg-red-500'],
                        ];
                        $st = $statusMap[$order->status] ?? ['label' => $order->status, 'bg' => 'bg-gray-50', 'text' => 'text-gray-700', 'dot' => 'bg-gray-500'];
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3 text-xs font-mono font-bold text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <span class="p-1.5 rounded bg-emerald-50 text-emerald-600"><i data-lucide="file-text" class="h-4 w-4"></i></span>
                                <div>
                                    <strong class="block text-xs font-semibold text-gray-900">{{ $order->file_name }}</strong>
                                    <small class="text-[10px] text-muted-foreground">{{ $order->print_specs }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-700">{{ $order->buyer_name }}</td>
                        <td class="px-4 py-3 text-xs font-medium text-gray-800">{{ $order->partner_name }}</td>
                        <td class="px-4 py-3 text-xs text-muted-foreground">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-xs font-bold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full {{ $st['bg'] }} px-2.5 py-0.5 text-xs font-medium {{ $st['text'] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $st['dot'] }}"></span>{{ $st['label'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('lembar.admin.orders.show', $order->id) }}" class="inline-flex items-center gap-1 rounded-lg border border-border px-2.5 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                <i data-lucide="eye" class="h-3.5 w-3.5"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-xs text-muted-foreground">Belum ada data pesanan cetak.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
