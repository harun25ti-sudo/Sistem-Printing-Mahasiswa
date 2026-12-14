@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.partner.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Pesanan Masuk</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pesanan Masuk</h1>
        <p class="mt-1 text-sm text-muted-foreground">Terima atau tolak pesanan yang sudah diverifikasi pembayarannya.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Pembeli</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-xs text-muted-foreground">{{ $order->file_name }} · {{ $order->print_specs }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <form action="{{ route('lembar.partner.incoming.accept', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">Terima</button>
                                    </form>
                                    <form action="{{ route('lembar.partner.incoming.reject', $order->id) }}" method="POST" onsubmit="return confirm('Tolak pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Tolak</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-muted-foreground">Tidak ada pesanan masuk saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
