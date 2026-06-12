@extends('new.index')
@section('breadcrumb')
  @include('front.partials.breadcrumb')
@endsection

@section('content')

<section id="facility" class="facility py-5" style="background-color: #f8faff;">
    <div class="container" data-aos="fade-up">
        
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold" style="color: #1a2b4c;">Fasilitas Laboratorium</h2>
            <p class="text-muted">Fasilitas dan laboratorium yang mendukung kegiatan pembelajaran dan praktikum mahasiswa Program Studi Pengolahan Hasil Hutan.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @if($facilities->isEmpty())
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada data fasilitas yang dapat ditampilkan.</p>
                </div>
            @else
                @foreach($facilities as $facility)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden; transition: all 0.3s;">
                        <div style="height: 250px; overflow: hidden; background-color: #eee; display: flex; align-items: center; justify-content: center;">
                            @if($facility->image)
                                <img src="{{ $facility->getImage() }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="{{ $facility->name }}">
                            @else
                                <i class="bi bi-building text-muted" style="font-size: 4rem;"></i>
                            @endif
                        </div>
                        <div class="card-body p-4 text-center">
                            <h4 class="card-title fw-bold mb-3" style="color: #1a2b4c;">{{ $facility->name }}</h4>
                            <div class="card-text text-muted" style="font-size: 0.95rem;">
                                {!! $facility->description !!}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

@endsection
