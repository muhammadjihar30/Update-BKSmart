

<?php $__env->startSection('title', 'Pengaturan Sistem'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('admin.users')); ?>" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="<?php echo e(route('admin.settings')); ?>" class="nav-link active"><i class="bi bi-gear"></i> Pengaturan</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Pengaturan Sistem</h2>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>Halaman pengaturan ini masih stub. Silakan tentukan pengaturan apa saja yang ingin dikelola (contoh: notifikasi, jam layanan, dsb.).
    
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Informasi Sistem</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Nama Aplikasi</label>
                    <input type="text" class="form-control" value="BK Konseling" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Versi</label>
                    <input type="text" class="form-control" value="1.0" disabled>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/admin/settings.blade.php ENDPATH**/ ?>