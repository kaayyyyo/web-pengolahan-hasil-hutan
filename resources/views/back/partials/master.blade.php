<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="admin, phh, politani, samarinda" />
	<meta name="author" content="Tim PHH Politani Samarinda" />
	<meta name="robots" content="" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Admin Panel — Program Studi Pengolahan Hasil Hutan, Politeknik Pertanian Negeri Samarinda" />
	<meta property="og:title" content="Admin PHH — Politani Samarinda" />
	<meta property="og:description" content="Admin Panel — Program Studi Pengolahan Hasil Hutan" />
	<meta name="format-detection" content="telephone=no">
	
	<!-- PAGE TITLE HERE -->
	<title>Admin PHH — Politani Samarinda</title>
	
	<!-- Google Fonts -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

	@include('back.partials.style')
	
</head>
<body>

   <div id="preloader">
		<div class="lds-ripple">
			<div></div>
			<div></div>
		</div>
    </div>
    
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        @include('back.partials.navheader')
        @include('back.partials.header')
        @include('back.partials.sidebar')
		
		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
			<div class="container-fluid">
				@yield('content')
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->	
        @include('back.partials.footer')
	</div>
        @include('back.partials.script')
	
    
</body>
</html>