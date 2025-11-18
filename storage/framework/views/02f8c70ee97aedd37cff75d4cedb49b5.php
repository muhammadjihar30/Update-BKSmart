

<?php $__env->startSection('title', 'Riwayat Konseling'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('siswa.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('siswa.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="<?php echo e(route('siswa.my-bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="<?php echo e(route('siswa.riwayat')); ?>" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('siswa.profile')); ?>" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Konseling</h2>
</div>

<div class="card">
    <div class="card-body">
        <?php $__empty_1 = true; $__currentLoopData = $riwayatList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="fw-bold mb-2">Konseling dengan <?php echo e($riwayat->guruBk->nama_lengkap); ?></h5>
                            
                            <div class="mb-2">
                                <i class="bi bi-calendar text-primary me-2"></i>
                                <strong><?php echo e($riwayat->tanggal_konseling->format('l, d F Y')); ?></strong>
                            </div>
                            
                            <div class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                Durasi: <?php echo e($riwayat->durasi_menit); ?> menit
                            </div>
                            
                            <div class="mb-2">
                                <span class="badge bg-secondary">
                                    <?php echo e(ucfirst($riwayat->booking->jenis_masalah)); ?>

                                </span>
                                <span class="badge bg-<?php echo e($riwayat->getKeberhasilanBadgeClass()); ?> ms-2">
                                    Tingkat Keberhasilan: <?php echo e($riwayat->getKeberhasilanText()); ?>

                                </span>
                            </div>
                            
                            <?php if($riwayat->hasil_konseling): ?>
                                <div class="mt-3">
                                    <h6 class="fw-bold">Hasil Konseling:</h6>
                                    <p class="text-muted"><?php echo e(Str::limit($riwayat->hasil_konseling, 200)); ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <?php if($riwayat->rekomendasi): ?>
                                <div class="mt-2">
                                    <h6 class="fw-bold">Rekomendasi:</h6>
                                    <p class="text-muted"><?php echo e(Str::limit($riwayat->rekomendasi, 200)); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4 text-end">
                            <a href="<?php echo e(route('siswa.riwayat.detail', $riwayat->riwayat_id)); ?>" class="btn btn-primary">
                                <i class="bi bi-eye me-2"></i>Lihat Detail
                            </a>
                            
                            <?php if($riwayat->perlu_rujukan): ?>
                                <div class="alert alert-warning mt-3 mb-0 small">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Perlu rujukan ke: <?php echo e($riwayat->rujukan_ke); ?>

                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-5">
                <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3">Belum Ada Riwayat Konseling</h5>
                <p class="text-muted">Anda belum memiliki riwayat konseling yang tercatat</p>
                <a href="<?php echo e(route('siswa.jadwal')); ?>" class="btn btn-primary">
                    <i class="bi bi-calendar-plus me-2"></i>Buat Booking Konseling
                </a>
            </div>
        <?php endif; ?>
        
        <?php if($riwayatList->hasPages()): ?>
            <div class="mt-4">
                <?php echo e($riwayatList->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/siswa/riwayat.blade.php ENDPATH**/ ?>