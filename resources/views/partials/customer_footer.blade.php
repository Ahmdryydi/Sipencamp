<!-- ============================================
     FOOTER SIPENCAMP (DARK BLACK STYLE)
============================================ -->
<footer id="footer-kontak" class="text-white pt-4 pt-md-5 pb-3 pb-md-4 mb-0 sipen-footer"
    style="background-color: #050505; margin-bottom: 0 !important;">
    <div class="container px-3 px-md-4" style="max-width: 1140px;">
        <div class="row g-3 g-md-4 pb-3 pb-md-5 border-bottom border-secondary border-opacity-25">

            <!-- Kolom 1: Logo + Alamat + Jam + Email -->
            <div class="col-lg-5 col-md-6 pe-lg-5">
                <a href="{{ route('katalog.index') }}"
                    class="d-inline-flex align-items-center text-decoration-none mb-2 mb-md-4">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp"
                            class="sipen-footer-logo" style="object-fit: contain;">
                        <div>
                            <span class="fw-bolder text-white d-block sipen-footer-brand">SIPENCAMP</span>
                            <span class="fw-semibold text-white-50 d-block sipen-footer-sub">OUTDOOR GEAR</span>
                        </div>
                    </div>
                </a>

                <ul class="list-unstyled d-flex flex-column gap-2 gap-md-3 mb-0 text-white-50 sipen-footer-info">
                    <li class="d-flex align-items-start gap-2 gap-md-3">
                        <i class="bi bi-geo-alt mt-1 text-secondary"></i>
                        <span style="line-height: 1.45;">Banjarbaru, Kalimantan Selatan (Area STMIK Banjarbaru)</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 gap-md-3">
                        <i class="bi bi-clock text-secondary"></i>
                        <span>Setiap hari, 08:00 - 22:00 WITA</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 gap-md-3">
                        <i class="bi bi-envelope text-secondary"></i>
                        <span>sipencamp.bjb@gmail.com</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 2: Informasi -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-white mb-2 mb-md-4 sipen-footer-heading">Informasi</h6>
                <ul class="list-unstyled d-flex flex-column gap-1 gap-md-3 mb-0 sipen-footer-links">
                    <li><a href="{{ route('panduan.show', 'cara-sewa') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Cara sewa</a></li>
                    <li><a href="{{ route('panduan.show', 'cara-booking-online') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Cara booking online</a></li>
                    <li><a href="{{ route('panduan.show', 'cara-pengembalian') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Cara pengembalian</a></li>
                    <li><a href="{{ route('panduan.show', 'syarat-ketentuan') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Syarat dan Ketentuan</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Tentang SipenCamp -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-white mb-2 mb-md-4 sipen-footer-heading">Tentang SipenCamp</h6>
                <ul class="list-unstyled d-flex flex-column gap-1 gap-md-3 mb-0 sipen-footer-links">
                    <li><a href="{{ route('panduan.show', 'tentang-kami') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Tentang Kami</a></li>
                    <li><a href="{{ route('panduan.show', 'kebijakan-privasi') }}"
                            class="text-white-50 text-decoration-none footer-dark-link">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('katalog.index') }}#testimoni"
                            class="text-white-50 text-decoration-none footer-dark-link">Ulasan Pelanggan</a></li>
                    <li><a href="{{ route('login') }}" class="text-white-50 text-decoration-none footer-dark-link">Login
                            Admin</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Layanan Bantuan (Kompak sejajar di HP, vertikal di Desktop) -->
            <div class="col-lg-3 col-md-6 pt-1 pt-md-0">
                <h6 class="fw-bold text-white mb-2 mb-md-4 sipen-footer-heading d-none d-md-block">Layanan Bantuan</h6>
                <div class="d-flex flex-row flex-md-column justify-content-between align-items-center align-items-md-start gap-2 gap-md-3 p-2 p-md-0 rounded-3 sipen-footer-wa-box">
                    <div>
                        <div class="d-flex align-items-center gap-2 text-white-50 mb-0 mb-md-1" style="font-size: 0.78rem;">
                            <i class="bi bi-whatsapp text-success"></i>
                            <span>WhatsApp Bantuan</span>
                        </div>
                        <a href="https://wa.me/6281234567890" target="_blank"
                            class="fw-bold text-decoration-none d-block sipen-footer-wa-num"
                            style="color: #ffffff; letter-spacing: 0.4px;">
                            0812 3456 7890
                        </a>
                    </div>
                    <a href="https://wa.me/6281234567890" target="_blank"
                        class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 d-md-none text-white"
                        style="font-size: 0.74rem;">
                        Chat Admin
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank"
                        class="text-white-50 text-decoration-none footer-dark-link d-none d-md-inline"
                        style="font-size: 0.85rem;">Kontak Kami</a>
                </div>
            </div>

        </div>

        <!-- Baris Bawah: Copyright & Follow Us -->
        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 pt-md-4 gap-2 pe-5 pe-md-0"
            style="font-size: 0.78rem;">
            <span class="text-white-50">&copy; {{ date('Y') }} SipenCamp. All rights reserved</span>

            <div class="d-flex align-items-center gap-3">
                <span class="fw-bold text-white d-none d-sm-inline">Follow us</span>
                <a href="#" class="text-white text-decoration-none fs-6" title="Instagram"><i
                        class="bi bi-instagram"></i></a>
                <a href="#" class="text-white text-decoration-none fs-6" title="Facebook"><i
                        class="bi bi-facebook"></i></a>
                <a href="#" class="text-white text-decoration-none fs-6" title="X / Twitter"><i
                        class="bi bi-twitter-x"></i></a>
            </div>
        </div>
    </div>
</footer>

<style>
    .footer-dark-link {
        transition: color 0.2s ease;
    }

    .footer-dark-link:hover {
        color: #ffffff !important;
    }

    /* Default Desktop */
    .sipen-footer-logo {
        height: 62px;
        width: auto;
    }
    .sipen-footer-brand {
        font-size: 1.75rem;
        letter-spacing: 0.5px;
    }
    .sipen-footer-sub {
        font-size: 0.85rem;
        letter-spacing: 2px;
    }
    .sipen-footer-info,
    .sipen-footer-links {
        font-size: 0.85rem;
    }
    .sipen-footer-heading {
        font-size: 0.95rem;
    }
    .sipen-footer-wa-num {
        font-size: 1.25rem;
    }

    /* Kompak Khusus Layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .sipen-footer-logo {
            height: 40px;
        }
        .sipen-footer-brand {
            font-size: 1.2rem;
        }
        .sipen-footer-sub {
            font-size: 0.68rem;
            letter-spacing: 1.5px;
        }
        .sipen-footer-info,
        .sipen-footer-links {
            font-size: 0.76rem;
        }
        .sipen-footer-heading {
            font-size: 0.84rem;
        }
        .sipen-footer-wa-box {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sipen-footer-wa-num {
            font-size: 0.98rem;
        }
    }
</style>