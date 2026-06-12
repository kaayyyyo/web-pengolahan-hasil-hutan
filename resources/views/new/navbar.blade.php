<!-- ====== NAVBAR POLITANI STYLE ====== -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar" style="background-color: #1a2b4c !important; box-shadow: 0 2px 20px rgba(0,0,0,0.3);">
  <div class="container">
    <!-- LOGO -->
    <a href="{{ route('site.beranda') }}" class="navbar-brand d-flex align-items-center gap-3">
      <img src="{{ asset('new/assets/img/logo-politani.png') }}" alt="Logo PHH" style="height: 50px;">
      <div class="d-flex flex-column">
        <span style="color: #fff; font-size: 0.65rem; letter-spacing: 1px; line-height: 1.2; font-weight: 500;">POLITEKNIK PERTANIAN NEGERI SAMARINDA</span>
        <span style="color: #2D86FF; font-size: 0.95rem; font-weight: 700; line-height: 1.3; letter-spacing: 0.5px;">PENGOLAHAN HASIL HUTAN</span>
      </div>
    </a>

    <button type="button" class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" style="color: #fff;">
      <i class="bi bi-list fs-2 text-white"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav ms-auto gap-1 align-items-lg-center">
        <li class="nav-item">
          <a href="{{ route('site.beranda') }}" class="nav-link text-white fw-semibold px-3 nav-hover">
            <i class="bi bi-house-door me-1"></i> Beranda
          </a>
        </li>

        <li class="nav-item dropdown">
          <a href="#" class="nav-link text-white fw-semibold px-3 dropdown-toggle nav-hover" data-bs-toggle="dropdown">
            Profil
          </a>
          <div class="dropdown-menu dropdown-menu-politani border-0 shadow-lg p-3">
            <a href="{{ route('site.vision') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-eye me-2 text-primary"></i> Visi & Misi
            </a>
            <a href="{{ route('site.teams.lecturer') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-person-workspace me-2 text-primary"></i> Dosen
            </a>
            <a href="{{ route('site.teams.staff') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-people me-2 text-primary"></i> Tenaga Kependidikan
            </a>
            <a href="{{ route('site.acreditation') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-patch-check me-2 text-primary"></i> Akreditasi
            </a>
            <a href="{{ route('site.facility') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-building me-2 text-primary"></i> Fasilitas
            </a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a href="#" class="nav-link text-white fw-semibold px-3 dropdown-toggle nav-hover" data-bs-toggle="dropdown">
            Akademik
          </a>
          <div class="dropdown-menu dropdown-menu-politani border-0 shadow-lg p-3">
            <a href="{{ route('site.job') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-briefcase me-2 text-primary"></i> Profil Lulusan
            </a>
            <a href="{{ route('site.tuition') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-cash-coin me-2 text-primary"></i> Biaya Kuliah
            </a>
            <a href="{{ route('site.service') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-headset me-2 text-primary"></i> Layanan Akademik
            </a>
            <a href="{{ route('site.leave') }}" class="dropdown-item py-2 rounded-2">
              <i class="bi bi-calendar3 me-2 text-primary"></i> Jadwal Akademik
            </a>
          </div>
        </li>

        <li class="nav-item">
          <a href="{{ route('site.announcement') }}" class="nav-link text-white fw-semibold px-3 nav-hover">
            Pengumuman
          </a>
        </li>

        <li class="nav-item">
          <a href="{{ route('site.blogs') }}" class="nav-link text-white fw-semibold px-3 nav-hover">
            Berita
          </a>
        </li>

        <li class="nav-item ms-lg-2">
          <a href="{{ route('site.contact') }}" class="btn px-4 py-2 fw-semibold rounded-pill" style="background-color: #2D86FF; color: #fff; border: 2px solid #2D86FF;">
            <i class="bi bi-envelope me-1"></i> Kontak
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  #mainNavbar {
    background-color: #1a2b4c !important;
    border-bottom: 1px solid rgba(45, 134, 255, 0.3);
  }
  .nav-hover:hover, .nav-hover:focus {
    color: #2D86FF !important;
  }
  #mainNavbar .navbar-brand span,
  #mainNavbar .nav-link {
    color: #fff !important;
  }
  .dropdown-menu-politani {
    min-width: 250px;
    border-radius: 12px;
    background: #fff !important;
    border: none !important;
  }
  .dropdown-menu-politani .dropdown-item {
    color: #1a2b4c !important;
    font-weight: 500;
    font-size: 0.92rem;
    transition: all 0.2s;
  }
  .dropdown-menu-politani .dropdown-item:hover {
    background-color: rgba(45, 134, 255, 0.1) !important;
    color: #2D86FF !important;
  }
</style>
