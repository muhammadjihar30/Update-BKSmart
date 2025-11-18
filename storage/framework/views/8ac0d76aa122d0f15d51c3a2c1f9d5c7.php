<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Siswa - BK Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .register-card {
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card register-card">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size: 3rem;"></i>
                            <h3 class="fw-bold mt-3">Registrasi Siswa</h3>
                            <p class="text-muted">Daftar untuk menggunakan layanan konseling</p>
                        </div>
                        
                        <?php if($errors->any()): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="<?php echo e(route('register')); ?>">
                            <?php echo csrf_field(); ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control" value="<?php echo e(old('username')); ?>" required>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" 
                                           pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}" 
                                           title="Masukkan email yang valid seperti: contoh@email.com" required>
                                    <?php $__errorArgs = ['email'];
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
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" 
                                           minlength="6" 
                                           title="Password minimal 6 karakter dan harus mengandung minimal 2 huruf"
                                           required>
                                    <small class="form-text text-muted">Minimal 6 karakter, harus mengandung huruf dan angka</small>
                                    <?php $__errorArgs = ['password'];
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
                                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            <h5 class="mb-3">Data Siswa</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIS <span class="text-danger">*</span></label>
                                    <input type="tel" name="nis" class="form-control" value="<?php echo e(old('nis')); ?>" 
                                           pattern="[0-9]*" inputmode="numeric" 
                                           onkeypress="return isNumberKey(event)" 
                                           onpaste="return false" 
                                           placeholder="Masukkan NIS (angka saja)" required>
                                    <?php $__errorArgs = ['nis'];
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
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_lengkap" class="form-control" value="<?php echo e(old('nama_lengkap')); ?>" 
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
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                    <select name="kelas" class="form-select" required>
                                        <option value="">Pilih Kelas...</option>
                                        <option value="10" <?php echo e(old('kelas') == '10' ? 'selected' : ''); ?>>10</option>
                                        <option value="11" <?php echo e(old('kelas') == '11' ? 'selected' : ''); ?>>11</option>
                                        <option value="12" <?php echo e(old('kelas') == '12' ? 'selected' : ''); ?>>12</option>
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
                                    <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="">Pilih...</option>
                                        <option value="L" <?php echo e(old('jenis_kelamin') == 'L' ? 'selected' : ''); ?>>Laki-laki</option>
                                        <option value="P" <?php echo e(old('jenis_kelamin') == 'P' ? 'selected' : ''); ?>>Perempuan</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">No. HP</label>
                                    <input type="tel" name="phone_number" class="form-control" value="<?php echo e(old('phone_number')); ?>" 
                                           pattern="[0-9]*" inputmode="numeric" 
                                           onkeypress="return isNumberKey(event)" 
                                           onpaste="return false" 
                                           placeholder="08xxxxxxxxxx">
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
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="agreement" required>
                                <label class="form-check-label" for="agreement">
                                    Saya setuju dengan <a href="#" class="text-primary">syarat dan ketentuan</a> yang berlaku
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-person-plus me-2"></i>Daftar
                            </button>
                            
                            <div class="text-center">
                                <p class="text-muted mb-0">Sudah punya akun? 
                                    <a href="<?php echo e(route('login')); ?>" class="text-primary fw-bold">Login di sini</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function untuk memvalidasi input hanya angka
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            
            // Allow: backspace, delete, tab, escape, enter
            if (charCode == 8 || charCode == 9 || charCode == 27 || charCode == 13 || 
                (charCode == 65 && evt.ctrlKey === true) || // Allow Ctrl+A
                (charCode >= 35 && charCode <= 40)) { // Allow home, end, left, right, down, up
                return true;
            }
            
            // Ensure that it is a number and stop the keypress
            if ((charCode < 48 || charCode > 57)) {
                evt.preventDefault();
                return false;
            }
            
            return true;
        }

        // Function untuk memvalidasi input hanya huruf
        function isLetterKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            
            // Allow: backspace, delete, tab, escape, enter, space
            if (charCode == 8 || charCode == 9 || charCode == 27 || charCode == 13 || charCode == 32 ||
                (charCode == 65 && evt.ctrlKey === true) || // Allow Ctrl+A
                (charCode >= 35 && charCode <= 40)) { // Allow home, end, left, right, down, up
                return true;
            }
            
            // Ensure that it is a letter (a-z, A-Z)
            if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122)) {
                evt.preventDefault();
                return false;
            }
            
            return true;
        }

        // Validasi Form
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const usernameInput = document.querySelector('input[name="username"]');
            const emailInput = document.querySelector('input[name="email"]');
            const passwordInput = document.querySelector('input[name="password"]');
            const passwordConfirmationInput = document.querySelector('input[name="password_confirmation"]');
            const nisInput = document.querySelector('input[name="nis"]');
            const namaLengkapInput = document.querySelector('input[name="nama_lengkap"]');
            const phoneInput = document.querySelector('input[name="phone_number"]');
            const kelasSelect = document.querySelector('select[name="kelas"]');
            const jenisKelaminSelect = document.querySelector('select[name="jenis_kelamin"]');
            const agreementCheckbox = document.querySelector('#agreement');

            // Validasi Username
            usernameInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !/^[a-zA-Z0-9_]+$/.test(value)) {
                    showError(this, 'Username hanya boleh berisi huruf, angka, dan underscore');
                } else {
                    clearError(this);
                }
            });

            // Validasi Email
            emailInput.addEventListener('blur', function() {
                const value = this.value.trim();
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (value && !emailRegex.test(value)) {
                    showError(this, 'Format email tidak valid');
                } else {
                    clearError(this);
                }
            });

            // Validasi Password
            passwordInput.addEventListener('input', function() {
                const value = this.value;
                if (value.length > 0 && value.length < 6) {
                    showError(this, 'Password minimal 6 karakter');
                } else if (value.length >= 6 && (value.match(/[a-zA-Z]/g) || []).length < 2) {
                    showError(this, 'Password harus mengandung minimal 2 huruf (tidak boleh hanya angka)');
                } else {
                    clearError(this);
                }
                // Validasi ulang konfirmasi password
                if (passwordConfirmationInput.value) {
                    validatePasswordConfirmation();
                }
            });

            // Validasi Konfirmasi Password
            passwordConfirmationInput.addEventListener('blur', validatePasswordConfirmation);

            function validatePasswordConfirmation() {
                if (passwordConfirmationInput.value !== passwordInput.value) {
                    showError(passwordConfirmationInput, 'Konfirmasi password tidak cocok');
                } else {
                    clearError(passwordConfirmationInput);
                }
            }

            // Validasi NIS
            nisInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !/^[0-9]+$/.test(value)) {
                    showError(this, 'NIS hanya boleh berisi angka');
                } else {
                    clearError(this);
                }
            });

            // Validasi Nama Lengkap
            namaLengkapInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !/^[a-zA-Z\s]+$/.test(value)) {
                    showError(this, 'Nama lengkap hanya boleh berisi huruf dan spasi');
                } else {
                    clearError(this);
                }
            });

            // Validasi Phone Number
            phoneInput.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !/^08[0-9]{8,11}$/.test(value)) {
                    showError(this, 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit');
                } else {
                    clearError(this);
                }
            });

            phoneInput.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedText = (e.clipboardData || window.clipboardData).getData('text');
                const numericOnly = pastedText.replace(/[^0-9]/g, '');
                this.value = numericOnly;
            });

            phoneInput.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Validasi sebelum submit
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const errors = [];

                // Validasi Username
                if (!usernameInput.value.trim()) {
                    showError(usernameInput, 'Username wajib diisi');
                    isValid = false;
                } else if (!/^[a-zA-Z0-9_]+$/.test(usernameInput.value.trim())) {
                    showError(usernameInput, 'Username hanya boleh berisi huruf, angka, dan underscore');
                    isValid = false;
                }

                // Validasi Email
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!emailInput.value.trim()) {
                    showError(emailInput, 'Email wajib diisi');
                    isValid = false;
                } else if (!emailRegex.test(emailInput.value.trim())) {
                    showError(emailInput, 'Format email tidak valid');
                    isValid = false;
                }

                // Validasi Password
                if (!passwordInput.value) {
                    showError(passwordInput, 'Password wajib diisi');
                    isValid = false;
                } else if (passwordInput.value.length < 6) {
                    showError(passwordInput, 'Password minimal 6 karakter');
                    isValid = false;
                } else if ((passwordInput.value.match(/[a-zA-Z]/g) || []).length < 2) {
                    showError(passwordInput, 'Password harus mengandung minimal 2 huruf (tidak boleh hanya angka)');
                    isValid = false;
                }

                // Validasi Konfirmasi Password
                if (!passwordConfirmationInput.value) {
                    showError(passwordConfirmationInput, 'Konfirmasi password wajib diisi');
                    isValid = false;
                } else if (passwordConfirmationInput.value !== passwordInput.value) {
                    showError(passwordConfirmationInput, 'Konfirmasi password tidak cocok');
                    isValid = false;
                }

                // Validasi NIS
                if (!nisInput.value.trim()) {
                    showError(nisInput, 'NIS wajib diisi');
                    isValid = false;
                } else if (!/^[0-9]+$/.test(nisInput.value.trim())) {
                    showError(nisInput, 'NIS hanya boleh berisi angka');
                    isValid = false;
                }

                // Validasi Nama Lengkap
                if (!namaLengkapInput.value.trim()) {
                    showError(namaLengkapInput, 'Nama lengkap wajib diisi');
                    isValid = false;
                } else if (!/^[a-zA-Z\s]+$/.test(namaLengkapInput.value.trim())) {
                    showError(namaLengkapInput, 'Nama lengkap hanya boleh berisi huruf dan spasi');
                    isValid = false;
                }

                // Validasi Kelas
                if (!kelasSelect.value) {
                    showError(kelasSelect, 'Kelas wajib dipilih');
                    isValid = false;
                }

                // Validasi Jenis Kelamin
                if (!jenisKelaminSelect.value) {
                    showError(jenisKelaminSelect, 'Jenis kelamin wajib dipilih');
                    isValid = false;
                }

                // Validasi Phone Number (optional)
                if (phoneInput.value.trim() && !/^08[0-9]{8,11}$/.test(phoneInput.value.trim())) {
                    showError(phoneInput, 'Nomor HP harus berawalan 08 dan terdiri dari 10-13 digit');
                    isValid = false;
                }

                // Validasi Agreement
                if (!agreementCheckbox.checked) {
                    alert('Anda harus menyetujui syarat dan ketentuan');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    return false;
                }
            });

            // Helper functions
            function showError(input, message) {
                clearError(input);
                input.classList.add('is-invalid');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = message;
                
                // For select elements, append after the select
                if (input.tagName === 'SELECT') {
                    input.parentNode.appendChild(errorDiv);
                } else {
                    input.parentNode.appendChild(errorDiv);
                }
            }

            function clearError(input) {
                input.classList.remove('is-invalid');
                const parent = input.parentNode;
                const errorDiv = parent.querySelector('.invalid-feedback');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
        });
    </script>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\bk\resources\views/auth/register.blade.php ENDPATH**/ ?>