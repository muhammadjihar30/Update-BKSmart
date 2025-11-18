

<?php $__env->startSection('title', 'Kelola User'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('admin.users')); ?>" class="nav-link active"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="<?php echo e(route('admin.settings')); ?>" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Kelola User</h2>
    <form method="GET" class="d-flex" style="gap: 8px;">
        <input type="text" class="form-control form-control-sm" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama/email/telepon">
        <select class="form-select form-select-sm" name="role">
            <option value="">Semua Role</option>
            <option value="siswa" <?php echo e(request('role')=='siswa'?'selected':''); ?>>Siswa</option>
            <option value="guru_bk" <?php echo e(request('role')=='guru_bk'?'selected':''); ?>>Guru BK</option>
            <option value="admin" <?php echo e(request('role')=='admin'?'selected':''); ?>>Admin</option>
        </select>
        <select class="form-select form-select-sm" name="status">
            <option value="">Semua Status</option>
            <option value="active" <?php echo e(request('status')=='active'?'selected':''); ?>>Aktif</option>
            <option value="inactive" <?php echo e(request('status')=='inactive'?'selected':''); ?>>Nonaktif</option>
        </select>
        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($users->firstItem() + $i); ?></td>
                    <td><?php echo e($user->username); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td><span class="badge bg-secondary text-uppercase"><?php echo e($user->role); ?></span></td>
                    <td>
                        <?php if($user->is_active): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                    <td>
                        <?php if(auth()->id() !== $user->user_id): ?>
                        <form method="POST" action="<?php echo e(route('admin.users.toggle', $user)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-sm <?php echo e($user->is_active ? 'btn-outline-danger' : 'btn-outline-success'); ?>" type="submit">
                                <i class="bi <?php echo e($user->is_active ? 'bi-x-circle' : 'bi-check-circle'); ?> me-1"></i>
                                <?php echo e($user->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                            </button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada data</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        <?php echo e($users->onEachSide(1)->links('pagination::bootstrap-5')); ?>

    </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/admin/users.blade.php ENDPATH**/ ?>