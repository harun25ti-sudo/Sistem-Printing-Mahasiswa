@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.courier.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Dashboard Kurir</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Halo, {{ explode(' ', $user->name)[0] }}.</h1>
            <p class="mt-1 text-sm text-muted-foreground">Ambil pesanan yang siap diantar untuk masuk ke daftar tugasmu.</p>
        </div>
        <a href="{{ route('lembar.courier.tasks') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">
            <i data-lucide="truck" class="h-4 w-4"></i> Tugas Antar Saya ({{ $myTasksCount }})
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 mb-6">
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-amber-50 p-2 text-amber-600"><i data-lucide="package" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-amber-600">Tersedia</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $readyCount }}</strong>
            <small class="text-xs text-muted-foreground">Siap diambil kurir</small>
        </div>
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-blue-50 p-2 text-blue-600"><i data-lucide="truck" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-blue-600">Tugas Saya</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $myTasksCount }}</strong>
            <small class="text-xs text-muted-foreground">Sedang saya antar</small>
        </div>
        <div class="rounded-xl border border-border bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600"><i data-lucide="check-circle" class="h-4 w-4"></i></span>
                <span class="text-xs font-semibold text-emerald-600">Selesai</span>
            </div>
            <strong class="block text-2xl font-bold tracking-tight text-gray-900">{{ $completedCount }}</strong>
            <small class="text-xs text-muted-foreground">Total pengantaran saya</small>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-border">
            <h2 class="text-base font-bold text-gray-900">Pesanan Siap Diantar (Belum Diambil)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Mitra</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($availableOrders as $order)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-xs text-muted-foreground">{{ $order->file_name }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->partner_name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('lembar.courier.tasks.claim', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">Ambil Pesanan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-muted-foreground">Tidak ada pesanan yang tersedia untuk diambil saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
