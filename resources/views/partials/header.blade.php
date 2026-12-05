<header class="navbar-custom" style="display: flex !important; justify-content: space-between !important; align-items: center !important; height: 74px !important; background-color: #041e15 !important; border-bottom: 1px solid rgba(16, 185, 129, 0.2) !important; padding: 0 1.75rem !important;">
  
  <!-- Bagian Paling Kiri: Tombol Sidebar & Fullscreen (Polos tanpa kotak) -->
  <div class="navbar-left" style="display: flex; align-items: center; gap: 14px;">
    <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center" id="desktop-sidebar-toggle" aria-label="Minimize Sidebar"
      style="background: transparent !important; border: none !important; box-shadow: none !important; color: #d1fae5; font-size: 1.25rem; width: 38px; height: 38px; cursor: pointer;">
      <i class="bi bi-chevron-bar-left"></i>
    </button>
    <button class="sidebar-toggle-btn" id="sidebar-toggle" aria-label="Toggle Navigation"
      style="background: transparent !important; border: none !important; box-shadow: none !important; color: #d1fae5; font-size: 1.35rem; width: 38px; height: 38px; cursor: pointer;">
      <i class="bi bi-list"></i>
    </button>
    <button class="navbar-action-btn" aria-label="Toggle Fullscreen" id="btn-fullscreen" title="Layar Penuh"
      style="background: transparent !important; border: none !important; box-shadow: none !important; color: #d1fae5; font-size: 1.15rem; width: 38px; height: 38px; cursor: pointer;">
      <i class="bi bi-arrows-fullscreen"></i>
    </button>
  </div>

  <!-- Bagian Paling Kanan: Profil Admin -->
  <div class="navbar-actions" style="display: flex; align-items: center; margin-left: auto;">
    <div class="dropdown">
      <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown"
        style="background: transparent !important; border: none !important; box-shadow: none !important; padding: 4px 6px; color: #ffffff; display: flex; align-items: center; gap: 10px;">
        <img src="{{ asset('assets/images/avatar.png') }}"
             onerror="this.src='{{ asset('hopewell/assets/images/sipencamp.png') }}'"
             alt="Admin" class="navbar-profile-img" style="width: 38px; height: 38px; object-fit: cover; border-radius: 50%;">
        <span class="navbar-profile-name d-none d-md-inline" style="color: #ffffff; font-weight: 600; font-size: 0.95rem;">{{ Auth::user()->name ?? 'Administrator' }}</span>
        <i class="bi bi-chevron-down navbar-profile-caret" style="color: #6ee7b7; font-size: 0.8rem;"></i>
      </button>

      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
        <li class="dropdown-header">
          <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'Administrator' }}</div>
          <small class="text-muted">Admin Basecamp SipenCamp</small>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <a class="dropdown-item" href="{{ route('user.index') }}">
            <i class="bi bi-people"></i> Kelola Akun Pengguna
          </a>
        </li>
        <li>
          <a class="dropdown-item" href="{{ route('katalog.index') }}" target="_blank">
            <i class="bi bi-globe"></i> Buka Web Pelanggan
          </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <!-- Tombol Logout -->
          <a class="dropdown-item text-danger" href="#"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Keluar
          </a>

          <!-- Form POST Logout Tersembunyi -->
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
          </form>
        </li>
      </ul>
    </div>
  </div>
</header>