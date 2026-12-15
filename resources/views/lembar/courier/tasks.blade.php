@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.courier.dashboard') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Tugas Antar</li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Tugas Antar</h1>
        <p class="mt-1 text-sm text-muted-foreground">Daftar pesanan berstatus siap diantar. Tandai selesai setelah diterima pembeli.</p>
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

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Mitra Asal</th>
                        <th class="px-4 py-3">Pembeli</th>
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
                            <td class="px-4 py-3 text-gray-700">{{ $order->partner_name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->buyer_name }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('lembar.courier.tasks.complete', $order->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-xs font-medium text-gray-700">Upload bukti pengiriman (foto bersama wajah pelanggan)</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="file" name="delivery_proof" accept="image/*" required class="text-xs max-w-[200px]">
                                        <button type="submit" class="rounded-lg bg-[#194333] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#143528]">Selesai Diantar</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-muted-foreground">Tidak ada tugas antar saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
