

<?php $__env->startSection('title', 'Dashboard Guru BK'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('guru.dashboard')); ?>" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('guru.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="<?php echo e(route('guru.bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="<?php echo e(route('guru.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('guru.students')); ?>" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="<?php echo e(route('guru.profile')); ?>" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Dashboard Guru BK</h2>
    <div class="text-end">
        <small class="text-muted">Selamat datang, <strong><?php echo e($guru->nama_lengkap); ?></strong></small><br>
        <small class="text-muted"><?php echo e(now()->isoFormat('dddd, D MMMM Y')); ?></small>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Konseling Hari Ini</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($todayBookings); ?></h2>
                    </div>
                    <i class="bi bi-calendar-event text-info" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Booking Pending</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($pendingBookings); ?></h2>
                    </div>
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Siswa</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($totalStudents); ?></h2>
                    </div>
                    <i class="bi bi-people text-success" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Sesi Selesai</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($completedSessions); ?></h2>
                    </div>
                    <i class="bi bi-check-circle text-primary" style="font-size: 2.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Today's Schedule -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-day me-2"></i>Jadwal Hari Ini</span>
                <a href="<?php echo e(route('guru.jadwal')); ?>" class="btn btn-sm btn-primary">Kelola Jadwal</a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $todaySchedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-start mb-3 pb-3 <?php echo e(!$loop->last ? 'border-bottom' : ''); ?>">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-2 text-center" style="min-width: 60px;">
                                <div class="fw-bold text-primary"><?php echo e(substr($jadwal->waktu_mulai, 0, 5)); ?></div>
                                <small class="text-muted"><?php echo e(substr($jadwal->waktu_selesai, 0, 5)); ?></small>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold"><?php echo e(ucfirst($jadwal->tipe_konseling)); ?></h6>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-geo-alt me-1"></i><?php echo e($jadwal->lokasi ?? 'Belum ditentukan'); ?>

                                    </p>
                                    <p class="text-muted small mb-0">
                                        Kuota: <?php echo e($jadwal->terisi); ?>/<?php echo e($jadwal->kuota); ?>

                                    </p>
                                </div>
                                <span class="badge bg-<?php echo e($jadwal->isAvailable() ? 'success' : 'danger'); ?>">
                                    <?php echo e($jadwal->isAvailable() ? 'Tersedia' : 'Penuh'); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada jadwal hari ini</p>
                        <a href="<?php echo e(route('guru.jadwal.create')); ?>" class="btn btn-primary btn-sm mt-2">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Today's Bookings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bookmark-check me-2"></i>Booking Hari Ini</span>
                <a href="<?php echo e(route('guru.bookings')); ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <?php $__empty_1 = true; $__currentLoopData = $todayBookingsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-start mb-3 pb-3 <?php echo e(!$loop->last ? 'border-bottom' : ''); ?>">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-2">
                                <i class="bi bi-person-circle text-info fs-3"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1 fw-bold"><?php echo e($booking->siswa->nama_lengkap); ?></h6>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-clock me-1"></i><?php echo e(substr($booking->waktu_mulai, 0, 5)); ?> - <?php echo e(substr($booking->waktu_selesai, 0, 5)); ?>

                                    </p>
                                    <p class="mb-0">
                                        <span class="badge bg-secondary small"><?php echo e(ucfirst($booking->jenis_masalah)); ?></span>
                                        <span class="badge bg-<?php echo e($booking->getPriorityBadgeClass()); ?> small ms-1"><?php echo e(ucfirst($booking->tingkat_prioritas)); ?></span>
                                    </p>
                                </div>
                                <span class="badge bg-<?php echo e($booking->getStatusBadgeClass()); ?>">
                                    <?php echo e(ucfirst($booking->status)); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-check text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-0">Tidak ada booking hari ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Notifications and Upcoming Bookings -->
<div class="row mt-4">
    <!-- Notifications -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bell me-2"></i>Notifikasi</span>
                <a href="<?php echo e(route('guru.notifications')); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <?php
                    $unreadNotifications = Auth::user()->notifikasi()->orderBy('created_at', 'desc')->limit(5)->get();
                ?>
                <?php $__empty_1 = true; $__currentLoopData = $unreadNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('guru.notification.show', $notif->notifikasi_id)); ?>" 
                       class="text-decoration-none text-dark d-block">
                        <div class="d-flex align-items-start mb-3 pb-3 <?php echo e(!$loop->last ? 'border-bottom' : ''); ?> hover-bg-light p-2 rounded">
                            <div class="flex-shrink-0">
                                <div class="bg-<?php echo e($notif->getTypeColorClass()); ?> bg-opacity-10 rounded p-2">
                                    <i class="bi <?php echo e($notif->getIconClass()); ?> text-<?php echo e($notif->getTypeColorClass()); ?>"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1 small fw-bold <?php echo e(!$notif->is_read ? 'text-primary' : ''); ?>">
                                    <?php echo e($notif->judul); ?>

                                    <?php if(!$notif->is_read): ?>
                                        <span class="badge bg-primary ms-1">Baru</span>
                                    <?php endif; ?>
                                </h6>
                                <p class="small text-muted mb-1"><?php echo e(Str::limit($notif->pesan, 60)); ?></p>
                                <small class="text-muted"><?php echo e($notif->created_at->diffForHumans()); ?></small>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-4">
                        <i class="bi bi-bell-slash text-muted" style="font-size: 2rem;"></i>
                        <p class="text-muted small mt-2 mb-0">Tidak ada notifikasi</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Upcoming Bookings -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-range me-2"></i>Booking Mendatang</span>
                <a href="<?php echo e(route('guru.bookings')); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Siswa</th>
                                <th>Jenis Masalah</th>
                                <th>Prioritas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $upcomingBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($booking->tanggal_booking->format('d/m/Y')); ?></td>
                                    <td><?php echo e(substr($booking->waktu_mulai, 0, 5)); ?></td>
                                    <td>
                                        <strong><?php echo e($booking->siswa->nama_lengkap); ?></strong><br>
                                        <small class="text-muted"><?php echo e($booking->siswa->kelas); ?></small>
                                    </td>
                                    <td><span class="badge bg-secondary"><?php echo e(ucfirst($booking->jenis_masalah)); ?></span></td>
                                    <td><span class="badge bg-<?php echo e($booking->getPriorityBadgeClass()); ?>"><?php echo e(ucfirst($booking->tingkat_prioritas)); ?></span></td>
                                    <td><span class="badge bg-<?php echo e($booking->getStatusBadgeClass()); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
                                    <td>
                                        <a href="<?php echo e(route('guru.bookings.detail', $booking->booking_id)); ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-3">
                                        <span class="text-muted">Tidak ada booking mendatang</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="<?php echo e(route('guru.jadwal.create')); ?>" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo e(route('guru.bookings', ['status' => 'pending'])); ?>" class="btn btn-warning w-100 mb-2">
                            <i class="bi bi-hourglass-split me-2"></i>Booking Pending
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo e(route('guru.riwayat')); ?>" class="btn btn-info w-100 mb-2">
                            <i class="bi bi-clock-history me-2"></i>Riwayat Konseling
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="<?php echo e(route('guru.students')); ?>" class="btn btn-success w-100 mb-2">
                            <i class="bi bi-people me-2"></i>Data Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/guru/dashboard.blade.php ENDPATH**/ ?>