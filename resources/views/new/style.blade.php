<!-- Favicons -->
<link href="{{ asset('new/assets/img/logo-politani.png') }}" rel="icon">
<link href="{{ asset('frontend/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css"
  rel="stylesheet"
/>
<link
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css"
  rel="stylesheet"
/>
<!-- Vendor CSS Files -->
<link href="{{ asset('frontend/assets/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('fronten d/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

<!-- Template Main CSS File -->

<!-- Libraries Stylesheet -->
<link href="{{ asset('frontend/assets/vendor/animate/animate.min.css') }}" rel="stylesheet"/>
<link href="{{ asset('frontend/assets/vendor/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet"/>

<!-- Customized Bootstrap Stylesheet -->
<link href="{{ asset('new/assets/css/bootstrap.min.css') }}" rel="stylesheet"/>

<!-- Template Stylesheet -->
<link href="{{ asset('new/assets/css/style.css') }}" rel="stylesheet"/>
<link href="{{ asset('frontend/assets/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('frontend/assets/css/style.css') }}" rel="stylesheet">

@stack('style')

<!-- PHH Politani Global Theme Override (Loaded LAST to take priority) -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  /* === PHH POLITANI GLOBAL THEME === */
  body {
    font-family: 'Poppins', sans-serif !important;
    background-color: #fff !important;
  }
  main#main {
    min-height: 80vh;
  }
  h1, h2, h3, h4, h5, h6 {
    font-family: 'Montserrat', sans-serif !important;
  }

  /* NAVBAR */
  #mainNavbar,
  nav#mainNavbar,
  .navbar#mainNavbar {
    background-color: #1a2b4c !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.4) !important;
  }
  #mainNavbar .nav-link,
  #mainNavbar .navbar-brand span {
    color: #fff !important;
  }
  #mainNavbar .nav-link:hover {
    color: #2D86FF !important;
  }
  #mainNavbar .navbar-toggler-icon {
    filter: invert(1);
  }

  /* TOPBAR */
  .phh-topbar {
    background-color: #0d1520 !important;
  }

  /* HERO SLIDER */
  .hero-overlay {
    position: absolute !important;
    top: 0 !important; left: 0 !important;
    width: 100% !important; height: 100% !important;
    background: linear-gradient(to right, rgba(10,20,45,0.92), rgba(10,20,45,0.55)) !important;
    z-index: 1 !important;
  }
  .hero-caption { z-index: 2 !important; }

  /* CAROUSEL - teks putih selalu */
  .carousel-caption {
    color: #fff !important;
  }
  .carousel-caption h6,
  .carousel-caption h1,
  .carousel-caption p {
    color: #fff !important;
  }

  /* DROPDOWN */
  .dropdown-menu-politani {
    background: #fff !important;
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15) !important;
  }
  .dropdown-menu-politani .dropdown-item {
    color: #1a2b4c !important;
  }
  .dropdown-menu-politani .dropdown-item:hover {
    background-color: rgba(45,134,255,0.1) !important;
    color: #2D86FF !important;
  }

  /* FOOTER */
  footer.phh-footer,
  footer {
    background-color: #1a2b4c !important;
  }

  /* SECTION BACKGROUNDS */
  #team { background-color: #f4f8ff !important; }
  #about { background-color: #f8faff !important; }
  #prodi { background-color: #ffffff !important; }

  /* Scrollbar */
  ::-webkit-scrollbar { width: 7px; }
  ::-webkit-scrollbar-thumb { background: #2D86FF; border-radius: 10px; }

  /* Back To Top */
  .btn.back-to-top,
  .back-to-top {
    background-color: #2D86FF !important;
    border-color: #2D86FF !important;
    color: #fff !important;
  }

  /* WhatsApp Floating Widget */
  .whatsapp-float {
    position: fixed;
    bottom: 95px;
    right: 30px;
    background-color: #25d366 !important;
    color: #fff !important;
    border-radius: 50px;
    text-align: center;
    font-size: 20px;
    padding: 10px 18px;
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.35) !important;
    z-index: 999;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
  }
  
  .whatsapp-float i {
    font-size: 24px;
    line-height: 1;
  }

  .whatsapp-float:hover {
    background-color: #20ba5a !important;
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(37, 211, 102, 0.5) !important;
  }

  .whatsapp-float .whatsapp-text {
    font-size: 0.85rem;
    max-width: 0;
    overflow: hidden;
    white-space: nowrap;
    transition: max-width 0.3s ease;
    display: inline-block;
  }

  .whatsapp-float:hover .whatsapp-text {
    max-width: 150px;
  }

  .whatsapp-badge {
    position: absolute;
    top: -4px;
    right: -2px;
    background-color: #ff3b30;
    color: white;
    font-size: 10px;
    font-weight: 700;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #25d366;
    animation: pulse-badge 2s infinite;
  }

  @keyframes pulse-badge {
    0% {
      transform: scale(0.9);
      box-shadow: 0 0 0 0 rgba(255, 59, 48, 0.7);
    }
    70% {
      transform: scale(1);
      box-shadow: 0 0 0 6px rgba(255, 59, 48, 0);
    }
    100% {
      transform: scale(0.9);
      box-shadow: 0 0 0 0 rgba(255, 59, 48, 0);
    }
  }

  @media (max-width: 768px) {
    .whatsapp-float {
      bottom: 90px;
      right: 20px;
      padding: 12px;
      border-radius: 50%;
    }
    .whatsapp-float .whatsapp-text {
      display: none !important;
    }
  }
</style>