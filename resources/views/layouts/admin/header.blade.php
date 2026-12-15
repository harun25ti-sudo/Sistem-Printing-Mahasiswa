<!-- DropX Admin Header -->
@php
    $notifAccounts = \App\Models\User::where('status', 'pending')->latest()->take(3)->get();
    $notifPayments = \App\Models\Order::where('payment_status', 'pending')->latest()->take(3)->get();
    $notifComplaints = \App\Models\Complaint::whereIn('status', ['open', 'reprint_ordered'])->latest()->take(3)->get();

    $totalNotifCount = \App\Models\User::where('status', 'pending')->count()
                     + \App\Models\Order::where('payment_status', 'pending')->count()
                     + \App\Models\Complaint::whereIn('status', ['open', 'reprint_ordered'])->count();
@endphp

<header class="sticky top-0 z-30 flex h-[68px] items-center justify-between border-b border-[#e4e9e3] bg-[#fbfcf9]/95 px-4 lg:px-6 backdrop-blur supports-[backdrop-filter]:bg-[#fbfcf9]/80">
  <div class="flex items-center gap-3">
    <!-- Hamburger button for mobile -->
    <button onclick="toggleMobileSidebar()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#e4e9e3] bg-white text-gray-500 shadow-sm transition hover:border-[#235b48] hover:text-[#235b48] lg:hidden" aria-label="Toggle sidebar">
      <i data-lucide="menu" class="h-5 w-5"></i>
    </button>

    <!-- Search Bar -->
    <form action="{{ route('lembar.admin.orders') }}" method="GET" class="relative hidden sm:block w-64 md:w-80">
      <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-[#7f8a83]">
        <i data-lucide="search" class="h-4 w-4"></i>
      </div>
      <input
        id="adminGlobalSearch"
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari mitra atau pesanan... (Ctrl+K)"
        class="w-full rounded-lg border border-[#e4e9e3] bg-white py-1.5 pl-9 pr-3 text-xs placeholder-[#9ba49d] focus:border-[#235b48] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#235b48] transition-all"
      >
    </form>
  </div>

  <!-- Header Right Actions -->
  <div class="flex items-center gap-2 sm:gap-3">
    <!-- Notifications Dropdown -->
    <div class="relative" id="adminNotifWrapper">
      <button
        type="button"
        onclick="toggleAdminNotif()"
        class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-[#e4e9e3] bg-white text-gray-500 shadow-sm transition hover:border-[#235b48] hover:text-[#235b48]"
        title="Notifikasi"
      >
        <i data-lucide="bell" class="h-4 w-4"></i>
        @if($totalNotifCount > 0)
          <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[#e8a36c]"></span>
        @endif
      </button>

      <!-- Dropdown Panel -->
      <div
        id="adminNotifDropdown"
        class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-xl border border-[#e4e9e3] bg-white shadow-lg overflow-hidden z-50"
      >
        <div class="flex items-center justify-between border-b border-[#e4e9e3] bg-[#fbfcf9] px-4 py-3">
          <div>
            <p class="text-xs font-bold text-gray-900">Notifikasi Admin</p>
            <p class="text-[11px] text-muted-foreground">Tindakan yang perlu segera diproses</p>
          </div>
          <span class="rounded-full bg-[#dfe9dc] px-2.5 py-0.5 text-[11px] font-semibold text-[#194333]">
            {{ $totalNotifCount }} Baru
          </span>
        </div>

        <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
          @auth
            @php
              $bellMessages = \App\Models\Message::with('sender')
                  ->where(function ($q) {
                      $q->where('recipient_id', auth()->id())
                        ->orWhere('is_broadcast', true);
                      if (auth()->user()->role === 'admin') {
                          $q->orWhereNull('recipient_id');
                      }
                  })
                  ->latest()
                  ->take(5)
                  ->get();
            @endphp
            @foreach($bellMessages as $bm)
              <a href="{{ route('lembar.messages.show', $bm->parent_id ?? $bm->id) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 mt-0.5">
                  <i data-lucide="mail" class="h-4 w-4"></i>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-semibold text-gray-900 truncate">{{ $bm->subject }}</p>
                  <p class="text-[11px] text-gray-600 truncate">{{ $bm->sender?->name ?? 'Sistem' }}: {{ $bm->body }}</p>
                </div>
              </a>
            @endforeach
          @endauth
          {{-- 1. Notifikasi Verifikasi Akun --}}
          @foreach($notifAccounts as $acc)
            <a href="{{ route('lembar.admin.verification') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
              <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 mt-0.5">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-900">Pendaftaran Akun Baru</p>
                <p class="text-[11px] text-gray-600 truncate">{{ $acc->name }} ({{ ucfirst($acc->role) }}) menunggu verifikasi</p>
                <span class="text-[10px] text-gray-400">{{ $acc->created_at->diffForHumans() }}</span>
              </div>
            </a>
          @endforeach

          {{-- 2. Notifikasi Pembayaran Menunggu --}}
          @foreach($notifPayments as $pay)
            <a href="{{ route('lembar.admin.payments') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
              <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 mt-0.5">
                <i data-lucide="credit-card" class="h-4 w-4"></i>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-900">Pembayaran Menunggu Konfirmasi</p>
                <p class="text-[11px] text-gray-600 truncate">#{{ $pay->order_number }} · {{ $pay->buyer_name }} (Rp {{ number_format($pay->total_amount, 0, ',', '.') }})</p>
                <span class="text-[10px] text-gray-400">{{ $pay->created_at->diffForHumans() }}</span>
              </div>
            </a>
          @endforeach

          {{-- 3. Notifikasi Komplain Aktif --}}
          @foreach($notifComplaints as $comp)
            <a href="{{ route('lembar.admin.complaints') }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 transition-colors">
              <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-600 mt-0.5">
                <i data-lucide="alert-triangle" class="h-4 w-4"></i>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-gray-900">Komplain Masuk ({{ $comp->ticket_number }})</p>
                <p class="text-[11px] text-gray-600 truncate">{{ $comp->title }} — {{ $comp->reporter_name }}</p>
                <span class="text-[10px] text-gray-400">{{ $comp->created_at->diffForHumans() }}</span>
              </div>
            </a>
          @endforeach

          @if($totalNotifCount === 0)
            <div class="px-4 py-8 text-center">
              <p class="text-xs font-medium text-gray-600">Tidak ada notifikasi baru</p>
              <p class="text-[11px] text-gray-400 mt-0.5">Semua antrean akun, pembayaran, dan komplain sudah tertangani.</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    <!-- Divider -->
    <div class="h-6 w-px bg-[#e4e9e3] mx-1"></div>

    <!-- User Profile Dropdown / Card -->
    @auth
      <div class="flex items-center gap-2.5 pl-1">
        <div class="h-8 w-8 rounded-full bg-[#dfe9dc] text-[#194333] font-bold text-xs flex items-center justify-center flex-shrink-0">
          {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <div class="hidden sm:block text-left">
          <p class="text-xs font-semibold text-gray-900 leading-none">{{ Auth::user()->name }}</p>
          <span class="text-[10px] text-muted-foreground font-medium">{{ Auth::user()->role_label }}</span>
          @if(session('last_login'))
            <span class="block text-[10px] text-[#7f8a83]">Login: {{ \Carbon\Carbon::parse(session('last_login'))->format('d M Y H:i') }}</span>
          @endif
        </div>
      </div>
    @else
      <div class="flex items-center gap-2">
        <a href="{{ route('login') }}" class="h-8 px-3 rounded-lg bg-[#235b48] text-white text-xs font-semibold flex items-center gap-1.5 hover:bg-[#194333] transition-colors shadow-sm">
          <i data-lucide="log-in" class="h-3.5 w-3.5"></i> Masuk
        </a>
      </div>
    @endauth
  </div>
</header>

<script>
  function toggleAdminNotif() {
    const dropdown = document.getElementById('adminNotifDropdown');
    if (dropdown) {
      dropdown.classList.toggle('hidden');
    }
  }

  // Tutup dropdown notifikasi jika klik di luar area bel
  document.addEventListener('click', function (e) {
    const wrapper = document.getElementById('adminNotifWrapper');
    const dropdown = document.getElementById('adminNotifDropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
      dropdown.classList.add('hidden');
    }
  });

  // Pintasan keyboard Ctrl+K untuk fokus ke kolom pencarian
  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      const searchInput = document.getElementById('adminGlobalSearch');
      if (searchInput) searchInput.focus();
    }
  });
</script>
