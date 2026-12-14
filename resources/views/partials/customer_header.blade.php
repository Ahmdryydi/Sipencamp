<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top py-2 shadow-sm" style="background-color: #16302B;">
    <div class="container-fluid px-3 px-md-4 px-xl-5 position-relative">
        <!-- 1. Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none me-auto me-lg-4"
            href="{{ route('katalog.index') }}">
            <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp"
                class="sipen-brand-logo" style="height: 44px; width: auto; object-fit: contain;">
            <span class="fw-bold text-white sipen-brand-text fs-4">Sipen<span style="color: #4ade80;">Camp</span></span>
        </a>

        @auth
            @php
                $jumlahAktif = \App\Models\Mpenyewaan::where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'diproses', 'siap_diambil', 'disewa'])
                    ->count();
                $namaUser = Auth::user()->nama ?? Auth::user()->name ?? Auth::user()->username;
                $inisial = strtoupper(substr($namaUser, 0, 1));
            @endphp
        @endauth

        <!-- 2. Bagian Kanan: Keranjang & Profil + Tombol Hamburger -->
        <div class="d-flex align-items-center gap-2 gap-md-3 order-lg-3">
            <!-- Ikon Keranjang -->
            <a href="{{ route('cart.index') }}"
                class="btn btn-light position-relative rounded-3 p-0 d-flex align-items-center justify-content-center sipen-nav-icon-btn">
                <i class="bi bi-cart text-dark"></i>
                <span id="cart-badge-count"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="font-size: 0.65rem;">
                    {{ collect(session('cart', []))->sum('quantity') }}
                </span>
            </a>

            <!-- Avatar Profil / Login -->
            @auth
                <div class="dropdown">
                    <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                        class="rounded-circle d-flex align-items-center justify-content-center text-decoration-none fw-bold shadow-sm sipen-nav-avatar"
                        style="background-color: #10b981; color: #ffffff; border: 2px solid rgba(255,255,255,0.45);"
                        title="{{ $namaUser }}">
                        {{ $inisial }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2"
                        style="min-width: 210px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark small text-truncate">{{ $namaUser }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.75rem;">
                                {{ Auth::user()->email ?? Auth::user()->username }}</div>
                        </li>
                        @if((Auth::user()->role ?? Auth::user()->level) === 'admin')
                            <li>
                                <a class="dropdown-item small py-2" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2 text-success"></i>Dashboard Admin
                                </a>
                            </li>
                        @endif
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item small py-2 text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}"
                    class="rounded-circle d-flex align-items-center justify-content-center text-decoration-none sipen-nav-avatar"
                    style="background-color: rgba(255,255,255,0.15); color: #ffffff; border: 1.5px solid rgba(255,255,255,0.35);"
                    title="Masuk / Daftar">
                    <i class="bi bi-person"></i>
                </a>
            @endauth

            <!-- Mobile Toggle Hamburger -->
            <button class="navbar-toggler border-0 p-1 ms-1 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSipencamp" aria-controls="navbarSipencamp" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="width: 1.35em; height: 1.35em;"></span>
            </button>
        </div>

        <!-- 3. Menu Navigasi: Horizontal di Desktop, Kotak Kecil Melayang di Pojok Kanan HP -->
        <div class="collapse navbar-collapse order-lg-2 sipen-mobile-dropdown" id="navbarSipencamp">
            <ul class="navbar-nav me-auto gap-1 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link px-3 px-lg-2 py-2 rounded-3 {{ request()->routeIs('katalog.products') ? 'active' : '' }}"
                        href="{{ route('katalog.products') }}">
                        <i class="bi bi-grid me-2 d-lg-none text-success"></i>Katalog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link px-3 px-lg-2 py-2 rounded-3 {{ request()->routeIs('panduan.*') ? 'active' : '' }}"
                        href="{{ route('panduan.show', 'cara-sewa') }}">
                        <i class="bi bi-journal-check me-2 d-lg-none text-success"></i>Cara Sewa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link px-3 px-lg-2 py-2 rounded-3 sipen-menu-close"
                        href="#footer-kontak">
                        <i class="bi bi-telephone me-2 d-lg-none text-success"></i>Kontak
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link sipen-nav-link px-3 px-lg-2 py-2 rounded-3 d-flex align-items-center justify-content-between justify-content-lg-start gap-1 {{ request()->routeIs('pesanan.*') ? 'active' : '' }}"
                            href="{{ route('pesanan.index') }}">
                            <span><i class="bi bi-bag-check me-2 d-lg-none text-success"></i>Pesanan Saya</span>
                            @if($jumlahAktif > 0)
                                <span class="badge rounded-pill bg-warning text-dark"
                                    style="font-size: 0.65rem;">{{ $jumlahAktif }}</span>
                            @endif
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<script>
    // Tutup kotak menu otomatis jika klik di luar kotak atau klik link Kontak
    document.addEventListener('DOMContentLoaded', function () {
        const navCollapse = document.getElementById('navbarSipencamp');
        const toggler = document.querySelector('[data-bs-target="#navbarSipencamp"]');

        document.querySelectorAll('.sipen-menu-close').forEach(link => {
            link.addEventListener('click', () => {
                const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                if (bsCollapse) bsCollapse.hide();
            });
        });

        document.addEventListener('click', function (e) {
            if (navCollapse.classList.contains('show') &&
                !navCollapse.contains(e.target) &&
                !toggler.contains(e.target)) {
                const bsCollapse = bootstrap.Collapse.getInstance(navCollapse);
                if (bsCollapse) bsCollapse.hide();
            }
        });
    });
</script>

<style>
    html {
        scroll-behavior: smooth;
    }

    .sipen-nav-link {
        color: #ffffff !important;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .sipen-nav-link:hover,
    .sipen-nav-link.active {
        color: #4ade80 !important;
    }

    .sipen-nav-icon-btn,
    .sipen-nav-avatar {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }

    /* Kotak Kecil Melayang di Pojok Kanan Bawah Tombol Garis 3 (Khusus Mobile/Tablet) */
    @media (max-width: 991.98px) {
        .sipen-mobile-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 12px;
            width: 215px;
            background-color: #16302B;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            padding: 8px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
            z-index: 1050;
        }
        .sipen-nav-link:hover,
        .sipen-nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
        }
    }

    @media (max-width: 767.98px) {
        .sipen-brand-logo {
            height: 34px !important;
        }
        .sipen-brand-text {
            font-size: 1.15rem !important;
        }
        .sipen-nav-icon-btn,
        .sipen-nav-avatar {
            width: 34px;
            height: 34px;
            font-size: 0.88rem;
        }
        .sipen-nav-link {
            font-size: 0.85rem;
        }
    }
</style>