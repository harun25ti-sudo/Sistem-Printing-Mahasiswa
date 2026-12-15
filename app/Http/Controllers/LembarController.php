<?php
namespace App\Http\Controllers;
use App\Models\Address;
use App\Models\Complaint;
use App\Models\Mitra;
use App\Models\Order;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LembarController extends Controller
{
    // Interactive full app / preview
    public function index()
    {
        return view('lembar.index');
    }

    private function buyerOrdersQuery()
    {
        $user = Auth::user();
        return Order::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('buyer_name', $user->name);
        });
    }

    // Role: Buyer
    public function buyerHome()
    {
        $user = Auth::user();
        $totalOrders = $this->buyerOrdersQuery()->count();
        $activeOrders = $this->buyerOrdersQuery()
            ->whereNotIn('status', ['selesai', 'dibatalakan', 'dibatalkan'])
            ->count();
        $latestOrder = $this->buyerOrdersQuery()->latest()->first();
        $primaryAddress = Address::where('user_id', $user->id)->where('is_primary', true)->first()
            ?? Address::where('user_id', $user->id)->first();
        $partners = Mitra::where('status', 'active')->orderByDesc('rating')->take(3)->get();
        if ($partners->isEmpty()) {
            $partners = Mitra::orderByDesc('rating')->take(3)->get();
        }

        return view('lembar.buyer.home', compact(
            'user', 'totalOrders', 'activeOrders', 'latestOrder', 'primaryAddress', 'partners'
        ));
    }

    public function buyerMarketplace(Request $request)
    {
        $query = Mitra::query();

        if ($request->filled('filter')) {
            match ($request->filter) {
                'near' => $query->where('near_campus', true),
                'color' => $query->where('cetak_warna', true),
                'delivery' => $query->where('layanan_antar', true),
                default => null,
            };
        }

        match ($request->input('sort')) {
            'price' => $query->orderBy('harga_bw'),
            'name' => $query->orderBy('nama_toko'),
            default => $query->orderByDesc('rating'),
        };

        $partners = $query->get();

        return view('lembar.buyer.marketplace', compact('partners'));
    }

    public function buyerOrders(Request $request)
    {
        $query = $this->buyerOrdersQuery();

        if ($request->filled('filter')) {
            match ($request->filter) {
                'active' => $query->whereNotIn('status', ['selesai', 'dibatalkan', 'dibatalakan']),
                'done' => $query->where('status', 'selesai'),
                'issue' => $query->where(function ($q) {
                    $q->where('payment_status', 'rejected')->orWhere('status', 'dibatalkan');
                }),
                default => null,
            };
        }

        $orders = $query->latest()->get();
        $partners = Mitra::orderBy('nama_toko')->get();

        return view('lembar.buyer.orders', compact('orders', 'partners'));
    }

    public function storeOrder(Request $request)
    {
        $data = $request->validate([
            'mitra_id' => 'required|exists:mitra,mitra_id',
            'document' => 'required|file|mimes:pdf,doc,docx|max:10240',
            'paper_size' => 'required|in:A4,F4,A3',
            'color_mode' => 'required|in:bw,color',
            'pages' => 'required|integer|min:1|max:2000',
            'copies' => 'required|integer|min:1|max:100',
        ]);

        $mitra = Mitra::findOrFail($data['mitra_id']);
        $unitPrice = $data['color_mode'] === 'color' ? (int) $mitra->harga_warna : (int) $mitra->harga_bw;
        $totalAmount = max(1000, $unitPrice * (int) $data['pages'] * (int) $data['copies']);

        $file = $request->file('document');
        $filePath = $file->store('orders/documents', 'public');
        $colorLabel = $data['color_mode'] === 'color' ? 'Berwarna' : 'Hitam putih';

        Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'print_specs' => "{$data['paper_size']} · {$colorLabel} · {$data['pages']} hal · {$data['copies']} salinan",
            'buyer_name' => Auth::user()->name,
            'partner_name' => $mitra->nama_toko,
            'total_amount' => $totalAmount,
            'status' => 'menunggu_bayar',
            'payment_status' => 'pending',
        ]);

        return redirect()->route('lembar.buyer.orders')->with('success', 'Pesanan berhasil dibuat. Silakan upload bukti pembayaran.');
    }

    public function uploadPayment(Request $request, $id)
    {
        $order = $this->buyerOrdersQuery()->where('id', $id)->firstOrFail();

        $data = $request->validate([
            'payment_method' => 'required|string|max:50',
            'sender_account' => 'required|string|max:100',
            'payment_proof' => 'required|image|max:5120',
        ]);

        $proofPath = $request->file('payment_proof')->store('orders/payments', 'public');

        $order->update([
            'payment_method' => $data['payment_method'],
            'sender_account' => $data['sender_account'],
            'payment_proof' => $proofPath,
            'payment_uploaded_at' => now(),
            'payment_status' => 'pending',
        ]);

        return redirect()->route('lembar.buyer.orders')->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function confirmBuyerOrder($id)
    {
        $order = $this->buyerOrdersQuery()->where('id', $id)->where('status', 'selesai')->firstOrFail();
        $order->update(['buyer_confirmed_at' => now()]);
        return redirect()->route('lembar.buyer.orders')->with('success', "Pesanan {$order->order_number} telah dikonfirmasi diterima.");
    }

    public function buyerAddresses()
    {
        $addresses = Address::where('user_id', Auth::id())->orderByDesc('is_primary')->latest()->get();
        return view('lembar.buyer.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $data = $request->validate([
            'label' => 'required|string|max:60',
            'recipient_name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address_line' => 'required|string|max:500',
            'notes' => 'nullable|string|max:255',
            'is_primary' => 'nullable|boolean',
        ]);

        $isPrimary = $request->boolean('is_primary') || !Address::where('user_id', Auth::id())->exists();
        if ($isPrimary) {
            Address::where('user_id', Auth::id())->update(['is_primary' => false]);
        }

        Address::create([
            'user_id' => Auth::id(),
            'label' => $data['label'],
            'recipient_name' => $data['recipient_name'],
            'phone' => $data['phone'],
            'address_line' => $data['address_line'],
            'notes' => $data['notes'] ?? null,
            'is_primary' => $isPrimary,
        ]);

        return redirect()->route('lembar.buyer.addresses')->with('success', 'Alamat berhasil disimpan.');
    }

    public function setPrimaryAddress($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        Address::where('user_id', Auth::id())->update(['is_primary' => false]);
        $address->update(['is_primary' => true]);

        return redirect()->route('lembar.buyer.addresses')->with('success', 'Alamat utama diperbarui.');
    }

    public function deleteAddress($id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $wasPrimary = $address->is_primary;
        $address->delete();

        if ($wasPrimary) {
            Address::where('user_id', Auth::id())->latest()->first()?->update(['is_primary' => true]);
        }

        return redirect()->route('lembar.buyer.addresses')->with('success', 'Alamat dihapus.');
    }

    public function buyerProfile()
    {
        $user = Auth::user();
        $pelanggan = Pelanggan::where('email', $user->email)->first();
        return view('lembar.buyer.profile', compact('user', 'pelanggan'));
    }

    public function updateBuyerProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
        ]);

        $oldEmail = $user->email;
        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        $pelanggan = Pelanggan::where('email', $oldEmail)->first();
        if ($pelanggan) {
            $parts = explode(' ', $data['name'], 2);
            $pelanggan->update([
                'first_name' => $parts[0],
                'last_name' => $parts[1] ?? '',
                'email' => $data['email'],
                'phone' => $data['phone'] ?? $pelanggan->phone,
            ]);
        }

        return redirect()->route('lembar.buyer.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    private function currentMitra()
    {
        $user = Auth::user();
        return Mitra::firstOrCreate(
            ['email' => $user->email],
            [
                'nama_toko' => $user->name,
                'nama_pemilik' => $user->name,
                'phone' => '-',
                'alamat' => '-',
                'harga_bw' => 300,
                'harga_warna' => 1000,
                'kapasitas_maks' => 6,
            ]
        );
    }

    private function partnerOrdersQuery(Mitra $mitra)
    {
        return Order::where('partner_name', $mitra->nama_toko);
    }

    // Role: Partner
    public function partnerDashboard()
    {
        $mitra = $this->currentMitra();
        $incomingCount = $this->partnerOrdersQuery($mitra)->where('status', 'menunggu_mitra')->count();
        $queueCount = $this->partnerOrdersQuery($mitra)->where('status', 'sedang_dicetak')->count();
        $completedCount = $this->partnerOrdersQuery($mitra)->where('status', 'selesai')->count();
        $totalRevenue = $this->partnerOrdersQuery($mitra)->where('payment_status', 'verified')->sum('total_amount');
        $recentOrders = $this->partnerOrdersQuery($mitra)->latest()->take(5)->get();

        return view('lembar.partner.dashboard', compact(
            'mitra', 'incomingCount', 'queueCount', 'completedCount', 'totalRevenue', 'recentOrders'
        ));
    }

    public function partnerIncoming()
    {
        $mitra = $this->currentMitra();
        $orders = $this->partnerOrdersQuery($mitra)->where('status', 'menunggu_mitra')->latest()->get();
        return view('lembar.partner.incoming', compact('mitra', 'orders'));
    }

    public function acceptPartnerOrder($id)
    {
        $mitra = $this->currentMitra();
        $order = $this->partnerOrdersQuery($mitra)->where('id', $id)->firstOrFail();
        $order->update(['status' => 'sedang_dicetak']);
        return redirect()->route('lembar.partner.incoming')->with('success', "Pesanan {$order->order_number} diterima dan masuk antrean cetak.");
    }

    public function rejectPartnerOrder($id)
    {
        $mitra = $this->currentMitra();
        $order = $this->partnerOrdersQuery($mitra)->where('id', $id)->firstOrFail();
        $order->update(['status' => 'dibatalkan']);
        return redirect()->route('lembar.partner.incoming')->with('success', "Pesanan {$order->order_number} ditolak.");
    }

    public function partnerQueue()
    {
        $mitra = $this->currentMitra();
        $orders = $this->partnerOrdersQuery($mitra)->where('status', 'sedang_dicetak')->oldest()->get();
        return view('lembar.partner.queue', compact('mitra', 'orders'));
    }

    public function markPartnerOrderReady($id)
    {
        $mitra = $this->currentMitra();
        $order = $this->partnerOrdersQuery($mitra)->where('id', $id)->firstOrFail();
        $order->update(['status' => 'siap_diantar']);
        return redirect()->route('lembar.partner.queue')->with('success', "Pesanan {$order->order_number} ditandai siap diantar.");
    }

    public function partnerServices()
    {
        $mitra = $this->currentMitra();
        return view('lembar.partner.services', compact('mitra'));
    }

    public function updatePartnerServices(Request $request)
    {
        $mitra = $this->currentMitra();
        $data = $request->validate([
            'nama_toko' => 'required|string|max:120',
            'lokasi' => 'nullable|string|max:120',
            'alamat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'harga_bw' => 'required|integer|min:50',
            'harga_warna' => 'required|integer|min:100',
        ]);

        $mitra->update([
            ...$data,
            'cetak_warna' => $request->boolean('cetak_warna'),
            'layanan_antar' => $request->boolean('layanan_antar'),
            'near_campus' => $request->boolean('near_campus'),
        ]);

        return redirect()->route('lembar.partner.services')->with('success', 'Layanan dan harga berhasil diperbarui.');
    }

    public function partnerSchedule()
    {
        $mitra = $this->currentMitra();
        $activeQueue = $this->partnerOrdersQuery($mitra)->where('status', 'sedang_dicetak')->count();
        return view('lembar.partner.schedule', compact('mitra', 'activeQueue'));
    }

    public function updatePartnerSchedule(Request $request)
    {
        $mitra = $this->currentMitra();
        $data = $request->validate([
            'status' => 'required|in:aktif,nonaktif',
            'kapasitas_maks' => 'required|integer|min:1|max:100',
        ]);
        $mitra->update($data);
        return redirect()->route('lembar.partner.schedule')->with('success', 'Jadwal & kapasitas berhasil diperbarui.');
    }

    public function partnerRevenue()
    {
        $mitra = $this->currentMitra();
        $orders = $this->partnerOrdersQuery($mitra)->where('payment_status', 'verified')->latest()->get();
        $totalRevenue = $orders->sum('total_amount');
        $completedRevenue = $orders->where('status', 'selesai')->sum('total_amount');
        return view('lembar.partner.revenue', compact('mitra', 'orders', 'totalRevenue', 'completedRevenue'));
    }

    // Role: Courier
    public function courierDashboard()
    {
        $user = Auth::user();
        $readyCount = Order::where('status', 'siap_diantar')->whereNull('courier_id')->count();
        $myTasksCount = Order::where('status', 'siap_diantar')->where('courier_id', $user->id)->count();
        $completedCount = Order::where('status', 'selesai')->where('courier_id', $user->id)->count();
        $availableOrders = Order::where('status', 'siap_diantar')->whereNull('courier_id')->latest()->get();

        return view('lembar.courier.dashboard', compact('user', 'readyCount', 'myTasksCount', 'completedCount', 'availableOrders'));
    }

    public function claimCourierTask($id)
    {
        $user = Auth::user();
        $order = Order::where('status', 'siap_diantar')->whereNull('courier_id')->findOrFail($id);
        $order->update([
            'courier_id' => $user->id,
            'courier_name' => $user->name,
        ]);

        return redirect()->route('lembar.courier.tasks')->with('success', "Pesanan {$order->order_number} berhasil diambil. Silakan lakukan pengantaran.");
    }

    public function courierTasks()
    {
        $orders = Order::where('status', 'siap_diantar')->where('courier_id', Auth::id())->oldest()->get();
        return view('lembar.courier.tasks', compact('orders'));
    }

    public function completeCourierTask(Request $request, $id)
    {
        $request->validate([
            'delivery_proof' => 'required|image|max:5120',
        ]);

        $order = Order::where('status', 'siap_diantar')->where('courier_id', Auth::id())->findOrFail($id);
        $proofPath = $request->file('delivery_proof')->store('orders/deliveries', 'public');

        $order->update([
            'delivery_proof' => $proofPath,
            'status' => 'selesai',
        ]);
        return redirect()->route('lembar.courier.tasks')->with('success', "Pesanan {$order->order_number} selesai diantar.");
    }

    public function courierHistory()
    {
        $orders = Order::where('status', 'selesai')->where('courier_id', Auth::id())->latest()->get();
        return view('lembar.courier.history', compact('orders'));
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

        if ($request->filled('from')) {
            $query->where('created_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->where('created_at', '<=', $request->input('to'));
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

    public function adminOrderDetail($id)
    {
        $order = Order::findOrFail($id);
        $mitra = Mitra::where('nama_toko', $order->partner_name)->first();
        $mitraUser = $mitra ? \App\Models\User::where('email', $mitra->email)->first() : null;
        $pelanggan = $order->user_id ? \App\Models\User::find($order->user_id) : null;

        return view('admin.orders.show', compact('order', 'mitra', 'mitraUser', 'pelanggan'));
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
