<!-- ====== FOOTER POLITANI STYLE ====== -->
<footer style="background-color: #1a2b4c; color: #c5d3e8;" class="mt-5 pt-5">
  <div class="container py-5">
    <div class="row g-5">

      <!-- Kolom 1: Info Program Studi -->
      <div class="col-lg-4 col-md-6">
        <div class="d-flex align-items-center gap-3 mb-4">
          <img src="{{ asset('new/assets/img/logo-politani.png') }}" alt="Logo PHH" style="height: 55px;">
          <div>
            <div style="color: #fff; font-size: 0.65rem; font-weight: 600; letter-spacing: 1px;">POLITEKNIK PERTANIAN NEGERI SAMARINDA</div>
            <div style="color: #2D86FF; font-size: 1rem; font-weight: 700;">Pengolahan Hasil Hutan</div>
          </div>
        </div>
        <p class="mb-4" style="line-height: 1.8; color: #9ab0cc;">
          Program Studi Pengelolaan Hasil Hutan didirikan untuk mencetak tenaga profesional yang kompeten di bidang teknologi, rekayasa kayu, dan manajemen industri kehutanan berkelanjutan.
        </p>
        <div class="d-flex gap-2">
          <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(45,134,255,0.15);color:#2D86FF;"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(45,134,255,0.15);color:#2D86FF;"><i class="fab fa-instagram"></i></a>
          <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(45,134,255,0.15);color:#2D86FF;"><i class="fab fa-youtube"></i></a>
          <a href="#" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(45,134,255,0.15);color:#2D86FF;"><i class="fab fa-twitter"></i></a>
        </div>
      </div>

      <!-- Kolom 2: Tautan Cepat -->
      <div class="col-lg-2 col-md-6">
        <h5 class="fw-bold mb-4 text-white">Tautan Cepat</h5>
        <ul class="list-unstyled" style="line-height: 2.2;">
          <li><a href="{{ route('site.beranda') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Beranda</a></li>
          <li><a href="{{ route('site.vision') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Visi & Misi</a></li>
          <li><a href="{{ route('site.teams.lecturer') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Dosen</a></li>
          <li><a href="{{ route('site.blogs') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Berita</a></li>
          <li><a href="{{ route('site.announcement') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Pengumuman</a></li>
          <li><a href="{{ route('site.contact') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Kontak</a></li>
        </ul>
      </div>

      <!-- Kolom 3: Akademik -->
      <div class="col-lg-2 col-md-6">
        <h5 class="fw-bold mb-4 text-white">Akademik</h5>
        <ul class="list-unstyled" style="line-height: 2.2;">
          <li><a href="{{ route('site.documents') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Direktori</a></li>
          <li><a href="{{ route('site.job') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Profil Lulusan</a></li>
          <li><a href="{{ route('site.tuition') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Biaya Kuliah</a></li>
          <li><a href="{{ route('site.service') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Layanan</a></li>
          <li><a href="{{ route('site.leave') }}" class="text-decoration-none footer-link"><i class="bi bi-chevron-right me-1 small" style="color:#2D86FF;"></i> Cuti Akademik</a></li>
        </ul>
      </div>

      <!-- Kolom 4: Alamat -->
      <div class="col-lg-4 col-md-6">
        <h5 class="fw-bold mb-4 text-white">Hubungi Kami</h5>
        <ul class="list-unstyled" style="line-height: 2.2; color: #9ab0cc;">
          <li class="d-flex align-items-start gap-3 mb-3">
            <i class="bi bi-geo-alt-fill mt-1" style="color:#2D86FF; font-size:1.2rem; flex-shrink:0;"></i>
            <span>Jl. Samratulangi, Sungai Keledang, Kec. Samarinda Seberang, Kota Samarinda, Kalimantan Timur 75131</span>
          </li>
          <li class="d-flex align-items-center gap-3 mb-2">
            <i class="bi bi-telephone-fill" style="color:#2D86FF; font-size:1.1rem; flex-shrink:0;"></i>
            <span>+62 541 260 421</span>
          </li>
          <li class="d-flex align-items-center gap-3 mb-2">
            <i class="bi bi-envelope-fill" style="color:#2D86FF; font-size:1.1rem; flex-shrink:0;"></i>
            <span>phh@politanisamarinda.ac.id</span>
          </li>
          <li class="d-flex align-items-center gap-3">
            <i class="bi bi-globe" style="color:#2D86FF; font-size:1.1rem; flex-shrink:0;"></i>
            <a href="https://politanisamarinda.ac.id" target="_blank" class="text-decoration-none" style="color:#9ab0cc;">politanisamarinda.ac.id</a>
          </li>
        </ul>
      </div>

    </div>
  </div>

  <!-- Bottom Bar -->
  <div style="background-color: #111e34; border-top: 1px solid rgba(45,134,255,0.2);">
    <div class="container py-3">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start mb-2 mb-md-0" style="color: #9ab0cc; font-size: 0.88rem;">
          &copy; {{ date('Y') }} Program Studi Pengolahan Hasil Hutan &mdash; Politeknik Pertanian Negeri Samarinda. All Rights Reserved.
        </div>
        <div class="col-md-6 text-center text-md-end" style="color: #9ab0cc; font-size: 0.88rem;">
          Dikembangkan oleh <a href="#" style="color: #2D86FF; text-decoration: none;">Tim PHH Politani</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<style>
  .footer-link {
    color: #9ab0cc;
    transition: all 0.2s;
    font-size: 0.92rem;
  }
  .footer-link:hover {
    color: #2D86FF !important;
    padding-left: 5px;
  }
</style>