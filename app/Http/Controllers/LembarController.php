<?php
namespace App\Http\Controllers;
use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\Request;

class LembarController extends Controller
{
    // Interactive full app / preview
    public function index()
    {
        return view('lembar.index');
    }

    // Role: Buyer
    public function buyerHome()
    {
        return view('lembar.buyer.home');
    }

    public function buyerMarketplace()
    {
        return view('lembar.buyer.marketplace');
    }

    public function buyerOrders()
    {
        return view('lembar.buyer.orders');
    }

    public function buyerAddresses()
    {
        return view('lembar.buyer.addresses');
    }

    public function buyerProfile()
    {
        return view('lembar.buyer.profile');
    }

    // Role: Partner
    public function partnerDashboard()
    {
        return view('lembar.partner.dashboard', ['defaultRole' => 'partner']);
    }

    public function partnerIncoming()
    {
        return view('lembar.partner.incoming', ['defaultRole' => 'partner']);
    }

    public function partnerQueue()
    {
        return view('lembar.partner.queue', ['defaultRole' => 'partner']);
    }

    public function partnerServices()
    {
        return view('lembar.partner.services', ['defaultRole' => 'partner']);
    }

    public function partnerSchedule()
    {
        return view('lembar.partner.schedule', ['defaultRole' => 'partner']);
    }

    public function partnerRevenue()
    {
        return view('lembar.partner.revenue', ['defaultRole' => 'partner']);
    }

    // Role: Courier
    public function courierDashboard()
    {
        return view('lembar.courier.dashboard', ['defaultRole' => 'courier']);
    }

    public function courierTasks()
    {
        return view('lembar.courier.tasks', ['defaultRole' => 'courier']);
    }

    public function courierHistory()
    {
        return view('lembar.courier.history', ['defaultRole' => 'courier']);
    }

    // Role: Administrator (Render ke Template Admin DropX / Lembar Admin Theme)
    public function adminDashboard()
    {
        return redirect()->route('dashboard');
    }

    public function adminPartners()
    {
        return redirect()->route('mitra.index');
    }

public function adminOrders(Request $request)
    {
        $filter      = $request->query('status', 'all');
        $searchQuery = $request->query('q');

        $query = Order::latest();

        if ($searchQuery) {
            $query->where(function ($q) use ($searchQuery) {
                $q->where('order_number', 'like', "%{$searchQuery}%")
                  ->orWhere('buyer_name', 'like', "%{$searchQuery}%")
                  ->orWhere('partner_name', 'like', "%{$searchQuery}%")
                  ->orWhere('file_name', 'like', "%{$searchQuery}%");
            });
        }

        if ($filter === 'berjalan') {
            $query->whereIn('status', ['menunggu_bayar', 'menunggu_mitra', 'sedang_dicetak', 'siap_diantar']);
        } elseif ($filter === 'selesai') {
            $query->where('status', 'selesai');
        }

        $orders = $query->get();

        $counts = [
            'total'    => Order::count(),
            'proses'   => Order::whereIn('status', ['sedang_dicetak', 'siap_diantar'])->count(),
            'menunggu' => Order::whereIn('status', ['menunggu_bayar', 'menunggu_mitra'])->count(),
            'selesai'  => Order::where('status', 'selesai')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts', 'filter'));
    }

    public function adminPayments()
    {
        $pendingPayments = Order::where('payment_status', 'pending')->latest()->get();
        $historyPayments = Order::whereIn('payment_status', ['verified', 'rejected'])->latest()->get();

        return view('admin.payments.index', compact('pendingPayments', 'historyPayments'));
    }

    public function verifyPayment($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'payment_status' => 'verified',
            'status' => 'menunggu_mitra', // Otomatis diteruskan ke antrean mitra
        ]);

        return redirect()->back()->with('success', "Pembayaran {$order->order_number} berhasil diverifikasi! Pesanan diteruskan ke Mitra.");
    }

    public function rejectPayment($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'payment_status' => 'rejected',
            'status' => 'dibatalkan',
        ]);

        return redirect()->back()->with('error', "Pembayaran {$order->order_number} ditolak.");
    }
    public function adminComplaints()
    {
        $activeComplaints = Complaint::whereIn('status', ['open', 'reprint_ordered'])->latest()->get();
        $resolvedComplaints = Complaint::where('status', 'resolved')->latest()->get();

        return view('admin.complaints.index', compact('activeComplaints', 'resolvedComplaints'));
    }

    public function reprintComplaint($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'status' => 'reprint_ordered',
            'order_status_note' => 'Perintah Cetak Ulang Dikirim ke Mitra',
        ]);

        return redirect()->back()->with('success', "Notifikasi konfirmasi cetak ulang untuk tiket {$complaint->ticket_number} telah dikirimkan ke {$complaint->partner_name}.");
    }

    public function resolveComplaint($id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->update([
            'status' => 'resolved',
            'order_status_note' => 'Kasus Selesai',
            'resolution_note' => 'Komplain telah ditindaklanjuti dan diselesaikan oleh Admin.',
        ]);

        return redirect()->back()->with('success', "Komplain {$complaint->ticket_number} ditandai selesai dan solusi telah dikirimkan ke pelanggan.");
    }
}
