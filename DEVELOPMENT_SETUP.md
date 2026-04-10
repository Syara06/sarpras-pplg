# 🚀 Development Setup Guide - Praukk Sarpras

## Masalah: CSS dan Asset tidak Dimuat

Jika setiap kali membuka website, CSS, JavaScript, dan assets lainnya tidak terbuka, **ini adalah masalah yang NORMAL dan MUDAH DIPERBAIKI**.

### 🔴 Penyebab Utama

Dalam project Laravel dengan Vite, Anda memerlukan **2 proses yang berjalan bersamaan**:

1. **Laravel Server** - melayani aplikasi PHP (biasanya pada `http://localhost:8000`)
2. **Vite Dev Server** - mengcompile dan melayani CSS/JS (biasanya pada `http://localhost:5173`)

Jika hanya Laravel Server yang berjalan tanpa Vite Dev Server, maka CSS dan asset tidak bisa dimuat.

---

## ✅ Solusi (Pilih Salah Satu)

### **OPSI 1: Dua Terminal Terpisah (Recommended untuk Pemula)**

Buka **2 terminal** di VS Code atau di folder project:

**Terminal 1 - Laravel Server:**
```bash
php artisan serve
```
Output yang benar:
```
Laravel development server started: http://127.0.0.1:8000
```

**Terminal 2 - Vite Dev Server:**
```bash
npm run dev
```
Output yang benar:
```
VITE v7.3.1  ready in 460 ms
  ➜  Local:   http://localhost:5173/
```

Kemudian akses website di `http://localhost:8000` ✅

---

### **OPSI 2: Satu Terminal dengan Concurrently (Lebih Simple)**

Jalankan kedua server bersamaan dengan satu command:

```bash
npm run dev:all
```

**Catatan:** Ini memerlukan script di `package.json`. Jika belum ada, gunakan OPSI 1.

---

## 📋 Checklist Setelah Restart Laptop

Setiap kali membuka laptop kembali, lakukan ini:

- [ ] Buka terminal di folder `c:\laragon\www\praukk-sarpras`
- [ ] Jalankan `php artisan serve` di terminal 1
- [ ] Jalankan `npm run dev` di terminal 2
- [ ] Akses `http://localhost:8000` di browser
- [ ] Refresh browser dengan `Ctrl+F5` (hard refresh)
- [ ] CSS dan assets seharusnya sudah tampil ✅

---

## 🆘 Troubleshooting

### CSS masih belum muncul setelah mengikuti langkah di atas?

1. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan view:clear
   php artisan config:clear
   ```

2. **Hard refresh browser:** `Ctrl+Shift+Del` dan pilih "Clear browsing data"

3. **Rebuild assets:**
   ```bash
   npm run build
   ```

4. **Pastikan port tidak bentrok:**
   - Laravel: port 8000
   - Vite: port 5173
   - Jika sudah terpakai, tunggu prosesnya selesai atau gunakan port lain

---

## 📝 Catatan Penting

- **Development Mode**: Gunakan `npm run dev` (mengcompile real-time)
- **Production Mode**: Gunakan `npm run build` (mengcompile final, used di production)
- **Jangan lupa jalankan Vite Dev Server** setiap kali membuka proyek

---

## 💡 Tips

Agar tidak perlu jalankan 2 terminal manual setiap kali, Anda bisa:

1. **Buat file batch** di folder project untuk auto-start keduanya
2. **Setup VS Code tasks** untuk menjalankan keduanya sekaligus
3. **Gunakan GUI tools** seperti Herd (replacer php artisan serve) yang auto-run Vite

---

**Butuh bantuan lebih lanjut? Hubungi support atau cek dokumentasi Laravel Vite integration.**
