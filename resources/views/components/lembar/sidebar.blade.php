@php
    $homeRoute = match (auth()->user()?->role) {
        'mitra' => route('lembar.partner.dashboard'),
        'kurir' => route('lembar.courier.dashboard'),
        'admin' => route('dashboard'),
        default => route('lembar.buyer.home'),
    };
@endphp
<aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ $homeRoute }}" aria-label="Lembar beranda" data-page-link="home">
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
    <div class="sidebar-label" id="nav-caption">Menu pembeli</div>
    <nav class="nav-list" id="navigation" aria-label="Navigasi utama"></nav>
    <div class="sidebar-spacer"></div>
    <div class="help-card">
      <strong>Butuh bantuan?</strong>
      <p>Lihat panduan singkat atau hubungi tim bantuan Lembar.</p>
      <button data-action="help">Pusat bantuan ↗</button>
    </div>
    <div class="user-mini">
      <div class="avatar" id="sidebar-avatar">HR</div>
      <div>
        <strong id="sidebar-name">Harun Al Rasyid</strong>
        <small id="sidebar-role">Pembeli</small>
      </div>
    </div>
</aside>
