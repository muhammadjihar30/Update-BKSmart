<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BK Konseling - Sistem Manajemen Konseling Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        .feature-icon {
            font-size: 3rem;
            color: #667eea;
        }
        .card {
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            position: relative;
            z-index: 2;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn {
            position: relative;
            z-index: 10;
            pointer-events: auto;
        }
        a {
            pointer-events: auto;
            cursor: pointer;
        }
        body {
            position: relative;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-3 fw-bold mb-4">Selamat Datang di BK Konseling</h1>
                    <p class="lead mb-4">
                        Sistem Manajemen Konseling Sekolah yang memudahkan siswa untuk berkonsultasi dengan Guru BK secara efisien dan terorganisir.
                    </p>
                    <div class="d-grid gap-2 d-md-flex">
                        <?php if(auth()->guard()->guest()): ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-light btn-lg px-4 me-md-2">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Login
                            </a>
                            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg px-4">
                                <i class="bi bi-person-plus me-2"></i>Daftar Siswa
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route(Auth::user()->isSiswa() ? 'siswa.dashboard' : 'guru.dashboard')); ?>" class="btn btn-light btn-lg px-4">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="text-end" style="background-color: white; padding: 20px; border-radius: 40px; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-left: 150px;">
                        <img src="<?php echo e(asset('images/Logo_BK.png')); ?>" alt="Logo_BK" class="img-fluid" style="max-width: 600px; width: 100%; height: auto; opacity: 1; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));" onerror="this.onerror=null; this.src='<?php echo e(asset('images/logo.svg')); ?>';">
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Utama</h2>
                <p class="text-muted">Sistem konseling yang lengkap dan mudah digunakan</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <h5 class="fw-bold">Jadwal Konseling</h5>
                        <p class="text-muted">
                            Sistem kalender digital yang memudahkan siswa memilih slot waktu konseling yang tersedia.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-bell"></i>
                        </div>
                        <h5 class="fw-bold">Pengingat Otomatis</h5>
                        <p class="text-muted">
                            Notifikasi otomatis melalui email dan WhatsApp agar siswa tidak lupa jadwal konseling.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5 class="fw-bold">Privasi Terjamin</h5>
                        <p class="text-muted">
                            Data konseling hanya dapat diakses oleh siswa dan guru BK terkait dengan sistem login pribadi.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h5 class="fw-bold">Dashboard Guru BK</h5>
                        <p class="text-muted">
                            Dashboard khusus untuk guru BK mengatur jadwal dan mencatat hasil konseling.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h5 class="fw-bold">Riwayat Konseling</h5>
                        <p class="text-muted">
                            Penyimpanan catatan konseling dalam database untuk monitor perkembangan siswa.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 p-4 text-center">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h5 class="fw-bold">Akses Fleksibel</h5>
                        <p class="text-muted">
                            Dapat diakses dari komputer dan smartphone dengan tampilan yang responsif.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; <?php echo e(date('Y')); ?> BK Konseling. Dikembangkan untuk meningkatkan layanan konseling di sekolah.</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\bk\resources\views/welcome.blade.php ENDPATH**/ ?>