<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('dashboard') }}" class="sidebar-brand d-flex align-items-center gap-2">
        <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp"
            style="height: 32px; width: auto; object-fit: contain;">
        <span class="fw-bold">Sipen<span style="color: #4ade80;">Camp</span></span>
    </a>

    @php
        $pendingSewaCount = \App\Models\Mpenyewaan::whereIn('status', ['pending', 'diproses'])->count();
        $pendingBayarCount = \App\Models\Mpembayaran::whereIn('status', ['pending', 'menunggu_verifikasi'])->count();
      @endphp

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">

        <!-- 1. UTAMA -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Utama</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        id="menu-overview">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- 2. OPERASIONAL & TRANSAKSI -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Operasional &amp; Transaksi</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('penyewaan.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('penyewaan.*') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-cart-check"></i>
                            <span>Penyewaan</span>
                        </span>
                        @if($pendingSewaCount > 0)
                            <span class="badge rounded-pill bg-warning text-dark"
                                style="font-size: 0.68rem;">{{ $pendingSewaCount }}</span>
                        @endif
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('pembayaran.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                        <span class="d-flex align-items-center gap-2">
                            <i class="bi bi-wallet2"></i>
                            <span>Pembayaran</span>
                        </span>
                        @if($pendingBayarCount > 0)
                            <span class="badge rounded-pill bg-info text-dark"
                                style="font-size: 0.68rem;">{{ $pendingBayarCount }}</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>

        <!-- 3. KATALOG & INVENTARIS -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Katalog &amp; Inventaris</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('peralatan.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('peralatan.*') ? 'active' : '' }}">
                        <i class="bi bi-backpack"></i>
                        <span>Peralatan</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('paket.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('paket.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Paket Sewa</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('kategori.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tag"></i>
                        <span>Kategori</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- 4. EVALUASI & LAPORAN -->
        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Evaluasi &amp; Laporan</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('ulasan.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}">
                        <i class="bi bi-star-half"></i>
                        <span>Ulasan &amp; Rating</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('laporan.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan</span>
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>