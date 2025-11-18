

<?php $__env->startSection('title', 'Kelola Jadwal'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('guru.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('guru.jadwal')); ?>" class="nav-link active"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="<?php echo e(route('guru.bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="<?php echo e(route('guru.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('guru.students')); ?>" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="<?php echo e(route('guru.profile')); ?>" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-calendar-check me-2"></i>Kelola Jadwal Konseling</h2>
    <a href="<?php echo e(route('guru.jadwal.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal Baru
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $jadwalList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <strong><?php echo e($jadwal->tanggal->format('d/m/Y')); ?></strong><br>
                                <small class="text-muted"><?php echo e($jadwal->tanggal->format('l')); ?></small>
                            </td>
                            <td>
                                <?php echo e(substr($jadwal->waktu_mulai, 0, 5)); ?> - <?php echo e(substr($jadwal->waktu_selesai, 0, 5)); ?>

                            </td>
                            <td>
                                <span class="badge bg-<?php echo e($jadwal->tipe_konseling == 'online' ? 'info' : 'primary'); ?>">
                                    <?php echo e(ucfirst($jadwal->tipe_konseling)); ?>

                                </span>
                            </td>
                            <td><?php echo e($jadwal->lokasi ?? '-'); ?></td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar <?php echo e($jadwal->isFull() ? 'bg-danger' : 'bg-success'); ?>" 
                                         role="progressbar" 
                                         style="width: <?php echo e(($jadwal->terisi / $jadwal->kuota) * 100); ?>%">
                                        <?php echo e($jadwal->terisi); ?>/<?php echo e($jadwal->kuota); ?>

                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if($jadwal->is_active): ?>
                                    <?php if($jadwal->isPast()): ?>
                                        <span class="badge bg-secondary">Selesai</span>
                                    <?php elseif($jadwal->isFull()): ?>
                                        <span class="badge bg-danger">Penuh</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Tersedia</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('guru.jadwal.edit', $jadwal->jadwal_id)); ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if($jadwal->terisi == 0): ?>
                                        <form action="<?php echo e(route('guru.jadwal.delete', $jadwal->jadwal_id)); ?>" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada jadwal yang dibuat</p>
                                <a href="<?php echo e(route('guru.jadwal.create')); ?>" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal Pertama
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($jadwalList->hasPages()): ?>
            <div class="mt-3">
                <?php echo e($jadwalList->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/guru/jadwal.blade.php ENDPATH**/ ?>