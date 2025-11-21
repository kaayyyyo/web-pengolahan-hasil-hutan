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

<!-- Testimonial Start -->
{{-- @include('new.testimonial') --}}
<!-- Testimonial End -->
@endsection