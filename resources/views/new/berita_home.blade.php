<section class="py-5">
  <div class="container">
    <div class="p-5 rounded-4 shadow-lg" style="background-color: #1a2b4c; position: relative; overflow: hidden;">
      
      <!-- Dekorasi Latar -->
      <div style="position: absolute; top: -10%; right: 0; opacity: 0.05;">
        <i class="bi bi-newspaper" style="font-size: 15rem; color: #fff;"></i>
      </div>

      <div class="row mb-4 position-relative z-1">
        <div class="col-12">
          <h5 class="mb-2" style="color: #2D86FF;">
            <i class="bi bi-layout-text-window-reverse me-2"></i> Berita Program Studi
          </h5>
          <h1 class="display-6 fw-bold text-white mb-0">Kabar <span style="font-weight: 300;">Seputar Kampus</span></h1>
        </div>
      </div>

      <div class="row g-4 position-relative z-1">
        
        <!-- Berita Utama (Kiri) -->
        @if($blogs->count() > 0)
        <div class="col-lg-7">
          @php $mainBlog = $blogs->first(); @endphp
          <div class="card bg-transparent border-0 h-100 overflow-hidden rounded-3 hover-card" style="min-height: 400px; position: relative;">
            @php 
              $mainImage = explode(' ', $mainBlog->images)[0] ?? null;
            @endphp
            @if($mainImage)
              <img src="{{ asset('storage/'.$mainImage) }}" class="w-100 h-100" style="object-fit: cover; position: absolute; top: 0; left: 0;" alt="{{ $mainBlog->name }}">
            @else
              <div class="w-100 h-100 bg-secondary" style="position: absolute; top: 0; left: 0;"></div>
            @endif
            
            <div class="hero-overlay" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);"></div>
            
            <div class="card-body d-flex flex-column justify-content-end position-relative z-2 p-4 text-white">
              <div class="mb-2">
                <span class="badge bg-primary text-uppercase me-2" style="background-color: #2D86FF !important;">Informasi</span>
                <span class="small"><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($mainBlog->created_at)->format('d F Y') }}</span>
              </div>
              <h3 class="card-title fw-bold mb-3">
                <a href="{{ route('site.blogDetail', $mainBlog->slug) }}" class="text-white text-decoration-none stretched-link">{{ $mainBlog->name }}</a>
              </h3>
            </div>
          </div>
        </div>
        @endif

        <!-- List Berita (Kanan) -->
        <div class="col-lg-5">
          <div class="d-flex flex-column gap-3 h-100">
            @foreach($blogs->skip(1)->take(3) as $blog)
            <div class="card bg-transparent border-0 text-white hover-card">
              <div class="row g-0 align-items-center">
                <div class="col-4 overflow-hidden rounded-3" style="height: 100px;">
                  @php 
                    $img = explode(' ', $blog->images)[0] ?? null;
                  @endphp
                  @if($img)
                    <img src="{{ asset('storage/'.$img) }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $blog->name }}">
                  @else
                    <div class="w-100 h-100 bg-secondary"></div>
                  @endif
                </div>
                <div class="col-8">
                  <div class="card-body py-2 pe-0">
                    <p class="card-text small mb-1" style="color: #2D86FF;">
                      <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($blog->created_at)->format('d F Y') }}
                    </p>
                    <h6 class="card-title fw-bold mb-0" style="line-height: 1.5;">
                      <a href="{{ route('site.blogDetail', $blog->slug) }}" class="text-white text-decoration-none stretched-link">{{ Str::limit($blog->name, 50) }}</a>
                    </h6>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            
            <div class="mt-auto pt-3 text-end">
              <a href="{{ route('site.blogs') }}" class="btn btn-outline-light rounded-pill px-4">Lihat Semua Berita <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
