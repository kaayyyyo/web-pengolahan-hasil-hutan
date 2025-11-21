<div class="container-fluid p-0 mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        @foreach($sliders as $i => $slider)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
          @php
            // dukung array gambar space-separated atau field image tunggal
            $imgs = [];
            if(!empty($slider['images'])) {
              $imgs = array_filter(array_map('trim', explode(' ', $slider['images'])));
            } elseif(!empty($slider['image'])) {
              $imgs = [ trim($slider['image']) ];
            }
          @endphp
          @if(count($imgs))
            {{-- tampilkan gambar pertama sebagai hero; ganti index bila mau carousel per slide --}}
            <img class="w-100" src="{{ asset('storage/' . $imgs[0]) }}" alt="Image" />
          @endif

          <div class="carousel-caption">
            <div class="container">
              <div class="row">
                <div class="col-12 col-lg-6">
                  @if(!empty($slider['subtitle']))
                  <h3 class="text-light">{{ $slider['subtitle'] }}</h3>
                  @endif

                  @if(!empty($slider['description']))
                  <p class="fs-5 text-body mb-5">{{ $slider['description'] }}</p>
                  @endif
                  @if(!empty($slider['link']))
                  <a href="{{ $slider['link'] }}" class="btn btn-primary py-3 px-5">More Details</a>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
      <!-- controls unchanged -->
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#header-carousel"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#header-carousel"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>