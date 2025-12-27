/**
 * Phone Number, NIS, Email & Name Validation Script
 * Memvalidasi input nomor HP, NIS, email, dan nama lengkap
 */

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
        showPhoneError('Hanya boleh input angka!');
        return false;
    }
    
    return true;
}

// Function untuk menampilkan pesan error
function showPhoneError(message) {
    // Hapus pesan error sebelumnya
    const existingError = document.querySelector('.phone-error-message');
    if (existingError) {
        existingError.remove();
    }
    
    // Buat elemen error baru
    const errorDiv = document.createElement('div');
    errorDiv.className = 'phone-error-message text-danger small mt-1';
    errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>' + message;
    
    // Tambahkan ke parent input
    const activeElement = document.activeElement;
    if (activeElement && activeElement.type === 'tel') {
        activeElement.parentNode.appendChild(errorDiv);
        
        // Hapus pesan error setelah 3 detik
        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.remove();
            }
        }, 3000);
    }
}

// Function untuk validasi format nomor HP Indonesia
function validatePhoneNumber(phoneNumber) {
    // Hapus semua karakter non-numeric
    const cleanNumber = phoneNumber.replace(/[^0-9]/g, '');
    
    // Validasi panjang (10-13 digit)
    if (cleanNumber.length < 10 || cleanNumber.length > 13) {
        return { valid: false, message: 'Nomor HP harus 10-13 digit' };
    }
    
    // Validasi awalan 08
    if (!cleanNumber.startsWith('08')) {
        return { valid: false, message: 'Nomor HP harus berawalan 08' };
    }
    
    return { valid: true, message: '' };
}

// Function untuk validasi NIS
function validateNIS(nis) {
    // Hapus semua karakter non-numeric
    const cleanNIS = nis.replace(/[^0-9]/g, '');
    
    // Validasi panjang (minimal 1 digit, maksimal 20 digit)
    if (cleanNIS.length < 1) {
        return { valid: false, message: 'NIS tidak boleh kosong' };
    }
    
    if (cleanNIS.length > 20) {
        return { valid: false, message: 'NIS maksimal 20 digit' };
    }
    
    return { valid: true, message: '' };
}

// Function untuk validasi email
function validateEmail(email) {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    if (!email) {
        return { valid: false, message: 'Email tidak boleh kosong' };
    }
    
    if (!emailRegex.test(email)) {
        return { valid: false, message: 'Format email tidak valid. Gunakan format seperti: contoh@email.com' };
    }
    
    // Validasi karakter yang tidak diizinkan
    const invalidChars = /[<>{}[\]\\|`~!#$%^&*()+=;:'"?,]/;
    if (invalidChars.test(email)) {
        return { valid: false, message: 'Email mengandung karakter yang tidak diizinkan' };
    }
    
    return { valid: true, message: '' };
}

// Function untuk validasi nama lengkap
function validateName(name) {
    const nameRegex = /^[a-zA-Z\s]+$/;
    
    if (!name) {
        return { valid: false, message: 'Nama lengkap tidak boleh kosong' };
    }
    
    if (!nameRegex.test(name)) {
        return { valid: false, message: 'Nama lengkap hanya boleh berisi huruf dan spasi' };
    }
    
    // Validasi panjang minimal
    if (name.trim().length < 2) {
        return { valid: false, message: 'Nama lengkap minimal 2 karakter' };
    }
    
    // Validasi tidak boleh hanya spasi
    if (name.trim().length === 0) {
        return { valid: false, message: 'Nama lengkap tidak boleh hanya berisi spasi' };
    }
    
    return { valid: true, message: '' };
}

// Function untuk memblokir input selain huruf dan spasi
function isLetterKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    
    // Allow: backspace, delete, tab, escape, enter
    if (charCode == 8 || charCode == 9 || charCode == 27 || charCode == 13 || 
        (charCode == 65 && evt.ctrlKey === true) || // Allow Ctrl+A
        (charCode >= 35 && charCode <= 40)) { // Allow home, end, left, right, down, up
        return true;
    }
    
    // Allow space (32)
    if (charCode == 32) {
        return true;
    }
    
    // Allow letters (A-Z, a-z)
    if ((charCode >= 65 && charCode <= 90) || (charCode >= 97 && charCode <= 122)) {
        return true;
    }
    
    // Block everything else
    evt.preventDefault();
    showPhoneError('Nama lengkap hanya boleh berisi huruf dan spasi!');
    return false;
}

// Function untuk memblokir paste yang mengandung huruf/simbol
document.addEventListener('DOMContentLoaded', function() {
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    const nisInputs = document.querySelectorAll('input[name="nis"]');
    const emailInputs = document.querySelectorAll('input[type="email"]');
    const nameInputs = document.querySelectorAll('input[name="nama_lengkap"]');
    
    phoneInputs.forEach(function(phoneInput) {
        phoneInput.addEventListener('paste', function(e) {
            e.preventDefault();
            
            // Get pasted text
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            
            // Remove all non-numeric characters
            const numericOnly = pastedText.replace(/[^0-9]/g, '');
            
            // Set the cleaned value
            this.value = numericOnly;
            
            // Validasi format
            const validation = validatePhoneNumber(numericOnly);
            if (!validation.valid) {
                showPhoneError(validation.message);
            }
        });

        // Function untuk memblokir input selain angka secara real-time
        phoneInput.addEventListener('input', function(e) {
            // Remove any non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Validasi format jika sudah ada input
            if (this.value.length > 0) {
                const validation = validatePhoneNumber(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                } else {
                    // Hapus pesan error jika valid
                    const existingError = this.parentNode.querySelector('.phone-error-message');
                    if (existingError) {
                        existingError.remove();
                    }
                }
            }
        });

        // Validasi saat kehilangan fokus
        phoneInput.addEventListener('blur', function(e) {
            if (this.value.length > 0) {
                const validation = validatePhoneNumber(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                }
            }
        });

        // Validasi saat form submit - skip untuk form profile, biarkan server validasi
        const form = phoneInput.closest('form');
        if (form && !form.id.includes('profileForm')) {
            // Hanya validasi untuk form selain profile form
            form.addEventListener('submit', function(e) {
                // Skip validation jika field kosong (nullable)
                if (phoneInput.value.trim() === '') {
                    return true;
                }
                const validation = validatePhoneNumber(phoneInput.value);
                if (!validation.valid) {
                    e.preventDefault();
                    showPhoneError(validation.message);
                    phoneInput.focus();
                    return false;
                }
            });
        }
        // Untuk form profile, tidak ada preventDefault - biarkan server-side validation
    });

    // Validasi untuk input NIS
    nisInputs.forEach(function(nisInput) {
        nisInput.addEventListener('paste', function(e) {
            e.preventDefault();
            
            // Get pasted text
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            
            // Remove all non-numeric characters
            const numericOnly = pastedText.replace(/[^0-9]/g, '');
            
            // Set the cleaned value
            this.value = numericOnly;
            
            // Validasi format
            const validation = validateNIS(numericOnly);
            if (!validation.valid) {
                showPhoneError(validation.message);
            }
        });

        // Function untuk memblokir input selain angka secara real-time
        nisInput.addEventListener('input', function(e) {
            // Remove any non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Validasi format jika sudah ada input
            if (this.value.length > 0) {
                const validation = validateNIS(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                } else {
                    // Hapus pesan error jika valid
                    const existingError = this.parentNode.querySelector('.phone-error-message');
                    if (existingError) {
                        existingError.remove();
                    }
                }
            }
        });

        // Validasi saat kehilangan fokus
        nisInput.addEventListener('blur', function(e) {
            if (this.value.length > 0) {
                const validation = validateNIS(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                }
            }
        });

        // Validasi saat form submit
        const form = nisInput.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const validation = validateNIS(nisInput.value);
                if (!validation.valid) {
                    e.preventDefault();
                    showPhoneError(validation.message);
                    nisInput.focus();
                    return false;
                }
            });
        }
    });

    // Validasi untuk input Email
    emailInputs.forEach(function(emailInput) {
        // Validasi saat kehilangan fokus
        emailInput.addEventListener('blur', function(e) {
            if (this.value.length > 0) {
                const validation = validateEmail(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                } else {
                    // Hapus pesan error jika valid
                    const existingError = this.parentNode.querySelector('.phone-error-message');
                    if (existingError) {
                        existingError.remove();
                    }
                }
            }
        });

        // Validasi saat form submit
        const form = emailInput.closest('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const validation = validateEmail(emailInput.value);
                if (!validation.valid) {
                    e.preventDefault();
                    showPhoneError(validation.message);
                    emailInput.focus();
                    return false;
                }
            });
        }

        // Validasi real-time saat mengetik
        emailInput.addEventListener('input', function(e) {
            // Hapus pesan error sebelumnya
            const existingError = this.parentNode.querySelector('.phone-error-message');
            if (existingError) {
                existingError.remove();
            }
            
            // Validasi jika sudah ada input
            if (this.value.length > 0) {
                const validation = validateEmail(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                }
            }
        });
    });

    // Validasi untuk input Nama Lengkap
    nameInputs.forEach(function(nameInput) {
        // Validasi saat kehilangan fokus
        nameInput.addEventListener('blur', function(e) {
            if (this.value.length > 0) {
                const validation = validateName(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                } else {
                    // Hapus pesan error jika valid
                    const existingError = this.parentNode.querySelector('.phone-error-message');
                    if (existingError) {
                        existingError.remove();
                    }
                }
            }
        });

        // Validasi saat form submit - skip untuk form profile
        const form = nameInput.closest('form');
        if (form && !form.id.includes('profileForm')) {
            // Hanya validasi untuk form selain profile form
            form.addEventListener('submit', function(e) {
                const validation = validateName(nameInput.value);
                if (!validation.valid) {
                    e.preventDefault();
                    showPhoneError(validation.message);
                    nameInput.focus();
                    return false;
                }
            });
        }
        // Untuk form profile, tidak ada preventDefault - biarkan server-side validation

        // Validasi real-time saat mengetik
        nameInput.addEventListener('input', function(e) {
            // Hapus pesan error sebelumnya
            const existingError = this.parentNode.querySelector('.phone-error-message');
            if (existingError) {
                existingError.remove();
            }
            
            // Validasi jika sudah ada input
            if (this.value.length > 0) {
                const validation = validateName(this.value);
                if (!validation.valid) {
                    showPhoneError(validation.message);
                }
            }
        });
    });
});

// Function untuk format nomor HP Indonesia (opsional)
function formatPhoneNumber(input) {
    let value = input.value.replace(/\D/g, '');
    
    // Format untuk nomor Indonesia (08xx-xxxx-xxxx)
    if (value.length >= 4) {
        value = value.replace(/(\d{4})(\d{4})(\d{4})/, '$1-$2-$3');
    } else if (value.length >= 8) {
        value = value.replace(/(\d{4})(\d{4})/, '$1-$2');
    }
    
    input.value = value;
}
