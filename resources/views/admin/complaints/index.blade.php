@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Pusat Komplain</li>
        </ol>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Komplain & Resolusi Masalah</h1>
            <p class="mt-1 text-sm text-muted-foreground">Catat dan tindak lanjuti komplain pesanan dari pembeli maupun mitra.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($activeComplaints->count() > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 border border-red-200">
                    <span class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></span>
                    {{ $activeComplaints->count() }} Tiket Aktif
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
                    Tidak Ada Komplain Aktif
                </span>
            @endif
        </div>
    </div>

    {{-- Active Complaints List --}}
    <div class="space-y-4">
        @forelse($activeComplaints as $item)
        <div class="rounded-xl border border-red-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4 flex-wrap pb-4 border-b border-border">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold text-sm flex-shrink-0">
                        <i data-lucide="alert-triangle" class="h-5 w-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <strong class="text-sm font-bold text-gray-900">{{ $item->ticket_number }} · {{ $item->title }}</strong>
                            @if($item->status === 'reprint_ordered')
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-2xs font-semibold text-amber-700">
                                    Proses Cetak Ulang
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2.5 py-0.5 text-2xs font-semibold text-red-700">
                                    Butuh Tindak Lanjut
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-muted-foreground mt-0.5">Nomor Pesanan: <strong>{{ $item->order_number }}</strong> · Pelapor: <strong>{{ $item->reporter_name }}</strong></p>
                    </div>
                </div>
                <span class="text-xs text-muted-foreground">Dilaporkan {{ $item->created_at->diffForHumans() }}</span>
            </div>

            <div class="my-4 text-xs space-y-2 bg-[#fbfcf9] p-4 rounded-xl border border-border">
                <p class="text-gray-800 leading-relaxed">
                    <strong>Pesan Komplain:</strong> "{{ $item->message }}"
                </p>
                <div class="flex items-center gap-4 text-muted-foreground pt-1">
                    <span>Mitra terlapor: <strong>{{ $item->partner_name }}</strong></span>
                    <span>·</span>
                    <span>Status pesanan: <strong>{{ $item->order_status_note }}</strong></span>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2 flex-wrap">
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <i data-lucide="paperclip" class="h-4 w-4 text-gray-400"></i>
                    @if($item->attachments)
                        Foto bukti lampiran komplain ({{ $item->attachments }})
                    @else
                        Tidak ada lampiran foto
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if($item->status !== 'reprint_ordered')
                    <form action="{{ route('lembar.admin.complaints.reprint', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                            <i data-lucide="rotate-ccw" class="h-3.5 w-3.5"></i> Perintahkan Cetak Ulang
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('lembar.admin.complaints.resolve', $item->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-[#235b48] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#194333] transition-colors shadow-sm">
                            <i data-lucide="check" class="h-3.5 w-3.5"></i> Selesaikan Kasus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="rounded-xl border border-border bg-white p-6 text-center text-xs text-muted-foreground">
            Tidak ada komplain aktif yang memerlukan tindak lanjut.
        </div>
        @endforelse

        {{-- Resolved State --}}
        @foreach($resolvedComplaints as $resolved)
        <div class="rounded-xl border border-border bg-white p-5 shadow-sm opacity-75">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-3">
                    <div class="h-9 w-9 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="check-circle" class="h-4 w-4 text-emerald-600"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <strong class="text-xs font-bold text-gray-900">{{ $resolved->ticket_number }} · {{ $resolved->title }}</strong>
                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-2xs font-medium text-emerald-700">
                                Selesai
                            </span>
                        </div>
                        <p class="text-2xs text-muted-foreground mt-0.5">{{ $resolved->order_number }} · {{ $resolved->resolution_note ?? $resolved->message }}</p>
                    </div>
                </div>
                <span class="text-2xs text-muted-foreground">{{ $resolved->created_at->format('d M Y') }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
