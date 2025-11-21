<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top px-4 px-lg-5">
  <a href="{{ route('site.beranda') }}" class="navbar-brand d-flex align-items-center">
    <img class="img-fluid me-6" src="new/assets/img/logo-politani.png" alt="" />
    <a href="{{ route('site.beranda') }}" class="logo d-flex align-items-center">
    <h4 class="m-0"> LINGKUNGAN DAN KEHUTANAN</h4>
  </a>
  <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarCollapse">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item">
        <a href="{{ route('site.beranda') }}" class="nav-link active">Beranda</a>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Profil</a>
        <div class="dropdown-menu">
          <a href="{{ route('site.teams.lecturer') }}" class="dropdown-item">Dosen</a>
          <a href="{{ route('site.teams.staff') }}" class="dropdown-item">Tenaga Kependidikan</a>
          <a href="{{ route('site.vision') }}" class="dropdown-item">Visi-Misi</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Akademik</a>
        <div class="dropdown-menu">
          <a href="{{ route('site.documents') }}" class="dropdown-item">Direktori Akademik</a>
          <a href="{{ route('site.job') }}" class="dropdown-item">Profil Lulusan</a>
          <a href="{{ route('site.tuition') }}" class="dropdown-item">Biaya Kuliah</a>
          <a href="{{ route('site.leave') }}" class="dropdown-item">Cuti Akademik</a>
          <a href="{{ route('site.service') }}" class="dropdown-item">Layanan Politani</a>
          <a href="{{ route('site.repository') }}" class="dropdown-item">Panduan Upload Repository</a>
        </div>
      </li>
      <li class="nav-item">
        <a href="{{ route('site.announcement') }}" class="nav-link">Pengumuman</a>
      </li>
      <li class="nav-item">
        <a href="{{ route('site.blogs') }}" class="nav-link">Berita</a>
      </li>
      <li class="nav-item">
        <a href="{{ route('site.contact') }}" class="nav-link">contact</a>
      </li>
    </ul>
  </div>
</nav>
