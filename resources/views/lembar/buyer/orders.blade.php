@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="flex items-center gap-2 text-sm text-muted-foreground">
            <li><a href="{{ route('lembar.buyer.home') }}" class="hover:text-gray-900 transition-colors"><i data-lucide="home" class="h-4 w-4 inline -mt-0.5"></i></a></li>
            <li class="text-gray-400">/</li>
            <li class="font-medium text-gray-900">Pesanan Saya</li>
        </ol>
    </nav>

    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Pesanan Saya</h1>
            <p class="mt-1 text-sm text-muted-foreground">Pantau pesanan, buat pesanan baru, dan unggah bukti pembayaran.</p>
        </div>
        <a href="#new-order" class="inline-flex items-center gap-2 rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">
            <i data-lucide="plus" class="h-4 w-4"></i> Pesan Cetak
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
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

    @php $currentFilter = request('filter', 'all'); @endphp
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('lembar.buyer.orders', ['filter' => 'all']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'all' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Semua</a>
            <a href="{{ route('lembar.buyer.orders', ['filter' => 'active']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'active' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Berjalan</a>
            <a href="{{ route('lembar.buyer.orders', ['filter' => 'done']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'done' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Selesai</a>
            <a href="{{ route('lembar.buyer.orders', ['filter' => 'issue']) }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $currentFilter === 'issue' ? 'bg-[#194333] text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">Perlu perhatian</a>
        </div>
        <span class="text-xs text-muted-foreground">{{ $orders->count() }} pesanan</span>
    </div>

    <div class="rounded-xl border border-border bg-white shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-gray-50 text-xs font-semibold uppercase text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="px-4 py-3">Mitra</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50/50">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-900">{{ $order->order_number }}</div>
                                <div class="text-xs text-muted-foreground">{{ $order->file_name }} · {{ $order->print_specs }}</div>
                            </td>
                            <td class="px-4 py-3 text-gray-700">{{ $order->partner_name }}</td>
                            <td class="px-4 py-3 text-xs text-muted-foreground">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-900">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                    {{ ucwords(str_replace('_', ' ', $order->status)) }}
                                </span>
                                @if($order->status === 'selesai')
                                    @if($order->buyer_confirmed_at)
                                        <div class="mt-1 text-[11px] font-semibold text-emerald-700">✓ Diterima {{ $order->buyer_confirmed_at->format('d M Y') }}</div>
                                    @else
                                        <form action="{{ route('lembar.buyer.orders.confirm', $order->id) }}" method="POST" class="mt-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-[11px] font-semibold text-white hover:bg-emerald-700">Terima Pesanan</button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($order->payment_status === 'verified')
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Terverifikasi</span>
                                @elseif($order->payment_proof)
                                    <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Menunggu verifikasi</span>
                                @else
                                    <form action="{{ route('lembar.buyer.orders.payment', $order->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        <select name="payment_method" class="rounded-lg border border-gray-200 px-2 py-1 text-xs" required>
                                            <option value="QRIS">QRIS</option>
                                            <option value="Transfer BCA">Transfer BCA</option>
                                            <option value="Transfer BRI">Transfer BRI</option>
                                        </select>
                                        <input type="text" name="sender_account" class="rounded-lg border border-gray-200 px-2 py-1 text-xs w-28" placeholder="Nama/Rekening" required>
                                        <input type="file" name="payment_proof" accept="image/*" required class="text-xs max-w-[160px]">
                                        <button type="submit" class="rounded-lg bg-[#194333] px-2.5 py-1 text-xs font-semibold text-white hover:bg-[#143528]">Upload</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-muted-foreground">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="new-order" class="rounded-xl border border-border bg-white p-6 shadow-sm max-w-3xl">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Buat Pesanan Cetak Baru</h2>
        <form action="{{ route('lembar.buyer.orders.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Mitra</label>
                    <select name="mitra_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                        @foreach($partners as $partner)
                            <option value="{{ $partner->mitra_id }}" {{ (string) request('mitra_id') === (string) $partner->mitra_id ? 'selected' : '' }}>
                                {{ $partner->nama_toko }} (BW Rp{{ number_format($partner->harga_bw, 0, ',', '.') }} / Warna Rp{{ number_format($partner->harga_warna, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">File Dokumen (PDF/DOC/DOCX, maks 10MB)</label>
                    <input type="file" name="document" accept=".pdf,.doc,.docx" class="w-full rounded-lg border border-gray-200 px-3 py-1.5 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Ukuran Kertas</label>
                    <select name="paper_size" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                        <option value="A4">A4</option>
                        <option value="F4">F4</option>
                        <option value="A3">A3</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Mode Warna</label>
                    <select name="color_mode" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                        <option value="bw">Hitam putih</option>
                        <option value="color">Berwarna</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Halaman</label>
                    <input type="number" name="pages" value="1" min="1" max="2000" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Salinan</label>
                    <input type="number" name="copies" value="1" min="1" max="100" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" required>
                </div>
            </div>
            <button type="submit" class="rounded-lg bg-[#194333] px-4 py-2 text-sm font-semibold text-white hover:bg-[#143528]">Kirim Pesanan</button>
        </form>
    </div>
</div>
@endsection
