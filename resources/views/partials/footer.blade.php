<footer class="footer-custom">
  <div class="footer-left">
    <span class="footer-logo" style="display: inline-flex; align-items: center; gap: 8px;">
      <img src="{{ asset('hopewell/assets/images/sipencamp.png') }}" alt="Logo SipenCamp" style="height: 22px; width: auto; object-fit: contain;">
      <span>SipenCamp</span>
    </span>
    <span class="footer-separator">|</span>
    <span class="footer-copy">&copy; {{ date('Y') }} Sistem Informasi Penyewaan Peralatan Camping</span>
  </div>
  <div class="footer-right">
    <ul class="footer-links">
      <li><a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a></li>
      <li><a href="#" class="footer-link">Bantuan</a></li>
    </ul>
  </div>
</footer>