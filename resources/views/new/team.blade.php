<section id="team" class="team py-5" style="background-color: #f8faff;">
  <div class="container">

    <!-- HEADER -->
    <div class="row align-items-end mb-5">
      <div class="col-lg-8">
        <h5 class="mb-2" style="color: #2D86FF; font-weight: 600;">
          <i class="bi bi-people-fill me-2"></i> Tim Pengajar
        </h5>
        <h2 class="fw-bold mb-2" style="color: #1a2b4c;">Dosen & Tenaga Kependidikan</h2>
        <div style="width:50px; height:4px; background:#2D86FF; border-radius:2px;"></div>
        <p class="text-muted mt-3 mb-0">Tenaga pengajar profesional dan berpengalaman di bidang Pengelolaan Hasil Hutan</p>
      </div>
      <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
        <a href="{{ route('site.teams.lecturer') }}" class="btn btn-outline-primary rounded-pill px-4" style="border-color: #2D86FF; color: #2D86FF;">
          Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
    </div>

    <div class="row g-4">
      @foreach ($teams->take(8) as $team)
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="card border-0 h-100 overflow-hidden rounded-4 shadow-sm team-card-politani" style="transition: all 0.3s;">
          <!-- Foto -->
          <div class="position-relative" style="height: 220px; overflow: hidden; background: linear-gradient(135deg, #1a2b4c, #2D86FF);">
            <img src="{{ $team->getImage() }}"
                 class="w-100 h-100"
                 style="object-fit: cover; opacity: 0.85;"
                 alt="{{ $team->name }}">
            <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 60%; background: linear-gradient(to top, rgba(26,43,76,0.85), transparent);"></div>
          </div>
          <!-- Info -->
          <div class="card-body text-center p-4 bg-white">
            <h6 class="fw-bold mb-1" style="color: #1a2b4c;">{{ $team->name }}</h6>
            <span class="badge rounded-pill px-3 py-1 mb-3" style="background-color: rgba(45,134,255,0.12); color: #2D86FF; font-weight: 500;">
              {{ $team->position }}
            </span>
            <div class="d-flex justify-content-center gap-2">
              @if($team->email)
              <a href="mailto:{{ $team->email }}" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:rgba(45,134,255,0.1);color:#2D86FF;">
                <i class="bi bi-envelope"></i>
              </a>
              @endif
              <a href="{{ route('site.team.detail', $team->id) }}" class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:32px;height:32px;background:rgba(45,134,255,0.1);color:#2D86FF;">
                <i class="bi bi-person"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

  </div>
</section>

<style>
  .team-card-politani:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(45, 134, 255, 0.15) !important;
  }
</style>
