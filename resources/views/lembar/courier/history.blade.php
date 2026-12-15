@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.courier.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Riwayat Antar</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Riwayat Pengantaran</h1>
        <p class="mt-1 text-sm text-muted-foreground">Daftar pesanan yang sudah selesai diantar ke pembeli.</p>
    </div>

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Mitra</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Selesai Pada</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->partner_name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3 text-xs text-muted-foreground">{{ $order->updated_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Selesai</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-muted-foreground">Belum ada riwayat pengantaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
