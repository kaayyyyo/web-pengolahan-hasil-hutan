<!-- FAVICONS ICON -->
<link rel="shortcut icon" type="image/png" href="{{ asset('new/assets/img/logo-politani.png') }}" />
<link href="{{ asset('backend/vendor/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet">
<link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
@stack('style')

<!-- ====== PHH ADMIN THEME OVERRIDE ====== -->
<style>
  /* === TYPOGRAPHY === */
  body {
    font-family: 'Inter', 'Poppins', sans-serif !important;
    background-color: #f0f4f8 !important;
  }
  h1, h2, h3, h4, h5, h6,
  .dashboard_bar,
  .card-title {
    font-family: 'Poppins', sans-serif !important;
  }

  /* === NAV HEADER (Logo area) === */
  .nav-header {
    background: #0d1a2d !important;
    border-bottom: 1px solid rgba(45, 134, 255, 0.15) !important;
  }
  .nav-header .brand-logo {
    display: flex !important;
    align-items: center !important;
  }
  .hamburger .line {
    background: #2D86FF !important;
  }

  /* === SIDEBAR === */
  .dlabnav {
    background: linear-gradient(180deg, #0d1a2d 0%, #1a2b4c 100%) !important;
    border-right: 1px solid rgba(45, 134, 255, 0.1) !important;
  }
  .dlabnav .metismenu > li > a {
    color: rgba(255,255,255,0.7) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 14px !important;
    font-weight: 400 !important;
    padding: 12px 20px !important;
    border-radius: 0 !important;
    transition: all 0.25s ease !important;
  }
  .dlabnav .metismenu > li > a i {
    color: rgba(255,255,255,0.4) !important;
    font-size: 18px !important;
    transition: color 0.25s ease !important;
  }
  .dlabnav .metismenu > li > a:hover,
  .dlabnav .metismenu > li.mm-active > a {
    color: #fff !important;
    background: rgba(45, 134, 255, 0.12) !important;
    border-left: 3px solid #2D86FF !important;
  }
  .dlabnav .metismenu > li > a:hover i,
  .dlabnav .metismenu > li.mm-active > a i {
    color: #2D86FF !important;
  }
  /* Sub-menu */
  .dlabnav .metismenu ul a {
    color: rgba(255,255,255,0.55) !important;
    font-size: 13px !important;
    padding: 8px 15px 8px 52px !important;
    transition: all 0.2s ease !important;
  }
  .dlabnav .metismenu ul a:hover,
  .dlabnav .metismenu ul a.mm-active {
    color: #2D86FF !important;
    padding-left: 58px !important;
  }
  /* Arrow indicators */
  .dlabnav .metismenu li > a::after {
    color: rgba(255,255,255,0.3) !important;
  }
  /* Scrollbar sidebar */
  .dlabnav-scroll::-webkit-scrollbar {
    width: 4px;
  }
  .dlabnav-scroll::-webkit-scrollbar-thumb {
    background: rgba(45, 134, 255, 0.3);
    border-radius: 10px;
  }
  .dlabnav-scroll::-webkit-scrollbar-track {
    background: transparent;
  }

  /* Plus Box hover */
  .plus-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(45, 134, 255, 0.3) !important;
  }
  .plus-box {
    transition: all 0.3s ease !important;
  }
  .plus-box .btn:hover {
    background: rgba(255,255,255,0.35) !important;
  }

  /* === HEADER BAR === */
  .header {
    background: #fff !important;
    box-shadow: 0 2px 15px rgba(0,0,0,0.04) !important;
    border-bottom: 1px solid #e8edf2 !important;
  }
  .dashboard_bar {
    color: #1a2b4c !important;
    font-weight: 600 !important;
    font-size: 1.25rem !important;
  }
  .header-right .header-profile > a.nav-link {
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
  }
  .header .dropdown-menu {
    border: none !important;
    border-radius: 12px !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.12) !important;
    overflow: hidden;
  }
  .header .dropdown-item {
    padding: 10px 20px !important;
    font-size: 13px !important;
    transition: all 0.2s ease !important;
  }
  .header .dropdown-item:hover {
    background: rgba(45, 134, 255, 0.08) !important;
    color: #2D86FF !important;
  }

  /* === CONTENT AREA === */
  .content-body {
    background: #f0f4f8 !important;
  }
  .content-body .container-fluid {
    padding-top: 20px !important;
  }

  /* === CARDS === */
  .card {
    border: none !important;
    border-radius: 14px !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04) !important;
    transition: box-shadow 0.3s ease !important;
    background: #fff;
  }
  .card:hover {
    box-shadow: 0 6px 25px rgba(0,0,0,0.07) !important;
  }
  .card-header {
    background: transparent !important;
    border-bottom: 1px solid #f0f2f5 !important;
    padding: 18px 25px !important;
  }
  .card-title {
    color: #1a2b4c !important;
    font-weight: 600 !important;
    font-size: 1rem !important;
  }
  .card-body {
    padding: 20px 25px !important;
  }

  /* === BUTTONS === */
  .btn-primary,
  .btn.btn-primary {
    background: linear-gradient(135deg, #2D86FF 0%, #1a6ede 100%) !important;
    border: none !important;
    border-radius: 8px !important;
    font-weight: 500 !important;
    font-size: 13px !important;
    padding: 8px 18px !important;
    box-shadow: 0 3px 10px rgba(45, 134, 255, 0.25) !important;
    transition: all 0.3s ease !important;
    color: #fff !important;
  }
  .btn-primary:hover,
  .btn.btn-primary:hover {
    background: linear-gradient(135deg, #1a6ede 0%, #1558b8 100%) !important;
    box-shadow: 0 6px 18px rgba(45, 134, 255, 0.35) !important;
    transform: translateY(-1px) !important;
  }
  .btn-danger {
    border-radius: 8px !important;
    font-weight: 500 !important;
    font-size: 13px !important;
  }
  .btn-warning {
    border-radius: 8px !important;
    font-weight: 500 !important;
    font-size: 13px !important;
  }

  /* === DATATABLES === */
  table.dataTable thead th {
    background: #f8fafc !important;
    color: #1a2b4c !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    border-bottom: 2px solid #e8edf2 !important;
    padding: 14px 18px !important;
  }
  table.dataTable tbody td {
    font-size: 13.5px !important;
    padding: 12px 18px !important;
    color: #3a4a5c !important;
    border-bottom: 1px solid #f2f4f7 !important;
    vertical-align: middle !important;
  }
  table.dataTable tbody tr:hover {
    background: rgba(45, 134, 255, 0.03) !important;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #2D86FF !important;
    color: #fff !important;
    border: none !important;
    border-radius: 8px !important;
  }
  .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: rgba(45, 134, 255, 0.1) !important;
    color: #2D86FF !important;
    border: none !important;
  }
  .dataTables_wrapper .dataTables_filter input {
    border-radius: 8px !important;
    border: 1px solid #e0e5ec !important;
    padding: 6px 12px !important;
    font-size: 13px !important;
    transition: border-color 0.2s !important;
  }
  .dataTables_wrapper .dataTables_filter input:focus {
    border-color: #2D86FF !important;
    box-shadow: 0 0 0 3px rgba(45, 134, 255, 0.1) !important;
    outline: none !important;
  }
  .dataTables_wrapper .dataTables_length select {
    border-radius: 8px !important;
    border: 1px solid #e0e5ec !important;
    padding: 4px 8px !important;
  }

  /* === FORM CONTROLS === */
  .form-control {
    border-radius: 8px !important;
    border: 1px solid #e0e5ec !important;
    padding: 10px 14px !important;
    font-size: 14px !important;
    transition: all 0.2s ease !important;
  }
  .form-control:focus {
    border-color: #2D86FF !important;
    box-shadow: 0 0 0 3px rgba(45, 134, 255, 0.1) !important;
  }
  .form-label,
  label {
    font-weight: 500 !important;
    font-size: 13px !important;
    color: #3a4a5c !important;
    margin-bottom: 6px !important;
  }

  /* === FOOTER === */
  .footer {
    background: #fff !important;
    border-top: 1px solid #e8edf2 !important;
  }
  .footer .copyright p {
    color: #8a94a6 !important;
    font-size: 13px !important;
    font-family: 'Inter', sans-serif !important;
  }
  .footer .copyright a {
    color: #2D86FF !important;
  }

  /* === PRELOADER === */
  .lds-ripple div {
    border-color: #2D86FF !important;
  }

  /* === PAGE TITLE AREA === */
  .d-flex.align-items-center.mb-4 h4 {
    color: #1a2b4c !important;
    font-weight: 700 !important;
  }

  /* === ALERTS === */
  .alert {
    border-radius: 10px !important;
    border: none !important;
  }

  /* === BADGES === */
  .badge {
    border-radius: 6px !important;
    font-weight: 500 !important;
    font-size: 11px !important;
    padding: 5px 10px !important;
  }

  /* === NICE SELECT OVERRIDE === */
  .nice-select {
    border-radius: 8px !important;
    border: 1px solid #e0e5ec !important;
  }

  /* === SCROLLBAR GLOBAL === */
  ::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }
  ::-webkit-scrollbar-thumb {
    background: #c0cad8;
    border-radius: 10px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background: #2D86FF;
  }
  ::-webkit-scrollbar-track {
    background: #f0f4f8;
  }
</style>