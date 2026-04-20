/**
 * SweetAlert2 Helper Functions
 * Menyediakan konfirmasi alert untuk berbagai aksi
 */

// Tunggu sampai Swal tersedia
function waitForSwal(callback, timeout = 5000) {
    const start = Date.now();
    const interval = setInterval(() => {
        if (typeof Swal !== 'undefined') {
            clearInterval(interval);
            callback();
        }
        if (Date.now() - start > timeout) {
            clearInterval(interval);
            console.error('SweetAlert2 tidak terdeteksi');
        }
    }, 100);
}

// Konfirmasi Delete
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus?', callback = null) {
    if (typeof Swal === 'undefined') {
        return confirm(message);
    }
    
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            if (callback) {
                callback();
            } else {
                return true;
            }
        }
        return false;
    });
}

// Konfirmasi Logout
function confirmLogout() {
    if (typeof Swal === 'undefined') {
        return confirm('Apakah Anda yakin ingin keluar?');
    }
    
    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Apakah Anda yakin ingin keluar dari sistem?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1E40AF',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.querySelector('form[action*="logout"]');
            if (form) {
                form.submit();
            }
        }
    });
    return false;
}

// Konfirmasi Edit
function confirmEdit(message = 'Simpan perubahan?') {
    if (typeof Swal === 'undefined') {
        return confirm(message);
    }
    
    return Swal.fire({
        title: 'Konfirmasi Perubahan',
        text: message,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#1E40AF',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
    }).then((result) => {
        return result.isConfirmed;
    });
}

// Konfirmasi Submit Form
function confirmSubmit(message = 'Lanjutkan aksi ini?') {
    if (typeof Swal === 'undefined') {
        return confirm(message);
    }
    
    return Swal.fire({
        title: 'Konfirmasi',
        text: message,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1E40AF',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
    }).then((result) => {
        return result.isConfirmed;
    });
}

// Konfirmasi Hapus dengan Callback
function confirmDeleteWithForm(formElement, message = 'Apakah Anda yakin ingin menghapus?') {
    if (typeof Swal === 'undefined') {
        return confirm(message);
    }
    
    Swal.fire({
        title: 'Konfirmasi Hapus',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            formElement.submit();
        }
    });
    
    if (event) {
        event.preventDefault();
    }
    return false;
}

// Toast Alert (notifikasi kecil)
function showToast(message, type = 'success') {
    if (typeof Swal === 'undefined') {
        console.log(message);
        return;
    }
    
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    const icons = {
        success: 'success',
        error: 'error',
        warning: 'warning',
        info: 'info'
    };

    Toast.fire({
        icon: icons[type] || 'info',
        title: message
    });
}

// Success Alert
function showSuccess(title = 'Berhasil!', message = 'Operasi berhasil dilakukan.') {
    if (typeof Swal === 'undefined') {
        alert(title + '\n' + message);
        return;
    }
    
    Swal.fire({
        title: title,
        text: message,
        icon: 'success',
        confirmButtonColor: '#1E40AF',
        confirmButtonText: 'OK',
    });
}

// Error Alert
function showError(title = 'Gagal!', message = 'Terjadi kesalahan.') {
    if (typeof Swal === 'undefined') {
        alert(title + '\n' + message);
        return;
    }
    
    Swal.fire({
        title: title,
        text: message,
        icon: 'error',
        confirmButtonColor: '#EF4444',
        confirmButtonText: 'OK',
    });
}

// Warning Alert
function showWarning(title = 'Peringatan!', message = 'Harap perhatikan pesan ini.') {
    if (typeof Swal === 'undefined') {
        alert(title + '\n' + message);
        return;
    }
    
    Swal.fire({
        title: title,
        text: message,
        icon: 'warning',
        confirmButtonColor: '#F59E0B',
        confirmButtonText: 'OK',
    });
}

// Info Alert
function showInfo(title = 'Informasi', message = 'Informasi penting.') {
    if (typeof Swal === 'undefined') {
        alert(title + '\n' + message);
        return;
    }
    
    Swal.fire({
        title: title,
        text: message,
        icon: 'info',
        confirmButtonColor: '#1E40AF',
        confirmButtonText: 'OK',
    });
}

// Export untuk penggunaan di modul
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        confirmDelete,
        confirmLogout,
        confirmEdit,
        confirmSubmit,
        confirmDeleteWithForm,
        showToast,
        showSuccess,
        showError,
        showWarning,
        showInfo
    };
}

// Expose to window untuk HTML inline handlers
if (typeof window !== 'undefined') {
    // Tunggu Swal tersedia sebelum expose functions
    function exposeToWindow() {
        window.confirmDelete = confirmDelete;
        window.confirmLogout = confirmLogout;
        window.confirmEdit = confirmEdit;
        window.confirmSubmit = confirmSubmit;
        window.confirmDeleteWithForm = confirmDeleteWithForm;
        window.showToast = showToast;
        window.showSuccess = showSuccess;
        window.showError = showError;
        window.showWarning = showWarning;
        window.showInfo = showInfo;
        window.waitForSwal = waitForSwal;
        console.log('✅ SweetAlert Helper functions exposed to window');
    }
    
    // Cek apakah Swal sudah tersedia, jika tidak tunggu
    if (typeof Swal !== 'undefined') {
        exposeToWindow();
    } else {
        waitForSwal(() => {
            exposeToWindow();
        });
    }
}
