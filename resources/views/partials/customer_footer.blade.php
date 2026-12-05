<!-- ============================================
     FOOTER SIPENCAMP (DARK BLACK STYLE)
============================================ -->
<footer id="footer-kontak" class="text-white pt-5 pb-4" style="background-color: #050505;">
    <div class="container" style="max-width: 1140px;">
        <div class="row g-4 pb-5 border-bottom border-secondary border-opacity-25">

            <!-- Kolom 1: Logo Besar + Alamat + Jam + Email -->
            <div class="col-lg-5 col-md-6 pe-lg-5">
                <a href="{{ route('katalog.index') }}"
                    class="d-inline-flex align-items-center text-decoration-none mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp"
                            style="height: 62px; width: auto; object-fit: contain;">
                        <div>
                            <span class="fw-bolder text-white d-block"
                                style="font-size: 1.75rem; letter-spacing: 0.5px;">SIPENCAMP</span>
                            <span class="fw-semibold text-white-50"
                                style="font-size: 0.85rem; letter-spacing: 2px;">OUTDOOR GEAR</span>
                        </div>
                    </div>
                </a>

                <ul class="list-unstyled d-flex flex-column gap-3 mb-0 text-white-50" style="font-size: 0.85rem;">
                    <li class="d-flex align-items-start gap-3">
                        <i class="bi bi-geo-alt mt-1 text-secondary"></i>
                        <span style="line-height: 1.6;">Banjarbaru, Kalimantan Selatan<br>(Area Kampus STMIK Banjarbaru
                            & Sekitarnya)</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-clock text-secondary"></i>
                        <span>Setiap hari, 08:00 - 22:00 WITA</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-envelope text-secondary"></i>
                        <span>sipencamp.bjb@gmail.com</span>
                    </li>
                </ul>
            </div>

            <!-- Kolom 2: Informasi -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-white mb-4" style="font-size: 0.95rem;">Informasi</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0" style="font-size: 0.85rem;">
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
                <h6 class="fw-bold text-white mb-4" style="font-size: 0.95rem;">Tentang SipenCamp</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0" style="font-size: 0.85rem;">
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

            <!-- Kolom 4: Layanan Bantuan -->
            <div class="col-lg-3 col-md-6">
                <h6 class="fw-bold text-white mb-4" style="font-size: 0.95rem;">Layanan Bantuan</h6>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0" style="font-size: 0.85rem;">
                    <li><a href="https://wa.me/6281234567890" target="_blank"
                            class="text-white-50 text-decoration-none footer-dark-link">Kontak Kami</a></li>
                    <li class="pt-1">
                        <div class="d-flex align-items-center gap-2 text-white mb-1" style="font-size: 0.85rem;">
                            <i class="bi bi-telephone text-secondary"></i>
                            <span>WhatsApp Kami</span>
                        </div>
                        <a href="https://wa.me/6281234567890" target="_blank"
                            class="fw-bold text-decoration-none d-block"
                            style="color: #ffffff; font-size: 1.25rem; letter-spacing: 0.5px;">
                            0812 3456 7890
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Baris Bawah: Copyright & Follow Us -->
        <div class="d-flex flex-wrap justify-content-between align-items-center pt-4 gap-3" style="font-size: 0.82rem;">
            <span class="text-white-50">&copy; {{ date('Y') }} SipenCamp. All rights reserved</span>

            <div class="d-flex align-items-center gap-3">
                <span class="fw-bold text-white">Follow us</span>
                <a href="#" class="text-white text-decoration-none fs-5" title="Instagram"><i
                        class="bi bi-instagram"></i></a>
                <a href="#" class="text-white text-decoration-none fs-5" title="Facebook"><i
                        class="bi bi-facebook"></i></a>
                <a href="#" class="text-white text-decoration-none fs-5" title="X / Twitter"><i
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
</style>