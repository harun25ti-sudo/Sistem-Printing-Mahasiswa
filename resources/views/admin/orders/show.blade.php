@extends('layouts.admin.app')

@section('content')
<div class="py-4 max-w-4xl">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li><a href="{{ route('lembar.admin.orders') }}" class="hover:text-gray-900 transition-colors">Semua Pesanan</a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">{{ $order->order_number }}</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Struk & Detail Pesanan</h1>
            <p class="mt-1 text-sm text-muted-foreground">{{ $order->order_number }} · Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('lembar.admin.orders') }}" class="inline-flex items-center gap-2 rounded-lg border border-border bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mb-6">
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-muted-foreground mb-3">Detail Pelanggan</h2>
            <p class="text-base font-bold text-gray-900">{{ $order->buyer_name }}</p>
            <p class="text-xs text-muted-foreground mt-1">Email: {{ $pelanggan?->email ?? '-' }}</p>
            <p class="text-xs text-muted-foreground mt-1">
                Konfirmasi Pelanggan:
                @if($order->buyer_confirmed_at)
                    <span class="font-semibold text-emerald-700">Diterima ({{ $order->buyer_confirmed_at->format('d M Y, H:i') }})</span>
                @else
                    <span class="text-amber-600 font-semibold">Belum dikonfirmasi</span>
                @endif
            </p>
            @if($pelanggan)
                <a href="{{ route('lembar.messages.index', ['to' => $pelanggan->id, 'order_id' => $order->id, 'subject' => 'Pesanan ' . $order->order_number]) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">
                    <i data-lucide="mail" class="h-3.5 w-3.5"></i> Hubungi Pelanggan
                </a>
            @endif
        </div>

        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-muted-foreground mb-3">Detail Mitra & Kurir</h2>
            <p class="text-base font-bold text-gray-900">{{ $order->partner_name }}</p>
            <p class="text-xs text-muted-foreground mt-1">Alamat Mitra: {{ $mitra?->alamat ?? '-' }}</p>
            <p class="text-xs text-muted-foreground mt-2">
                Kurir Pengantar: <strong class="text-gray-900">{{ $order->courier_name ?? 'Belum diambil kurir' }}</strong>
            </p>
            <div class="mt-3 flex flex-wrap gap-2">
                @if($mitraUser)
                    <a href="{{ route('lembar.messages.index', ['to' => $mitraUser->id, 'order_id' => $order->id, 'subject' => 'Pesanan ' . $order->order_number]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        <i data-lucide="store" class="h-3.5 w-3.5"></i> Hubungi Mitra
                    </a>
                @endif
                @if($order->courier_id)
                    <a href="{{ route('lembar.messages.index', ['to' => $order->courier_id, 'order_id' => $order->id, 'subject' => 'Pesanan ' . $order->order_number]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">
                        <i data-lucide="truck" class="h-3.5 w-3.5"></i> Hubungi Kurir
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-white p-5 shadow-sm mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-muted-foreground mb-3">Detail Pesanan</h2>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 text-sm">
            <div><span class="text-muted-foreground">File Dokumen:</span> <strong class="text-gray-900">{{ $order->file_name }}</strong></div>
            <div><span class="text-muted-foreground">Spesifikasi:</span> <strong class="text-gray-900">{{ $order->print_specs }}</strong></div>
            <div><span class="text-muted-foreground">Total Tagihan:</span> <strong class="text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></div>
            <div><span class="text-muted-foreground">Status Pesanan:</span> <strong class="text-gray-900">{{ ucwords(str_replace('_', ' ', $order->status)) }}</strong></div>
            <div><span class="text-muted-foreground">Metode Bayar:</span> <strong class="text-gray-900">{{ $order->payment_method ?? '-' }}</strong></div>
            <div><span class="text-muted-foreground">Status Pembayaran:</span> <strong class="text-gray-900">{{ ucfirst($order->payment_status) }}</strong></div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-muted-foreground mb-3">Foto Bukti Pengiriman (Kurir)</h2>
            @if($order->delivery_proof)
                <img src="{{ asset('storage/' . $order->delivery_proof) }}" alt="Bukti pengiriman kurir" class="w-full rounded-lg border border-border object-cover max-h-80">
            @else
                <p class="text-sm text-muted-foreground py-6 text-center">Belum ada foto bukti pengiriman dari kurir.</p>
            @endif
        </div>

        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-muted-foreground mb-3">Foto Bukti Pembayaran</h2>
            @if($order->payment_proof)
                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti pembayaran" class="w-full rounded-lg border border-border object-cover max-h-80">
            @else
                <p class="text-sm text-muted-foreground py-6 text-center">Belum ada foto bukti pembayaran.</p>
            @endif
        </div>
    </div>
</div>
@endsection
