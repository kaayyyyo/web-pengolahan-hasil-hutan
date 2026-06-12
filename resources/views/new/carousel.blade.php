<div class="position-relative" style="margin-bottom: 0;">
  <div id="header-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">

    <!-- Indicators -->
    <div class="carousel-indicators">
      @foreach($sliders as $i => $slider)
        @if($slider->image)
        <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="{{ $i }}"
          class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i+1 }}"></button>
        @endif
      @endforeach
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
      @foreach($sliders as $i => $slider)
        @if($slider->image)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
          <img class="d-block w-100"
               src="{{ asset('storage/' . $slider->image) }}"
               style="height: 100%; object-fit: cover;"
               alt="Slider {{ $i+1 }}">

          <!-- Overlay gelap -->
          <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:linear-gradient(to right,rgba(10,20,45,0.88),rgba(10,20,45,0.45));z-index:1;"></div>

          <!-- Caption -->
          <div class="carousel-caption d-flex align-items-center justify-content-start"
               style="bottom:0;top:0;left:0;right:0;padding-left:8%;z-index:2;text-align:left;">
            <div style="max-width: 700px;">
              <p class="mb-2" style="color: rgba(255,255,255,0.85); font-size: 0.95rem; letter-spacing: 2px; font-weight: 500; text-transform: uppercase;">
                Berakar pada Ilmu, Bertumbuh dengan Inovasi
              </p>
              <h1 class="fw-bold mb-3" style="color:#fff; font-size: clamp(1.8rem, 4.5vw, 3rem); line-height:1.2;">
                Program Studi <br>
                <span style="color: #4da6ff;">Pengolahan Hasil Hutan</span>
              </h1>
              <p class="mb-4" style="color: rgba(255,255,255,0.80); font-size: 1rem; line-height: 1.6; max-width: 550px;">
                Mencetak tenaga profesional, unggul, dan berdaya saing di bidang teknologi dan manajemen kehutanan berkelanjutan.
              </p>
              <a href="#prodi" class="btn btn-lg px-4 py-2.5 fw-semibold me-3"
                 style="background-color: #2D86FF; color:#fff; border-radius: 50px; border: 2px solid #2D86FF;">
                Jelajahi Prodi <i class="bi bi-arrow-right ms-1"></i>
              </a>
              <a href="{{ route('site.vision') }}" class="btn btn-lg px-4 py-2.5 fw-semibold"
                 style="background: transparent; color:#fff; border-radius: 50px; border: 2px solid rgba(255,255,255,0.6);">
                Visi & Misi
              </a>
            </div>
          </div>
        </div>
        @endif
      @endforeach
    </div>

    <!-- Tombol Prev -->
    <button class="carousel-control-prev" type="button"
            data-bs-target="#header-carousel" data-bs-slide="prev"
            style="width: 60px; height: 60px; background: rgba(255,255,255,0.15); border-radius: 50%; top: 50%; transform: translateY(-50%); left: 20px; opacity: 1;">
      <i class="bi bi-chevron-left" style="font-size: 1.5rem; color: #fff;"></i>
    </button>

    <!-- Tombol Next -->
    <button class="carousel-control-next" type="button"
            data-bs-target="#header-carousel" data-bs-slide="next"
            style="width: 60px; height: 60px; background: rgba(255,255,255,0.15); border-radius: 50%; top: 50%; transform: translateY(-50%); right: 20px; opacity: 1;">
      <i class="bi bi-chevron-right" style="font-size: 1.5rem; color: #fff;"></i>
    </button>

  </div>
</div>

<script>
  // Inisialisasi Bootstrap 5 Carousel secara manual (jaga-jaga jika auto-init gagal)
  document.addEventListener('DOMContentLoaded', function () {
    var carouselEl = document.getElementById('header-carousel');
    if (carouselEl && typeof bootstrap !== 'undefined') {
      var carousel = new bootstrap.Carousel(carouselEl, {
        interval: 5000,
        ride: 'carousel',
        wrap: true
      });

      // Prev button
      document.querySelectorAll('[data-bs-slide="prev"]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          carousel.prev();
        });
      });

      // Next button
      document.querySelectorAll('[data-bs-slide="next"]').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          carousel.next();
        });
      });

      // Indicators
      document.querySelectorAll('[data-bs-slide-to]').forEach(function(indicator) {
        indicator.addEventListener('click', function(e) {
          e.preventDefault();
          var idx = parseInt(this.getAttribute('data-bs-slide-to'));
          carousel.to(idx);
        });
      });
    }
  });
</script>

<style>
  /* Carousel Controls */
  .carousel-control-prev,
  .carousel-control-next {
    position: absolute !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    z-index: 5 !important;
    width: 55px !important;
    height: 55px !important;
    border-radius: 50% !important;
    background: rgba(255,255,255,0.2) !important;
    border: 2px solid rgba(255,255,255,0.5) !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.3s !important;
    opacity: 1 !important;
  }
  .carousel-control-prev { left: 20px !important; }
  .carousel-control-next { right: 20px !important; }
  .carousel-control-prev:hover,
  .carousel-control-next:hover {
    background: #2D86FF !important;
    border-color: #2D86FF !important;
  }
  .carousel-control-prev-icon,
  .carousel-control-next-icon { display: none !important; }

  /* Indicators */
  .carousel-indicators {
    z-index: 5 !important;
    bottom: 25px !important;
  }
  .carousel-indicators button {
    width: 10px !important;
    height: 10px !important;
    border-radius: 50% !important;
    background-color: rgba(255,255,255,0.5) !important;
    border: none !important;
    margin: 0 5px !important;
  }
  .carousel-indicators button.active {
    background-color: #2D86FF !important;
    width: 30px !important;
    border-radius: 10px !important;
  }
</style>
