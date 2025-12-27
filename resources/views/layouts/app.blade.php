<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $appName ?? 'BK Konseling') - Sistem Konseling Sekolah</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --danger-color: #e74a3b;
            --warning-color: #f6c23e;
            --info-color: #36b9cc;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            margin: 0.25rem 0;
            border-radius: 0.35rem;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
        }
        
        .sidebar .nav-link i {
            margin-right: 0.5rem;
            width: 1.5rem;
        }
        
        .topbar {
            height: 4.375rem;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
        }
        
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .stat-card {
            border-left: 4px solid var(--primary-color);
        }
        
        .stat-card.success {
            border-left-color: var(--success-color);
        }
        
        .stat-card.warning {
            border-left-color: var(--warning-color);
        }
        
        .stat-card.info {
            border-left-color: var(--info-color);
        }
        
        .stat-card.danger {
            border-left-color: var(--danger-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
        }
        
        .table {
            color: #5a5c69;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            padding: 0.25rem 0.4rem;
            font-size: 0.65rem;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -100%;
                z-index: 1000;
                transition: left 0.3s;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="p-4">
                <h4 class="text-white fw-bold mb-4">
                    <i class="bi bi-journal-medical"></i> {{ $appName ?? 'BK Konseling' }}
                </h4>
                <hr class="text-white-50">
                <ul class="nav flex-column">
                    @yield('sidebar')
                </ul>
            </div>
        </nav>
        
        <!-- Main Content -->
        <div class="flex-grow-1 main-content" style="margin-left: 0;">
            <!-- Topbar -->
            <nav class="topbar navbar navbar-expand navbar-light bg-white mb-4">
                <button class="btn btn-link d-md-none" id="sidebarToggle">
                    <i class="bi bi-list fs-4"></i>
                </button>
                
                <ul class="navbar-nav ms-auto">
                    <!-- Notifications -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell fs-5"></i>
                            @if(Auth::check() && Auth::user()->notifikasi()->unread()->count() > 0)
                                <span class="badge bg-danger notification-badge">
                                    {{ Auth::user()->notifikasi()->unread()->count() }}
                                </span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 300px;">
                            <h6 class="dropdown-header">Notifikasi</h6>
                            @if(Auth::check())
                                @forelse(Auth::user()->notifikasi()->orderBy('created_at', 'desc')->limit(5)->get() as $notif)
                                    <a href="{{ Auth::user()->isSiswa() ? route('siswa.notification.show', $notif->notifikasi_id) : route('guru.notification.show', $notif->notifikasi_id) }}" 
                                       class="dropdown-item {{ $notif->is_read ? '' : 'fw-bold bg-light' }}">
                                        <div class="d-flex align-items-start">
                                            <i class="bi {{ $notif->getIconClass() }} text-{{ $notif->getTypeColorClass() }} me-2"></i>
                                            <div class="flex-grow-1">
                                                <div class="small">{{ $notif->judul }}</div>
                                                <div class="text-muted small">{{ Str::limit($notif->pesan, 50) }}</div>
                                                <div class="text-muted small mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    </a>
                                    @if(!$loop->last)
                                        <div class="dropdown-divider"></div>
                                    @endif
                                @empty
                                    <div class="text-center text-muted small py-2">
                                        Tidak ada notifikasi
                                    </div>
                                @endforelse
                                @if(Auth::user()->notifikasi()->count() > 5)
                                    <div class="dropdown-divider"></div>
                                    <a href="{{ route(Auth::user()->isSiswa() ? 'siswa.notifications' : (Auth::user()->isAdmin() ? 'admin.notifications.index' : 'guru.dashboard')) }}" class="dropdown-item text-center small text-primary">
                                        Lihat Semua Notifikasi
                                    </a>
                                @endif
                            @endif
                        </div>
                    </li>
                    
                    <!-- User Profile -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            @php
                                $profile = Auth::user()->getProfile();
                                $fotoProfil = null;
                                if ($profile) {
                                    $fotoProfil = $profile->foto_profil ?? null;
                                }
                            @endphp
                            @if($fotoProfil)
                                <img src="{{ asset('storage/' . $fotoProfil) }}" alt="Foto Profil" 
                                     class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                            @else
                                <i class="bi bi-person-circle fs-5 me-2"></i>
                            @endif
                            <span class="d-none d-lg-inline">{{ Auth::user()->username }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="dropdown-header">
                                <div class="d-flex align-items-center mb-2">
                                    @if($fotoProfil)
                                        <img src="{{ asset('storage/' . $fotoProfil) }}" alt="Foto Profil" 
                                             class="rounded-circle me-2" style="width: 48px; height: 48px; object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-circle fs-3 me-2 text-muted"></i>
                                    @endif
                                    <div>
                                        <strong class="d-block">{{ Auth::user()->getProfile()->nama_lengkap ?? Auth::user()->username }}</strong>
                                        <div class="small text-muted">{{ ucfirst(str_replace('_', ' ', Auth::user()->role)) }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ Auth::user()->isSiswa() ? route('siswa.profile') : (Auth::user()->isAdmin() ? route('admin.profile') : route('guru.profile')) }}">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>
            
            <!-- Page Content -->
            <div class="container-fluid px-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <!-- Phone Validation -->
    <script src="{{ asset('js/phone-validation.js') }}"></script>
    
    <script>
        // Sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>

