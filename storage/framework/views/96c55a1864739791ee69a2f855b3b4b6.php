

<?php $__env->startSection('title', 'Data Siswa'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('guru.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('guru.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="<?php echo e(route('guru.bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="<?php echo e(route('guru.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('guru.students')); ?>" class="nav-link active"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="<?php echo e(route('guru.profile')); ?>" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-people me-2"></i>Data Siswa</h2>
</div>

<div class="row">
    <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="bi bi-person-circle text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="card-title text-center"><?php echo e($siswa->nama_lengkap); ?></h5>
                    <div class="text-center mb-3">
                        <span class="badge bg-primary"><?php echo e($siswa->kelas); ?></span>
                        <?php if($siswa->jurusan): ?>
                            <span class="badge bg-secondary"><?php echo e($siswa->jurusan); ?></span>
                        <?php endif; ?>
                    </div>
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><strong>NIS:</strong></td>
                            <td><?php echo e($siswa->nis); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Gender:</strong></td>
                            <td><?php echo e($siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan'); ?></td>
                        </tr>
                    </table>
                    <div class="d-grid">
                        <a href="<?php echo e(route('guru.students.detail', $siswa->siswa_id)); ?>" class="btn btn-primary">
                            <i class="bi bi-eye me-2"></i>Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">Belum Ada Data Siswa</h5>
                    <p class="text-muted">Siswa akan muncul di sini setelah melakukan booking konseling dengan Anda</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/guru/students.blade.php ENDPATH**/ ?>