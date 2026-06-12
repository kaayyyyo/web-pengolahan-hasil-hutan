<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Login Admin — Program Studi Pengolahan Hasil Hutan, Politani Samarinda" />
	<title>Login — Admin PHH Politani</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="{{ asset('new/assets/img/logo-politani.png') }}" />
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif !important;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .login-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* === LEFT PANEL: Branding === */
        .login-branding {
            flex: 0 0 45%;
            background: linear-gradient(135deg, #0d1a2d 0%, #1a2b4c 50%, #223b63 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }

        .login-branding::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: rgba(45, 134, 255, 0.06);
        }

        .login-branding::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -20%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(45, 134, 255, 0.04);
        }

        .login-branding .branding-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 380px;
        }

        .login-branding .logo-img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 25px;
            filter: drop-shadow(0 4px 20px rgba(45, 134, 255, 0.3));
        }

        .login-branding h2 {
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.6rem;
            margin-bottom: 8px;
            line-height: 1.3;
        }

        .login-branding h2 span {
            color: #4da6ff;
        }

        .login-branding .subtitle {
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .login-branding .description {
            color: rgba(255,255,255,0.65);
            font-size: 0.9rem;
            line-height: 1.7;
        }

        .login-branding .feature-list {
            list-style: none;
            padding: 0;
            margin: 30px 0 0;
            text-align: left;
        }

        .login-branding .feature-list li {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-branding .feature-list li i {
            color: #2D86FF;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        /* === RIGHT PANEL: Form === */
        .login-form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: #f8fafc;
        }

        .login-form-container {
            width: 100%;
            max-width: 420px;
        }

        .login-form-container .welcome-text {
            margin-bottom: 35px;
        }

        .login-form-container .welcome-text h3 {
            color: #1a2b4c;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 6px;
        }

        .login-form-container .welcome-text p {
            color: #8a94a6;
            font-size: 0.9rem;
            margin: 0;
        }

        .login-form-container .form-group {
            margin-bottom: 20px;
        }

        .login-form-container label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #3a4a5c;
            margin-bottom: 8px;
        }

        .login-form-container .form-control {
            border: 1.5px solid #e0e5ec;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.25s ease;
            background: #fff;
        }

        .login-form-container .form-control:focus {
            border-color: #2D86FF;
            box-shadow: 0 0 0 4px rgba(45, 134, 255, 0.1);
            outline: none;
        }

        .login-form-container .input-icon-wrapper {
            position: relative;
        }

        .login-form-container .input-icon-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #b0b8c4;
            font-size: 16px;
        }

        .login-form-container .input-icon-wrapper .form-control {
            padding-left: 42px;
        }

        .login-form-container .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2D86FF 0%, #1a6ede 100%);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(45, 134, 255, 0.3);
            font-family: 'Poppins', sans-serif;
        }

        .login-form-container .btn-login:hover {
            background: linear-gradient(135deg, #1a6ede 0%, #1558b8 100%);
            box-shadow: 0 6px 22px rgba(45, 134, 255, 0.4);
            transform: translateY(-2px);
        }

        .login-form-container .forgot-link {
            display: inline-block;
            color: #2D86FF;
            font-size: 13px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .login-form-container .forgot-link:hover {
            color: #1558b8;
        }

        .login-footer-text {
            margin-top: 40px;
            text-align: center;
            color: #b0b8c4;
            font-size: 12px;
        }

        /* Invalid feedback */
        .invalid-feedback {
            font-size: 12px;
            margin-top: 5px;
        }

        /* === RESPONSIVE === */
        @media (max-width: 991px) {
            .login-branding {
                display: none;
            }
            .login-form-panel {
                padding: 30px 25px;
            }
        }
    </style>

</head>

<body>
    <div class="login-wrapper">
        <!-- LEFT: Branding Panel -->
        <div class="login-branding">
            <div class="branding-content">
                <img src="{{ asset('new/assets/img/logo-politani.png') }}" alt="Logo Politani" class="logo-img">
                <h2>Pengolahan<br><span>Hasil Hutan</span></h2>
                <p class="subtitle">Politeknik Pertanian Negeri Samarinda</p>
                <p class="description">
                    Panel administrasi untuk mengelola konten website Program Studi Pengolahan Hasil Hutan (PHH).
                </p>
                <ul class="feature-list">
                    <li><i class="bi bi-newspaper"></i> Kelola berita & pengumuman</li>
                    <li><i class="bi bi-people"></i> Manajemen data dosen & tendik</li>
                    <li><i class="bi bi-mortarboard"></i> Informasi akademik & kurikulum</li>
                    <li><i class="bi bi-images"></i> Galeri laboratorium & kegiatan</li>
                </ul>
            </div>
        </div>

        <!-- RIGHT: Login Form Panel -->
        <div class="login-form-panel">
            <div class="login-form-container">
                <div class="welcome-text">
                    <h3>Selamat Datang 👋</h3>
                    <p>Masuk ke panel administrasi PHH Politani</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-envelope"></i>
                            <input id="email" type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required autocomplete="email" autofocus
                                   placeholder="masukkan email anda">
                        </div>
                        @error('email')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-icon-wrapper">
                            <i class="bi bi-lock"></i>
                            <input id="password" type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   name="password" 
                                   required autocomplete="current-password"
                                   placeholder="masukkan password">
                        </div>
                        @error('password')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end mb-4">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-login">
                        Masuk <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <p class="login-footer-text">
                    &copy; {{ date('Y') }} Program Studi Pengolahan Hasil Hutan<br>
                    Politeknik Pertanian Negeri Samarinda
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('backend/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('backend/js/custom.min.js') }}"></script>
    <script src="{{ asset('backend/js/dlabnav-init.js') }}"></script>
	
</body>
</html>