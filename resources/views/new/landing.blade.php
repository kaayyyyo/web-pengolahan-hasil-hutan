@extends('new.index')
@section('content')
<!-- Carousel Start -->
@include('new.carousel')
<!-- Carousel End -->

<!-- About Start -->
@include('new.prodi')
<!-- About End -->

<!-- Facts Start -->
@include('new.about')
<!-- Facts End -->

<!-- Features Start -->
{{-- @include('new.feature')x --}}
<!-- Features End -->

<!-- Service Start -->
{{-- @include('new.service') --}}
<!-- Service End -->

<!-- Appointment Start -->
{{-- @include('new.appointment') --}}
<!-- Appointment End -->

<!-- Team Start -->
@include('new.team')
<!-- Team End -->

<!-- Berita Start -->
@include('new.berita_home')
<!-- Berita End -->

<!-- Testimonial Start -->
{{-- @include('new.testimonial') --}}
<!-- Testimonial End -->

<!-- Lokasi Politani Start -->
<div class="container-fluid wow fadeIn mt-5" data-wow-delay="0.1s" style="padding: 0;">
    <iframe src="https://maps.google.com/maps?q=Politeknik%20Pertanian%20Negeri%20Samarinda&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="400" style="border:0; margin-bottom: -7px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
<!-- Lokasi Politani End -->

@push('style')
<style>
  /* ===== POLITANI PHH GLOBAL THEME ===== */
  @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap');

  body {
    font-family: 'Poppins', sans-serif;
    color: #333;
    scroll-behavior: smooth;
  }

  h1, h2, h3, h4, h5, h6 {
    font-family: 'Montserrat', sans-serif;
  }

  /* Hero Overlay */
  .hero-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: linear-gradient(to right, rgba(10, 20, 45, 0.90), rgba(10, 20, 45, 0.50));
    z-index: 1;
  }
  .hero-caption {
    z-index: 2;
  }

  /* Back to Top Button */
  .back-to-top {
    background-color: #2D86FF;
    border-color: #2D86FF;
    box-shadow: 0 5px 20px rgba(45, 134, 255, 0.4);
  }
  .back-to-top:hover {
    background-color: #1a6edc;
  }

  /* Scrollbar */
  ::-webkit-scrollbar { width: 7px; }
  ::-webkit-scrollbar-track { background: #f1f1f1; }
  ::-webkit-scrollbar-thumb { background: #2D86FF; border-radius: 10px; }

  /* Hover Card Utility */
  .hover-card {
    transition: all 0.3s ease-in-out;
    border: none;
    border-radius: 12px;
  }
  .hover-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(45, 134, 255, 0.12) !important;
  }

  /* Selection Color */
  ::selection {
    background: #2D86FF;
    color: #fff;
  }
</style>
@endpush

@endsection