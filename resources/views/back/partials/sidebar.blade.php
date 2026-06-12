<!--**********************************
    Sidebar start
***********************************-->
<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">
            <li><a href="{{ route('home') }}" aria-expanded="false">
                    <i class="flaticon-046-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-016-double-chevron"></i>
                <span class="nav-text">Slider</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('slider') }}">Slider Frontend</a></li>
                </ul>
            </li>
            
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-021-command"></i>
                <span class="nav-text">Profil</span>
                </a>
                <ul aria-expanded="false">
                    {{-- <li><a href="{{ route('story') }}">Selayang Pandang</a></li> --}}
                    <li><a href="{{ route('vision') }}">Visi Misi</a></li>
                    <li><a href="{{ route('team') }}">Tim Dosen dan Tendik</a></li>
                    <li><a href="{{ route('acreditation') }}">Akreditasi</a></li>
                    <li><a href="{{ route('facility') }}">Fasilitas</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-043-menu"></i>
                <span class="nav-text">Akademik</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('graduate') }}">Profil Lulusan</a></li>
                    <li><a href="{{ route('tuition') }}">Biaya Kuliah</a></li>
                    <li><a href="{{ route('service') }}">Layanan</a></li>
                    <li><a href="{{ route('leave') }}">Jadwal Akademik</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-063-pencil"></i>
                <span class="nav-text">Artikel & Berita</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('category') }}">Kategori (Tag)</a></li>
                    <li><a href="{{ route('blog') }}">Lihat Artikel & Berita</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-065-pin"></i>
                <span class="nav-text">Pengumuman</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('announcement') }}">Lihat Pengumuman</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-084-share"></i>
                <span class="nav-text">Kontak</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('contact') }}">Kontak Jurusan</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-073-question"></i>
                <span class="nav-text">Tautan Cepat</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('faq') }}">F.A.Q</a></li>
                </ul>
            </li>
            <li><a class="has-arrow " href="javascript:void()" aria-expanded="false">
                <i class="flaticon-066-plus"></i>
                <span class="nav-text">User</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('user') }}">Lihat Semua User</a></li>
                </ul>
            </li>
        </li>
        
        </ul>

        <!-- Plus Box: Quick Info -->
        <div class="plus-box" style="background: linear-gradient(135deg, #2D86FF 0%, #1a5cbf 100%); border-radius: 14px; padding: 20px 15px; margin: 15px; text-align: center;">
            <div style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; margin: 0 auto 10px;">
                <i class="flaticon-046-home" style="color: #fff; font-size: 16px;"></i>
            </div>
            <p class="fs-14 font-w600 mb-2" style="color: #fff;">Kembali ke Website</p>
            <a href="{{ url('/') }}" target="_blank" class="btn btn-sm" style="background: rgba(255,255,255,0.2); color: #fff; border-radius: 8px; font-size: 12px; padding: 6px 16px; border: 1px solid rgba(255,255,255,0.3); transition: all 0.3s;">
                Buka Website <i class="fas fa-external-link-alt ms-1" style="font-size: 10px;"></i>
            </a>
        </div>
    </div>
</div>
<!--**********************************
    Sidebar end
***********************************-->