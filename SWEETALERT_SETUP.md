# SweetAlert2 Integration Guide

## 📋 Daftar Fitur yang Sudah di-Update dengan SweetAlert2

Semua fitur verifikasi penting di aplikasi telah diupdate dengan SweetAlert2 untuk memberikan pengalaman pengguna yang lebih baik.

### 1. **Logout Confirmation** ✅
- **File**: `resources/views/layouts/navigation.blade.php`
- **Trigger**: Klik tombol "Log Out" di navigation
- **Alert Type**: Warning dengan konfirmasi
- **Pesan**: "Apakah Anda yakin ingin keluar dari sistem?"
- **Lokasi**: 
  - Desktop version: Line 43
  - Mobile version: Line 98

### 2. **Delete Data Confirmations** ✅

#### a. Hapus Stok Alat
- **File**: `resources/views/petugas/tool-stock/index.blade.php`
- **Trigger**: Klik tombol "Hapus" di tabel stok
- **Pesan**: "Apakah Anda yakin ingin menghapus data stok ini?"

#### b. Hapus Kategori
- **File**: `resources/views/admin/categories/index.blade.php`
- **Trigger**: Klik tombol "Delete" di tabel kategori
- **Pesan**: "Apakah Anda yakin ingin menghapus kategori ini? Data yang terhubung mungkin terpengaruh."

#### c. Hapus Alat
- **File**: `resources/views/admin/tools/index.blade.php`
- **Trigger**: Klik tombol "Delete" di tabel alat
- **Pesan**: "Apakah Anda yakin ingin menghapus alat ini?"

#### d. Hapus Peminjaman
- **File**: `resources/views/admin/peminjaman/index.blade.php`
- **Trigger**: Klik tombol "Hapus" di tabel peminjaman
- **Pesan**: "Apakah Anda yakin ingin menghapus data peminjaman ini?"

#### e. Hapus Pengembalian
- **File**: `resources/views/admin/pengembalian/index.blade.php`
- **Trigger**: Klik tombol "Hapus" di tabel pengembalian
- **Pesan**: "Apakah Anda yakin ingin menghapus data pengembalian ini?"

#### f. Hapus User
- **File**: `resources/views/admin/users/index.blade.php`
- **Trigger**: Klik tombol "Delete" di tabel user
- **Pesan**: "Apakah Anda yakin ingin menghapus user ini?"

### 3. **Delete Account (Profile)** ✅
- **File**: `resources/views/profile/partials/delete-user-form.blade.php`
- **Trigger**: Klik tombol "Delete Account" di profile settings
- **Alert Type**: Warning dengan informasi detail
- **Pesan**: "Tindakan ini sangat berbahaya. Data akun Anda akan dihapus secara permanen. Anda harus memasukkan password untuk mengkonfirmasi."
- **Fitur**: Setelah user mengkonfirmasi, modal untuk input password akan ditampilkan

---

## 🎨 Helper Functions yang Tersedia

File: `resources/js/sweetalert-helper.js`

### Fungsi Utama:

#### 1. `confirmDelete(message, callback)`
Konfirmasi delete dasar dengan custom message dan callback

```javascript
confirmDelete('Hapus item ini?', () => {
    // Do something after confirmation
});
```

#### 2. `confirmDeleteWithForm(formElement, message)`
Konfirmasi delete yang langsung submit form jika dikonfirmasi

```javascript
<form onsubmit="return confirmDeleteWithForm(this, 'Yakin hapus?')">
    <!-- form content -->
</form>
```

#### 3. `confirmLogout()`
Konfirmasi logout akun pengguna

```javascript
<a onclick="return confirmLogout()">Logout</a>
```

#### 4. `confirmEdit(message)`
Konfirmasi simpan perubahan saat edit data

```javascript
<form onsubmit="return confirmEdit('Simpan perubahan?')">
    <!-- form content -->
</form>
```

#### 5. `confirmSubmit(message)`
Konfirmasi submit form umum asynchronous

#### 6. **Toast Notifications**:
- `showToast(message, type)` - Toast alert kecil
- `showSuccess(title, message)` - Success alert
- `showError(title, message)` - Error alert
- `showWarning(title, message)` - Warning alert
- `showInfo(title, message)` - Info alert

---

## 📦 Setup & Dependencies

### CDN yang Digunakan:
- **SweetAlert2 v11.10.0**: `https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js`
- **SweetAlert2 CSS**: `https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.min.css`

### Files yang di-Update:

#### Layout Files (sudah include SweetAlert):
1. `resources/views/layouts/app.blade.php`
2. `resources/views/layouts/admin.blade.php`
3. `resources/views/layouts/guest.blade.php`

#### Helper File:
- `resources/js/sweetalert-helper.js` - Menyediakan semua fungsi SweetAlert

---

## 🎯 Penggunaan di Form

### Contoh 1: Delete Form
```blade
<form action="{{ route('destroy', $id) }}" method="POST" 
      onsubmit="return confirmDeleteWithForm(this, 'Yakin hapus data ini?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Hapus</button>
</form>
```

### Contoh 2: Logout Link
```blade
<a href="{{ route('logout') }}" 
   onclick="return confirmLogout()">
    Logout
</a>
```

### Contoh 3: Edit Form dengan Konfirmasi
```blade
<form action="{{ route('update', $id) }}" method="POST"
      onsubmit="return confirmEdit('Simpan perubahan ke data ini?')">
    @csrf
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
```

---

## 🎓 Customization

### Mengubah Warna Tombol:

Dalam `sweetalert-helper.js`, Anda dapat mengubah warna tombol dengan mengubah `confirmButtonColor` dan `cancelButtonColor`:

```javascript
Swal.fire({
    // ...
    confirmButtonColor: '#1E40AF',      // Warna tombol confirm (biru)
    cancelButtonColor: '#6B7280',       // Warna tombol cancel (abu-abu)
    // ...
});
```

### Warna yang Tersedia:
- Blue (Primary): `#1E40AF`
- Red (Delete): `#EF4444`
- Yellow (Warning): `#F59E0B`
- Gray (Cancel): `#6B7280`
- Green (Success): `#10B981`

---

## ✨ Fitur Tambahan

### 1. **Toast Notifications** (Opsional)
Untuk notifikasi kecil di sudut layar:

```javascript
showToast('Data berhasil dihapus', 'success');
showToast('Gagal menghapus data', 'error');
showToast('Data sedang diproses', 'info');
showToast('Perhatian: Tindakan tidak dapat dibatalkan', 'warning');
```

### 2. **Alert Boxes** (Untuk Feedback)
Untuk menampilkan informasi setelah aksi:

```javascript
showSuccess('Berhasil!', 'Data telah tersimpan');
showError('Gagal!', 'Terjadi kesalahan saat menyimpan');
showWarning('Perhatian!', 'Action ini tidak dapat dibatalkan');
showInfo('Informasi', 'Silahkan verifikasi data Anda');
```

---

## 🧪 Testing Checklist

- [ ] Logout confirmation berfungsi di desktop
- [ ] Logout confirmation berfungsi di mobile
- [ ] Delete buttons menampilkan SweetAlert confirmation
- [ ] Form tidak submit jika user klik "Batal"
- [ ] Form submit jika user klik "Ya"
- [ ] Delete account confirmation muncul
- [ ] Password field muncul setelah konfirmasi delete account
- [ ] Semua pesan dalam Bahasa Indonesia
- [ ] UI alert responsive di semua ukuran layar

---

## 📝 Catatan Teknis

1. **Event Handling**: File menggunakan `onsubmit` attribute untuk delete forms
2. **Form Submission**: `confirmDeleteWithForm()` menangani form submission secara otomatis
3. **Logout**: Custom implementation untuk menghindari double-form submission
4. **Alpine.js**: Profile delete form menggunakan Alpine.js untuk modal integration
5. **CSS**: SweetAlert CSS di-load dari CDN untuk styling konsisten

---

## 🚀 Production Deployment

Sebelum deploy ke production, pastikan:

1. ✅ Semua CDN links aktif dan accessible
2. ✅ `resources/js/sweetalert-helper.js` sudah di-bundle oleh Vite
3. ✅ Test semua delete/logout confirmations
4. ✅ Verifikasi responsive design di mobile
5. ✅ Pastikan translations (jika diperlukan) sudah diterapkan

---

## 📞 Support

Untuk menambah SweetAlert ke form baru:

1. Import file helper: `@vite(['resources/js/sweetalert-helper.js'])`
2. Gunakan salah satu fungsi sesuai kebutuhan
3. Customize pesan sesuai konteks

---

**Terakhir diupdate**: April 8, 2026
**Version**: 1.0
**Status**: ✅ Production Ready
