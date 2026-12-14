@php
    $user = auth()->user();
    $role = $user?->role ?? 'pelanggan';
    $homeRoute = match ($role) {
        'mitra' => route('lembar.partner.dashboard'),
        'kurir' => route('lembar.courier.dashboard'),
        'admin' => route('dashboard'),
        default => route('lembar.buyer.home'),
    };
    $initials = collect(explode(' ', $user?->name ?? 'User'))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
    $activeBuyerOrdersCount = $role === 'pelanggan' && $user
        ? \App\Models\Order::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhere('buyer_name', $user->name);
        })->whereNotIn('status', ['selesai', 'dibatalkan', 'dibatalakan'])->count()
        : 0;
@endphp
<aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ $homeRoute }}" aria-label="Lembar beranda">
      <span class="brand-mark">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-4a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v4a2 2 0 0 1-2 2h-2"/>
          <path d="M7 14h10v7H7zM17 11h.01"/>
        </svg>
      </span>
      <span>
        <span class="brand-name">lembar<span>.</span></span>
        <span class="brand-sub">layanan cetak kampus</span>
      </span>
    </a>
    <div class="sidebar-label" id="nav-caption">{{ $role === 'pelanggan' ? 'Menu pembeli' : 'Menu' }}</div>
    @if($role === 'pelanggan')
      <nav class="nav-list" aria-label="Navigasi utama">
        <a href="{{ route('lembar.buyer.home') }}" class="nav-item {{ request()->routeIs('lembar.buyer.home') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
          <span>Beranda</span>
        </a>
        <a href="{{ route('lembar.buyer.marketplace') }}" class="nav-item {{ request()->routeIs('lembar.buyer.marketplace') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24"><path d="M3 9l1-4h16l1 4M4 9v11h16V9M9 20v-6h6v6"/></svg>
          <span>Cari mitra</span>
        </a>
        <a href="{{ route('lembar.buyer.orders') }}" class="nav-item {{ request()->routeIs('lembar.buyer.orders') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24"><path d="M6 2h8l5 5v15H6zM14 2v6h5M9 13h6M9 17h6"/></svg>
          <span>Pesanan saya</span>
          @if($activeBuyerOrdersCount > 0)
            <span class="nav-badge">{{ $activeBuyerOrdersCount }}</span>
          @endif
        </a>
        <a href="{{ route('lembar.buyer.addresses') }}" class="nav-item {{ request()->routeIs('lembar.buyer.addresses') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24"><path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
          <span>Alamat saya</span>
        </a>
        <a href="{{ route('lembar.buyer.profile') }}" class="nav-item {{ request()->routeIs('lembar.buyer.profile') ? 'active' : '' }}">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
          <span>Profil akun</span>
        </a>
      </nav>
    @else
      <nav class="nav-list" id="navigation" aria-label="Navigasi utama"></nav>
    @endif
    <div class="sidebar-spacer"></div>
    <div class="help-card">
      <strong>Butuh bantuan?</strong>
      <p>Lihat panduan singkat atau hubungi tim bantuan Lembar.</p>
      <button data-action="help">Pusat bantuan ↗</button>
    </div>
    <div class="user-mini">
      <div class="avatar" id="sidebar-avatar">{{ $initials ?: 'PB' }}</div>
      <div>
        <strong id="sidebar-name">{{ $user?->name ?? 'Pembeli' }}</strong>
        <small id="sidebar-role">{{ $role === 'pelanggan' ? 'Pembeli' : ucfirst($role) }}</small>
      </div>
    </div>
</aside>
