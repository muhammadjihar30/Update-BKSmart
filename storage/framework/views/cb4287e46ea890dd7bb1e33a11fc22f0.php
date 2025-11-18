

<?php $__env->startSection('title', 'Booking Masuk'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('guru.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('guru.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="<?php echo e(route('guru.bookings')); ?>" class="nav-link active"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="<?php echo e(route('guru.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('guru.students')); ?>" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="<?php echo e(route('guru.profile')); ?>" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-bookmark me-2"></i>Booking Masuk</h2>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('guru.bookings')); ?>" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo e($status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                    <option value="confirmed" <?php echo e($status == 'confirmed' ? 'selected' : ''); ?>>Confirmed</option>
                    <option value="completed" <?php echo e($status == 'completed' ? 'selected' : ''); ?>>Completed</option>
                    <option value="cancelled" <?php echo e($status == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                </select>
            </div>
            
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="<?php echo e($date); ?>">
            </div>
            
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bookings List -->
<div class="card">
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
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($booking->tanggal_booking->format('d/m/Y')); ?></td>
                            <td><?php echo e(substr($booking->waktu_mulai, 0, 5)); ?></td>
                            <td>
                                <strong><?php echo e($booking->siswa->nama_lengkap); ?></strong><br>
                                <small class="text-muted"><?php echo e($booking->siswa->kelas); ?> - <?php echo e($booking->siswa->nis); ?></small>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo e(ucfirst($booking->jenis_masalah)); ?></span></td>
                            <td><span class="badge bg-<?php echo e($booking->getPriorityBadgeClass()); ?>"><?php echo e(ucfirst($booking->tingkat_prioritas)); ?></span></td>
                            <td><span class="badge bg-<?php echo e($booking->getStatusBadgeClass()); ?>"><?php echo e(ucfirst($booking->status)); ?></span></td>
                            <td>
                                <a href="<?php echo e(route('guru.bookings.detail', $booking->booking_id)); ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Tidak ada booking</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($bookings->hasPages()): ?>
            <div class="mt-3">
                <?php echo e($bookings->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/guru/bookings.blade.php ENDPATH**/ ?>