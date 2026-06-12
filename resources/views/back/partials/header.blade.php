<!--**********************************
    Header start
***********************************-->
<div class="header">
    <div class="header-content">
        <nav class="navbar navbar-expand">
            <div class="collapse navbar-collapse justify-content-between">
                <div class="header-left">
                    <div class="dashboard_bar">
                        @yield('page-title', 'Dashboard')
                    </div>
                </div>
                <ul class="navbar-nav header-right">
                    <!-- Greeting -->
                    <li class="nav-item d-none d-md-flex align-items-center me-3">
                        <span style="font-size: 0.85rem; color: #6c757d; font-family: 'Inter', sans-serif;">
                            Halo, <strong style="color: #1a2b4c;">Muhammad Rahka</strong> 👋
                        </span>
                    </li>
                    <!-- Profile Dropdown -->
                    <li class="nav-item dropdown header-profile">
                        <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #2D86FF 0%, #1a5cbf 100%); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600; font-size: 14px; font-family: 'Inter', sans-serif;">
                                M
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="px-3 py-2 border-bottom mb-1">
                                <p class="mb-0 fw-bold" style="font-size: 0.9rem; color: #1a2b4c;">Muhammad Rahka</p>
                                <p class="mb-0" style="font-size: 0.75rem; color: #6c757d;">{{ Auth::user()->email ?? '' }}</p>
                            </div>
                            <a href="{{ url('/') }}" class="dropdown-item ai-icon" target="_blank">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-info" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                                <span class="ms-2">Lihat Website</span>
                            </a>
                            <a href="{{ route('logout') }}" class="dropdown-item ai-icon"
                                    onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                <span class="ms-2">Logout</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>
            
<!--**********************************
    Header end
***********************************-->