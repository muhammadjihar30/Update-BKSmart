

<?php $__env->startSection('title', 'Profile Siswa'); ?>

<?php $__env->startSection('sidebar'); ?>
    <li><a href="<?php echo e(route('siswa.dashboard')); ?>" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="<?php echo e(route('siswa.jadwal')); ?>" class="nav-link"><i class="bi bi-calendar-check"></i> Jadwal Konseling</a></li>
    <li><a href="<?php echo e(route('siswa.my-bookings')); ?>" class="nav-link"><i class="bi bi-bookmark"></i> Booking Saya</a></li>
    <li><a href="<?php echo e(route('siswa.riwayat')); ?>" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat Konseling</a></li>
    <li><a href="<?php echo e(route('siswa.profile')); ?>" class="nav-link active"><i class="bi bi-person"></i> Profile</a></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-person-circle text-primary" style="font-size: 6rem;"></i>
                </div>
                <h4 class="fw-bold"><?php echo e($siswa->nama_lengkap); ?></h4>
                <p class="text-muted"><?php echo e(Auth::user()->email); ?></p>
                <div class="mt-3">
                    <span class="badge bg-primary"><?php echo e($siswa->kelas); ?></span>
                    <?php if($siswa->jurusan): ?>
                        <span class="badge bg-secondary"><?php echo e($siswa->jurusan); ?></span>
                    <?php endif; ?>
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
                <form method="POST" action="<?php echo e(route('siswa.profile.update')); ?>" id="profileForm">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">NIS</label>
                            <input type="tel" class="form-control" value="<?php echo e($siswa->nis); ?>" disabled 
                                   pattern="[0-9]*" inputmode="numeric">
                            <small class="form-text text-muted">NIS tidak dapat diubah</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo e(old('nama_lengkap', $siswa->nama_lengkap)); ?>" 
                                   pattern="[a-zA-Z\s.']+" 
                                   title="Nama lengkap hanya boleh berisi huruf, spasi, titik, dan apostrof"
                                   required>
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
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" class="form-select" required>
                                <option value="">Pilih Kelas...</option>
                                <option value="10" <?php echo e(old('kelas', $siswa->kelas) == '10' ? 'selected' : ''); ?>>10</option>
                                <option value="11" <?php echo e(old('kelas', $siswa->kelas) == '11' ? 'selected' : ''); ?>>11</option>
                                <option value="12" <?php echo e(old('kelas', $siswa->kelas) == '12' ? 'selected' : ''); ?>>12</option>
                            </select>
                            <?php $__errorArgs = ['kelas'];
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
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="<?php echo e(old('jurusan', $siswa->jurusan ?? '')); ?>" placeholder="Contoh: Teknik Informatika">
                            <?php $__errorArgs = ['jurusan'];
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
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="<?php echo e(old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '')); ?>">
                            <?php $__errorArgs = ['tanggal_lahir'];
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
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" placeholder="Masukkan alamat lengkap..."><?php echo e(old('alamat', $siswa->alamat ?? '')); ?></textarea>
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
                            <label class="form-label">Nama Wali</label>
                            <input type="text" name="nama_wali" class="form-control" value="<?php echo e(old('nama_wali', $siswa->nama_wali ?? '')); ?>" 
                                   pattern="[a-zA-Z\s.']*" 
                                   title="Nama wali hanya boleh berisi huruf, spasi, titik, dan apostrof"
                                   placeholder="Nama wali murid">
                            <?php $__errorArgs = ['nama_wali'];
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
                            <label class="form-label">Telepon Wali</label>
                            <input type="tel" name="telepon_wali" class="form-control" value="<?php echo e(old('telepon_wali', $siswa->telepon_wali ?? '')); ?>"
                                   pattern="[0-9]*" inputmode="numeric" 
                                   onkeypress="return isNumberKey(event)" 
                                   onpaste="return false" 
                                   placeholder="08xxxxxxxxxx">
                            <?php $__errorArgs = ['telepon_wali'];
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
                        <label class="form-label">No. HP Pribadi</label>
                        <input type="tel" name="phone_number" class="form-control" value="<?php echo e(old('phone_number', Auth::user()->phone_number ?? '')); ?>"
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



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bk\resources\views/siswa/profile.blade.php ENDPATH**/ ?>