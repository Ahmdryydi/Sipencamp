<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipencamp - Sewa Alat Outdoor</title>
    <link rel="icon" type="image/png" href="{{ asset('hopewell/assets/images/sipencamp.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('hopewell/assets/images/sipencamp.png') }}">

    <!-- 1. Google Fonts Asli Hopewell (Poppins & Nunito Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- 2. CSS Bootstrap & Template Hopewell -->
    <link rel="stylesheet" href="{{ asset('hopewell/bootstrap.min.css') }}">

    <!-- 3. Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- 4. Style Utama Hopewell -->
    <link rel="stylesheet" href="{{ asset('hopewell/style.css') }}">

    <!-- 5. SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="d-flex flex-column min-vh-100 m-0" style="background-color: #050505;">

    <!-- SPINNER LOADING GLOBAL SUPER CEPAT -->
    <div id="sipenPageLoader"
        style="position: fixed; inset: 0; background-color: #ffffff; z-index: 10099; display: flex; align-items: center; justify-content: center; transition: opacity 0.1s ease;">
        <div class="spinner-border" style="width: 2.4rem; height: 2.4rem; color: #16302B; border-width: 0.25rem;"
            role="status">
            <span class="visually-hidden">Memuat...</span>
        </div>
    </div>

    <script>
        function tampilkanLoader() {
            const loader = document.getElementById('sipenPageLoader');
            if (loader) {
                loader.style.display = 'flex';
                loader.style.pointerEvents = 'auto';
                loader.style.opacity = '1';
            }
        }

        function sembunyikanLoader() {
            const loader = document.getElementById('sipenPageLoader');
            if (loader) {
                loader.style.opacity = '0';
                loader.style.pointerEvents = 'none';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 100);
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(sembunyikanLoader, 80);

            document.querySelectorAll('a[href]').forEach(link => {
                link.addEventListener('click', function (e) {
                    const href = this.getAttribute('href');
                    const target = this.getAttribute('target');

                    if (
                        !href ||
                        href.startsWith('#') ||
                        href.startsWith('javascript:') ||
                        target === '_blank' ||
                        this.hasAttribute('data-bs-toggle') ||
                        e.ctrlKey || e.metaKey || e.shiftKey
                    ) {
                        return;
                    }

                    tampilkanLoader();
                });
            });
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                sembunyikanLoader();
            }
        });
    </script>

    <!-- Header Pelanggan -->
    @include('partials.customer_header')

    <!-- Konten Utama (flex-grow-1 dorong footer ke paling bawah) -->
    <main class="bg-white flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer Pelanggan -->
    @include('partials.customer_footer')

    <!-- JS Bootstrap & Template Hopewell -->
    <script src="{{ asset('hopewell/bootstrap.bundle.min.js') }}"></script>

    <!-- ============================================
         DRAWER GESER KANAN & TAB AI PLANNER
    ============================================ -->
    <style>
        /* Tab Pemicu Menempel Rapi di Tepi Kanan */
        .ai-edge-tab {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, #064e3b 0%, #059669 100%);
            color: #ffffff;
            border: none;
            border-radius: 16px 0 0 16px;
            padding: 14px 12px;
            box-shadow: -4px 6px 20px rgba(5, 150, 105, 0.35);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            z-index: 9990;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .ai-edge-tab:hover {
            padding-right: 18px;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            color: #ffffff;
        }

        .ai-edge-tab-text {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .ai-icon-pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.12);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Offcanvas Drawer Kanan: 420px di Laptop/PC, Full-Screen 100% di HP */
        #aiDrawer.offcanvas-end {
            width: 420px;
            max-width: 100vw;
            border-left: none;
            box-shadow: -10px 0 35px rgba(0, 0, 0, 0.15);
            z-index: 10050;
        }

        @media (max-width: 767.98px) {
            .ai-edge-tab {
                top: auto;
                bottom: 24px;
                transform: none;
                border-radius: 14px 0 0 14px;
                padding: 12px 11px;
            }

            .ai-edge-tab-text {
                display: none;
            }

            #aiDrawer.offcanvas-end {
                width: 100vw !important;
                height: 100dvh !important;
            }
        }

        /* Perkecil SweetAlert2 Toast agar ramping & tidak menutupi layar HP */
        .sipen-toast-popup {
            padding: 8px 12px !important;
            border-radius: 10px !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12) !important;
        }

        .sipen-toast-title {
            font-size: 0.82rem !important;
            line-height: 1.3 !important;
            margin: 0 0 0 8px !important;
        }

        @media (max-width: 767.98px) {
            .swal2-container.swal2-top-end {
                padding: 8px !important;
                width: auto !important;
                max-width: 270px !important;
            }

            .sipen-toast-popup {
                padding: 6px 10px !important;
                min-height: auto !important;
            }

            .sipen-toast-title {
                font-size: 0.72rem !important;
                font-weight: 600 !important;
            }

            .sipen-toast-icon {
                width: 1.4em !important;
                height: 1.4em !important;
                margin: 0 !important;
                font-size: 0.65rem !important;
            }
        }
    </style>

    <!-- Tab Pemicu AI Planner di Sisi Kanan -->
    <button type="button" class="ai-edge-tab" data-bs-toggle="offcanvas" data-bs-target="#aiDrawer"
        aria-controls="aiDrawer" title="Tanya AI Planner">
        <i class="bi bi-robot fs-5 ai-icon-pulse"></i>
        <span class="ai-edge-tab-text">AI Planner</span>
    </button>

    <!-- Panel Geser Kanan (Slide-Over Drawer) AI Assistant -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="aiDrawer" aria-labelledby="aiDrawerLabel">

        <!-- Header Drawer -->
        <div class="offcanvas-header text-white py-3 px-4"
            style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-white text-success rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                    style="width: 42px; height: 42px; flex-shrink: 0;">
                    <i class="bi bi-robot fs-5"></i>
                </div>
                <div>
                    <h6 class="offcanvas-title fw-bold mb-0" id="aiDrawerLabel">Sipencamp AI Assistant</h6>
                    <small class="opacity-75 d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                        <span class="d-inline-block rounded-circle bg-warning" style="width: 7px; height: 7px;"></span>
                        Online | Siap membantu petualanganmu
                    </small>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>

        <!-- Body Drawer (Area Percakapan Penuh) -->
        <div id="aiChatBox" class="offcanvas-body bg-light p-4 d-flex flex-column" style="overflow-y: auto;">
            <div class="d-flex gap-3 mb-3">
                <div class="bg-white text-success rounded-circle d-flex justify-content-center align-items-center shadow-sm"
                    style="width: 35px; height: 35px; flex-shrink: 0;">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="bg-white p-3 shadow-sm border border-light"
                    style="border-radius: 0 16px 16px 16px; max-width: 85%;">
                    <p class="mb-1 text-dark small fw-bold">Halo! 👋 Mau camping ke mana akhir pekan ini?</p>
                    <p class="mb-0 text-dark small">Biar saya bantu siapkan daftar alatnya agar pas, tidak berat, dan
                        sesuai budget!</p>
                </div>
            </div>
        </div>

        <!-- Footer Drawer (Input Ketik Menempel di Bawah) -->
        <div class="bg-white border-top p-3">
            <div class="input-group">
                <input type="text" id="aiInput" class="form-control rounded-pill border-success bg-light ps-4"
                    placeholder="Ketik pertanyaanmu di sini..." onkeypress="handleEnter(event)">
                <button class="btn btn-success rounded-pill ms-2 px-4 shadow-sm" type="button" onclick="sendMessage()">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>

    </div>

    <!-- SCRIPT LOGIKA CHATBOT -->
    <script>
        function handleEnter(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        }

        function sendMessage() {
            let inputEl = document.getElementById('aiInput');
            let message = inputEl.value.trim();
            let chatBox = document.getElementById('aiChatBox');

            if (message === '') return;

            chatBox.innerHTML += `
            <div class="d-flex gap-3 mb-3 flex-row-reverse">
              <div class="bg-success text-white p-3 shadow-sm" style="border-radius: 16px 16px 0 16px; max-width: 85%;">
                <p class="mb-0 small">${message}</p>
              </div>
            </div>`;

            inputEl.value = '';
            chatBox.scrollTop = chatBox.scrollHeight;

            let typingId = 'typing-' + Date.now();
            chatBox.innerHTML += `
            <div id="${typingId}" class="d-flex gap-3 mb-3">
              <div class="bg-white text-success rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 35px; height: 35px; flex-shrink: 0;">
                <i class="bi bi-robot"></i>
              </div>
              <div class="bg-white p-3 shadow-sm text-muted" style="border-radius: 0 16px 16px 16px; max-width: 85%;">
                <p class="mb-0 small fst-italic">Sedang mengetik...</p>
              </div>
            </div>`;
            chatBox.scrollTop = chatBox.scrollHeight;

            fetch("{{ route('chat.ai') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message: message })
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById(typingId).remove();

                    chatBox.innerHTML += `
                <div class="d-flex gap-3 mb-3">
                  <div class="bg-white text-success rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 35px; height: 35px; flex-shrink: 0;">
                    <i class="bi bi-robot"></i>
                  </div>
                  <div class="bg-white p-3 shadow-sm" style="border-radius: 0 16px 16px 16px; max-width: 85%;">
                    <p class="mb-0 text-dark small">${data.reply}</p>
                  </div>
                </div>`;
                    chatBox.scrollTop = chatBox.scrollHeight;
                })
                .catch(error => {
                    document.getElementById(typingId).innerHTML = '<p class="text-danger small mb-0">Terjadi kesalahan jaringan.</p>';
                });
        }
    </script>


    <!-- SCRIPT TITIK HIJAU KE KERANJANG + SINKRON DURASI & NOTIF SWEETALERT2 -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[action*="keranjang/add"]').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.disabled = true;

                    const cartIcon = document.getElementById('navbarCartIcon');

                    // Titik lingkaran hijau meluncur dari tombol (+) ke ikon keranjang (keranjang tetap diam)
                    if (submitBtn && cartIcon) {
                        const btnRect = submitBtn.getBoundingClientRect();
                        const cartRect = cartIcon.getBoundingClientRect();

                        const dot = document.createElement('div');
                        Object.assign(dot.style, {
                            position: 'fixed',
                            top: (btnRect.top + btnRect.height / 2 - 7) + 'px',
                            left: (btnRect.left + btnRect.width / 2 - 7) + 'px',
                            width: '14px',
                            height: '14px',
                            borderRadius: '50%',
                            backgroundColor: '#10b981',
                            boxShadow: '0 0 10px rgba(16, 185, 129, 0.7)',
                            zIndex: '9999',
                            pointerEvents: 'none',
                            transition: 'all 0.55s cubic-bezier(0.25, 0.8, 0.25, 1)'
                        });
                        document.body.appendChild(dot);

                        requestAnimationFrame(() => {
                            Object.assign(dot.style, {
                                top: (cartRect.top + cartRect.height / 2 - 4) + 'px',
                                left: (cartRect.left + cartRect.width / 2 - 4) + 'px',
                                width: '8px',
                                height: '8px',
                                opacity: '0.2'
                            });
                        });

                        setTimeout(() => dot.remove(), 580);
                    }

                    // Sisipkan nilai Tgl Ambil, Durasi, dan Maks. Pengembalian yang aktif di halaman
                    const formData = new FormData(form);
                    const inputTglAmbil = document.querySelector('[name="tgl_ambil"], #tglAmbil, #tgl_ambil');
                    const inputDurasi = document.querySelector('[name="durasi"], #durasiSewa, #durasi');
                    const inputTglKembali = document.querySelector('[name="tgl_kembali"], #tglKembali, #tgl_kembali');

                    if (inputTglAmbil && inputTglAmbil.value) formData.set('tgl_ambil', inputTglAmbil.value);
                    if (inputDurasi && inputDurasi.value) formData.set('durasi', inputDurasi.value);
                    if (inputTglKembali && inputTglKembali.value) formData.set('tgl_kembali', inputTglKembali.value);

                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            const badge = document.getElementById('navbarCartCount');
                            if (badge && data.total_item !== undefined) {
                                badge.textContent = data.total_item;
                            }

                            if (typeof Swal !== 'undefined' && data.message) {
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'success',
                                    title: data.message,
                                    showConfirmButton: false,
                                    timer: 1800,
                                    timerProgressBar: true,
                                    customClass: {
                                        popup: 'sipen-toast-popup',
                                        title: 'sipen-toast-title',
                                        icon: 'sipen-toast-icon'
                                    }
                                });
                            }
                        })
                        .catch(err => console.error('Gagal menambah ke keranjang:', err))
                        .finally(() => {
                            if (submitBtn) submitBtn.disabled = false;
                        });
                });
            });
        });
    </script>

    <script src="{{ asset('hopewell/script.js') }}"></script>
</body>

</html>