<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8"/>
    <title>Pengolahan Hasil Hutan</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="" name="keywords" />
    <meta content="" name="description" />

    @include('new.style')

  </head>

  <body>
    <!-- Spinner Start -->
    {{-- <div
      id="spinner"
      class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center"
    >
      <div class="spinner-grow text-primary" role="status"></div>
    </div> --}}
    <!-- Spinner End -->

    <!-- Topbar Start -->
    @include('new.topbar')
    <!-- Topbar End -->

    <!-- Navbar Start -->
    @include('new.navbar')
    <!-- Navbar End -->

    <main id="main">

      @yield('content')

    </main> {{-- end main --}}

    <!-- Footer Start -->
    @include('new.footer')
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"
      ><i class="bi bi-arrow-up"></i
    ></a>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/6285250902512?text=Halo%20Admin%20PHH%20Politani%20Samarinda%2C%20saya%20ingin%20bertanya%20mengenai..." 
       target="_blank" 
       class="whatsapp-float" 
       title="Chat WhatsApp Admin">
       <span class="whatsapp-badge">1</span>
       <i class="bi bi-whatsapp"></i>
       <span class="whatsapp-text">Butuh Bantuan?</span>
    </a>

    <!-- JavaScript Libraries -->
    @include('new.javascript')
  </body>
</html>
