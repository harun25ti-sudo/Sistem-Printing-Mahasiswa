<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()?->role;
        if ($role === 'pelanggan') {
            return redirect()->route('lembar.buyer.home');
        }
        if ($role === 'mitra') {
            return redirect()->route('lembar.partner.dashboard');
        }
        if ($role === 'kurir') {
            return redirect()->route('lembar.courier.dashboard');
        }

        // 1. Statistik Utama dari Database
        $totalPendapatan = Order::where('payment_status', 'verified')->sum('total_amount');
        $totalPelanggan  = User::where('role', 'pelanggan')->count();
        $totalPesanan    = Order::count();
        $pesananSelesai  = Order::where('status', 'selesai')->count();

        // Hitung persentase ketepatan / penyelesaian (fallback 100% jika belum ada pesanan)
        $tingkatKetepatan = $totalPesanan > 0
            ? round((($totalPesanan - Complaint::where('status', '!=', 'resolved')->count()) / $totalPesanan) * 100, 1)
            : 100;

        // 2. Pesanan Cetak Terbaru (5 data terakhir dari tabel orders)
        $recentOrders = Order::latest()->take(5)->get();

        // 3. Rata-rata Transaksi
        $rataRataTransaksi = Order::where('payment_status', 'verified')->avg('total_amount') ?? 0;

        // 4. Data Grafik Mingguan (Senin - Minggu berdasarkan data orders + baseline)
        $ordersByDay = Order::select(
            DB::raw('DAYOFWEEK(created_at) as day_num'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('day_num')
        ->pluck('total', 'day_num')
        ->toArray();

        // DAYOFWEEK MySQL/SQLite: 1=Min, 2=Sen, 3=Sel, 4=Rab, 5=Kam, 6=Jum, 7=Sab
        $chartPesanan = [
            $ordersByDay[2] ?? 0, // Sen
            $ordersByDay[3] ?? 0, // Sel
            $ordersByDay[4] ?? 0, // Rab
            $ordersByDay[5] ?? 0, // Kam
            $ordersByDay[6] ?? 0, // Jum
            $ordersByDay[7] ?? 0, // Sab
            $ordersByDay[1] ?? 0, // Min
        ];

        // 5. Ringkasan Aktivitas Terkini (gabungan pesanan terbaru & komplain aktif)
        $latestComplaint = Complaint::latest()->first();
        $pendingVerifications = User::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'totalPelanggan',
            'totalPesanan',
            'pesananSelesai',
            'tingkatKetepatan',
            'recentOrders',
            'rataRataTransaksi',
            'chartPesanan',
            'latestComplaint',
            'pendingVerifications'
        ));
    }

    public function exportLaporan()
    {
        $orders = Order::latest()->get();
        $filename = 'laporan-pesanan-printing-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nomor Pesanan', 'File Dokumen', 'Spesifikasi', 'Pembeli', 'Mitra', 'Total (Rp)', 'Status Pesanan', 'Status Pembayaran', 'Tanggal']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->file_name,
                    $order->print_specs,
                    $order->buyer_name,
                    $order->partner_name,
                    $order->total_amount,
                    $order->status,
                    $order->payment_status,
                    $order->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
