@extends('back.partials.master')

@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-12">
        <div class="card" style="background: linear-gradient(135deg, #2D86FF 0%, #1a5cbf 100%); color: #fff;">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center">
                    <div class="me-4 d-none d-sm-block">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;">
                            <i class="flaticon-046-home" style="font-size: 32px; color: #fff;"></i>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-white mb-2" style="font-weight: 700;">Selamat Datang di Panel Admin PHH! 👋</h2>
                        <p class="mb-0" style="color: rgba(255,255,255,0.8); font-size: 15px;">
                            Anda login sebagai <strong>Muhammad Rahka</strong>. Gunakan menu di sebelah kiri untuk mengelola konten website Program Studi Pengolahan Hasil Hutan, Politeknik Pertanian Negeri Samarinda.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-xl-3 col-xxl-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div style="width: 60px; height: 60px; border-radius: 14px; background: rgba(45, 134, 255, 0.1); display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <i class="flaticon-063-pencil" style="font-size: 28px; color: #2D86FF;"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-weight: 500;">Kelola Berita</p>
                    <a href="{{ route('blog') }}" class="btn btn-sm btn-outline-primary" style="font-size: 12px; padding: 4px 10px;">Lihat Berita</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div style="width: 60px; height: 60px; border-radius: 14px; background: rgba(45, 134, 255, 0.1); display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <i class="flaticon-065-pin" style="font-size: 28px; color: #2D86FF;"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-weight: 500;">Pengumuman</p>
                    <a href="{{ route('announcement') }}" class="btn btn-sm btn-outline-primary" style="font-size: 12px; padding: 4px 10px;">Lihat Pengumuman</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div style="width: 60px; height: 60px; border-radius: 14px; background: rgba(45, 134, 255, 0.1); display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <i class="flaticon-021-command" style="font-size: 28px; color: #2D86FF;"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-weight: 500;">Profil Dosen</p>
                    <a href="{{ route('team') }}" class="btn btn-sm btn-outline-primary" style="font-size: 12px; padding: 4px 10px;">Kelola Dosen</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-xxl-6 col-sm-6">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div style="width: 60px; height: 60px; border-radius: 14px; background: rgba(45, 134, 255, 0.1); display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                    <i class="flaticon-040-graph" style="font-size: 28px; color: #2D86FF;"></i>
                </div>
                <div>
                    <p class="mb-1 text-muted" style="font-weight: 500;">Galeri Lab</p>
                    <a href="{{ route('gallery') }}" class="btn btn-sm btn-outline-primary" style="font-size: 12px; padding: 4px 10px;">Kelola Galeri</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
