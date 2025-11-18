

<?php $__env->startSection('title', 'Profile Guru BK'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('guru.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('guru.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Kelola Jadwal</a></li>
    <li><a href="<?php echo e(route('guru.bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Masuk</a></li>
    <li><a href="<?php echo e(route('guru.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('guru.students')); ?>" class="nav-link"><i class="bi bi-people"></i> Data Siswa</a></li>
    <li><a href="<?php echo e(route('guru.profile')); ?>" class="nav-link active"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                </div>
                <h4 class="fw-bold"><?php echo e($guru->nama_lengkap); ?></h4>
                <p class="text-muted"><?php echo e(Auth::user()->email); ?></p>
                <div class="mt-3">
                    <span class="badge bg-primary">Guru BK</span>
                    <?php if($guru->spesialisasi): ?>
                        <span class="badge bg-secondary mt-2 d-block"><?php echo e($guru->spesialisasi); ?></span>
                    <?php endif; ?>
                </div>
                <div class="mt-3">
                    <span class="badge bg-<?php echo e($guru->is_available ? 'success' : 'secondary'); ?>">
                        <?php echo e($guru->is_available ? 'Tersedia' : 'Tidak Tersedia'); ?>

                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Profile</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('guru.profile.update')); ?>" id="profileForm">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" value="<?php echo e($guru->nip); ?>" disabled>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo e(old('nama_lengkap', $guru->nama_lengkap)); ?>" 
                                   pattern="[a-zA-Z\s]+" 
                                   title="Nama lengkap hanya boleh berisi huruf dan spasi"
                                   onkeypress="return isLetterKey(event)" required>
                            <?php $__errorArgs = ['nama_lengkap'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i><?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Spesialisasi</label>
                        <input type="text" name="spesialisasi" class="form-control" value="<?php echo e(old('spesialisasi', $guru->spesialisasi ?? '')); ?>" placeholder="Contoh: Konseling Akademik & Karir">
                        <?php $__errorArgs = ['spesialisasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" class="form-control" rows="3" placeholder="Ceritakan sedikit tentang Anda..."><?php echo e(old('bio', $guru->bio ?? '')); ?></textarea>
                        <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap..."><?php echo e(old('alamat', $guru->alamat ?? '')); ?></textarea>
                        <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-triangle me-1"></i><?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="tel" name="phone_number" class="form-control" value="<?php echo e(old('phone_number', Auth::user()->phone_number)); ?>"
                                   pattern="[0-9]*" inputmode="numeric" 
                                   onkeypress="return isNumberKey(event)" 
                                   onpaste="return false" 
                                   placeholder="08xxxxxxxxxx">
                            <small class="form-text text-muted">Untuk notifikasi WhatsApp</small>
                            <?php $__errorArgs = ['phone_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i><?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status Ketersediaan</label>
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_available" value="0">
                                <input class="form-check-input" type="checkbox" name="is_available" id="isAvailable" 
                                       value="1"
                                       <?php echo e(old('is_available', $guru->is_available) ? 'checked' : ''); ?>>
                                <label class="form-check-label" for="isAvailable">
                                    Saya tersedia untuk konseling
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/guru/profile.blade.php ENDPATH**/ ?>