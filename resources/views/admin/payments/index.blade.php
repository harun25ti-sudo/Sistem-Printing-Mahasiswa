@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Verifikasi Pembayaran</li>
        </ol>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-xs font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Verifikasi Pembayaran</h1>
            <p class="mt-1 text-sm text-muted-foreground">Periksa bukti transfer dan konfirmasi pembayaran sebelum pesanan diteruskan ke mitra.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($pendingPayments->count() > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 border border-amber-200">
                    <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                    {{ $pendingPayments->count() }} Pembayaran Menunggu
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
                    Semua Pembayaran Terverifikasi
                </span>
            @endif
        </div>
    </div>

    {{-- Alert notice --}}
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50/70 p-4 text-sm text-blue-900">
        <i data-lucide="info" class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5"></i>
        <div>
            <strong class="font-semibold block">Verifikasi Cepat Sistem Kasir:</strong>
            <p class="text-xs text-blue-800 mt-0.5">Setiap pesanan yang disetujui akan langsung mengubah status pesanan menjadi antrean cetak pada ruang kerja Mitra.</p>
        </div>
    </div>

    {{-- Pending Payments List --}}
    <div class="space-y-4">
        @forelse($pendingPayments as $payment)
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 flex-wrap pb-4 border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm flex-shrink-0">
                        <i data-lucide="wallet" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <strong class="text-sm font-bold text-gray-900">{{ $payment->order_number }}</strong>
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-2xs font-semibold text-amber-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Menunggu Verifikasi
                            </span>
                        </div>
                        <p class="text-xs text-muted-foreground mt-0.5">Pembeli: <strong>{{ $payment->buyer_name }}</strong> · Mitra: <strong>{{ $payment->partner_name }}</strong></p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xs text-muted-foreground block">Nominal Transfer</span>
                    <strong class="text-lg font-bold text-[#194333]">Rp{{ number_format($payment->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-4 text-xs">
                <div class="rounded-lg bg-gray-50 p-3 border border-border">
                    <span class="text-muted-foreground block">Metode Pembayaran</span>
                    <strong class="text-gray-900 block mt-0.5 font-semibold">{{ $payment->payment_method ?? '-' }}</strong>
                </div>
                <div class="rounded-lg bg-gray-50 p-3 border border-border">
                    <span class="text-muted-foreground block">Waktu Unggah Bukti</span>
                    <strong class="text-gray-900 block mt-0.5 font-semibold">{{ $payment->payment_uploaded_at ? $payment->payment_uploaded_at->format('d M Y · H:i') . ' WIB' : '-' }}</strong>
                </div>
                <div class="rounded-lg bg-gray-50 p-3 border border-border">
                    <span class="text-muted-foreground block">Nama Rekening Pengirim</span>
                    <strong class="text-gray-900 block mt-0.5 font-semibold">{{ $payment->sender_account ?? '-' }}</strong>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2 flex-wrap">
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <i data-lucide="file-check" class="h-4 w-4 text-emerald-600"></i>
                    Bukti transfer terlampir ({{ $payment->payment_proof ?? 'Belum ada file' }})
                </div>
                <div class="flex items-center gap-2">
                    <form action="{{ route('lembar.admin.payments.reject', $payment->id) }}" method="POST" onsubmit="return confirm('Tolak pembayaran untuk pesanan {{ $payment->order_number }}?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100 transition-colors">
                            <i data-lucide="x" class="h-3.5 w-3.5"></i> Tolak
                        </button>
                    </form>

                    <form action="{{ route('lembar.admin.payments.verify', $payment->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#235b48] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#194333] transition-colors shadow-sm">
                            <i data-lucide="check" class="h-3.5 w-3.5"></i> Verifikasi Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="rounded-xl border border-border bg-white p-6 text-center text-xs text-muted-foreground">
            Tidak ada pembayaran yang menunggu verifikasi saat ini.
        </div>
        @endforelse

        {{-- Verified / Rejected History --}}
        @foreach($historyPayments as $history)
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm opacity-80">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="{{ $history->payment_status === 'verified' ? 'check-circle-2' : 'x-circle' }}" class="h-4 w-4 {{ $history->payment_status === 'verified' ? 'text-emerald-600' : 'text-red-600' }}"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <strong class="text-xs font-bold text-gray-900">{{ $history->order_number }}</strong>
                            @if($history->payment_status === 'verified')
                                <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-2xs font-medium text-emerald-700">Terverifikasi</span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-2xs font-medium text-red-700">Ditolak</span>
                            @endif
                        </div>
                        <p class="text-2xs text-muted-foreground mt-0.5">{{ $history->buyer_name }} · {{ $history->payment_method }} · Rp{{ number_format($history->total_amount, 0, ',', '.') }}</p>
                    </div>
                </div>
                <span class="text-2xs text-muted-foreground">{{ $history->payment_uploaded_at ? $history->payment_uploaded_at->format('d M Y · H:i') . ' WIB' : '' }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
