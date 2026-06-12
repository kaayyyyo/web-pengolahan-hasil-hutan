@extends('new.index')
@section('content')

<section id="team" class="team section-bg">
    <div class="container" data-aos="fade-up">

      <div class="section-title">
        <h2>Profil Lulusan</h2>
        <p>Alumni / Lulusan Pengolahan Hasil Hutan</p>
      </div>

      <div class="row">
        @if($graduates->isEmpty())
          <div class="col-12 text-center py-5">
            <div class="card border-0 shadow-sm p-4">
              <i class="bi bi-people text-muted display-4 mb-3"></i>
              <p class="text-muted fs-5 mb-0">Belum ada data profil lulusan.</p>
            </div>
          </div>
        @else
          @foreach($graduates as $graduate)
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <div class="member" style="width: 100%;" data-aos="fade-up">
              <div class="member-img">
                <img src="{{ $graduate->getImage() }}" class="img-fluid" alt="{{ $graduate->name }}" style="width: 100%; height: 280px; object-fit: cover;">
              </div>
              <div class="member-info">
                <h4>{{ $graduate->name }}</h4>
                <span class="mb-2"><b>Tahun Lulus: {{ $graduate->tahun_lulus ?? '-' }}</b></span>
                <p>{{ $graduate->pekerjaan ?? '-' }}</p>
              </div>
            </div>
          </div>
          @endforeach
        @endif
      </div>
      
    </div>
  </section><!-- End Our Team Section -->

@endsection