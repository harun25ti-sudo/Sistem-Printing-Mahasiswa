@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.partner.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Ringkasan Mitra</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $mitra->nama_toko }}</h1>
            <p class="mt-1 text-sm text-muted-foreground">Ringkasan pesanan masuk, antrean cetak, dan pendapatan toko.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold border {{ $mitra->status === 'aktif' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-700 border-gray-200' }}">
            Status Toko: {{ $mitra->status === 'aktif' ? 'Buka' : 'Tutup' }}
        </span>
    </div>

    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 mb-6">
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-amber-50 p-2 text-amber-600"><i data-lucide="inbox" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-amber-600">Masuk</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $incomingCount }}</strong>
            <small class="text-xs text-muted-foreground">Menunggu konfirmasi</small>
        </div>
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600"><i data-lucide="printer" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-blue-600">Antrean</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $queueCount }}</strong>
            <small class="text-xs text-muted-foreground">Sedang dicetak</small>
        </div>
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><i data-lucide="check-circle" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-emerald-600">Selesai</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $completedCount }}</strong>
            <small class="text-xs text-muted-foreground">Pesanan selesai</small>
        </div>
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><i data-lucide="wallet" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-emerald-600">Terverifikasi</span>
            </div>
            <strong class="block text-xl font-bold tracking-tight text-gray-900">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</strong>
            <small class="text-xs text-muted-foreground">Total pendapatan</small>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-border">
            <h2 class="text-base font-bold text-gray-900">Pesanan Terbaru</h2>
            <a href="{{ route('lembar.partner.incoming') }}" class="text-xs font-semibold text-[#194333] hover:underline">Kelola pesanan masuk</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-xs text-muted-foreground">{{ $order->file_name }} · {{ $order->print_specs }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-muted-foreground">Belum ada pesanan untuk toko ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
