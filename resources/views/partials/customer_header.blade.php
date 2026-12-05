<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top py-2 shadow-sm" style="background-color: #16302B;">
    <div class="container-fluid px-4 px-xl-5">
        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none"
            href="{{ route('katalog.index') }}">
            <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp"
                style="height: 46px; width: auto; object-fit: contain;">
            <span class="fw-bold text-white fs-4">Sipen<span style="color: #4ade80;">Camp</span></span>
        </a>
        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSipencamp">
            <span class="navbar-toggler-icon"></span>
        </button>

        @auth
            @php
                $jumlahAktif = \App\Models\Mpenyewaan::where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'diproses', 'siap_diambil', 'disewa'])
                    ->count();
                $namaUser = Auth::user()->nama ?? Auth::user()->name ?? Auth::user()->username;
                $inisial = strtoupper(substr($namaUser, 0, 1));
            @endphp
        @endauth

        <!-- Menu Links & Right Action -->
        <div class="collapse navbar-collapse" id="navbarSipencamp">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link {{ request()->routeIs('katalog.products') ? 'active' : '' }}"
                        href="{{ route('katalog.products') }}">
                        Katalog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link {{ request()->routeIs('panduan.*') ? 'active' : '' }}"
                        href="{{ route('panduan.show', 'cara-sewa') }}">
                        Cara Sewa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link sipen-nav-link" href="#footer-kontak">
                        Kontak
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link sipen-nav-link d-inline-flex align-items-center gap-1 {{ request()->routeIs('pesanan.*') ? 'active' : '' }}"
                            href="{{ route('pesanan.index') }}">
                            <span>Pesanan Saya</span>
                            @if($jumlahAktif > 0)
                                <span class="badge rounded-pill bg-warning text-dark"
                                    style="font-size: 0.65rem;">{{ $jumlahAktif }}</span>
                            @endif
                        </a>
                    </li>
                @endauth
            </ul>

            <!-- Bagian Kanan Navbar (Keranjang -> Avatar PP Bulat) -->
            <div class="d-flex align-items-center gap-3">
                <!-- 1. Ikon Keranjang -->
                <a href="{{ route('cart.index') }}"
                    class="btn btn-light position-relative rounded-3 p-2 d-flex align-items-center justify-content-center"
                    style="width: 40px; height: 40px;">
                    <i class="bi bi-cart text-dark fs-5"></i>
                    <span id="cart-badge-count"
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                        style="font-size: 0.68rem;">
                        {{ collect(session('cart', []))->sum('quantity') }}
                    </span>
                </a>

                <!-- 2. PP Bulat di Sebelah Kanan Keranjang -->
                @auth
                    <div class="dropdown">
                        <a href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                            class="rounded-circle d-flex align-items-center justify-content-center text-decoration-none fw-bold shadow-sm"
                            style="width: 40px; height: 40px; background-color: #10b981; color: #ffffff; border: 2px solid rgba(255,255,255,0.45); font-size: 0.95rem;"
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
                        class="rounded-circle d-flex align-items-center justify-content-center text-decoration-none"
                        style="width: 40px; height: 40px; background-color: rgba(255,255,255,0.15); color: #ffffff; border: 1.5px solid rgba(255,255,255,0.35);"
                        title="Masuk / Daftar">
                        <i class="bi bi-person fs-5"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
    html {
        scroll-behavior: smooth;
    }

    .sipen-nav-link {
        color: #ffffff !important;
        font-size: 0.9rem;
        font-weight: 500;
        transition: color 0.25s ease;
    }

    .sipen-nav-link:hover,
    .sipen-nav-link.active {
        color: #4ade80 !important;
    }
</style>