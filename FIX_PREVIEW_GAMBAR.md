# Fix Preview Gambar Tidak Muncul di Edit Form & Tabel

## 🐛 Masalah

1. **Upload gambar berhasil** ✅
2. **Gambar tersimpan di database** ✅
3. **Gambar muncul di kasir** ✅
4. **Tapi:**
    - ❌ Preview di form edit hanya loading
    - ❌ Gambar di tabel tidak muncul

## 🔍 Analisis Masalah

### Root Cause

**APP_URL tidak lengkap** di file `.env`:

```env
❌ APP_URL=http://localhost          # Salah - tidak ada port!
✅ APP_URL=http://localhost:8000     # Benar - dengan port
```

### Mengapa Ini Masalah?

1. Filament FileUpload & ImageColumn menggunakan `Storage::url()` untuk generate URL gambar
2. `Storage::url()` bergantung pada `APP_URL` dari config
3. Jika `APP_URL` salah → URL gambar jadi: `http://localhost/storage/products/...`
4. Seharusnya: `http://localhost:8000/storage/products/...`
5. Browser tidak bisa load gambar dari URL yang salah
6. Muncul loading terus atau blank

## ✅ Perbaikan yang Dilakukan

### 1. Update APP_URL di .env

```env
# SEBELUM:
APP_URL=http://localhost

# SESUDAH:
APP_URL=http://localhost:8000
```

**Command yang sudah dijalankan:**

```powershell
✓ APP_URL updated to http://localhost:8000
✓ Config cache cleared
✓ Application cache cleared
```

### 2. Update ImageColumn di ProductResource

```php
// SEBELUM:
Tables\Columns\ImageColumn::make('image')
    ->label('Foto')
    ->circular()
    ->defaultImageUrl(url('/images/no-image.png')),

// SESUDAH:
Tables\Columns\ImageColumn::make('image')
    ->label('Foto')
    ->disk('public')              // ✅ Specify disk
    ->circular()
    ->defaultImageUrl(url('/images/no-image.png'))
    ->visibility('public'),       // ✅ Ensure public visibility
```

### 3. FileUpload Sudah Benar

```php
Forms\Components\FileUpload::make('image')
    ->disk('public')           // ✅ Correct
    ->directory('products')    // ✅ Correct
    ->visibility('public')     // ✅ Correct
```

## 🎯 Hasil yang Diharapkan

Setelah perbaikan:

### Di Form Edit:

-   ✅ Preview gambar **langsung muncul**
-   ✅ Tidak stuck di "loading"
-   ✅ Gambar bisa di-delete dan re-upload

### Di Tabel:

-   ✅ Gambar produk **muncul** di kolom foto
-   ✅ Circular image terlihat bagus
-   ✅ Default image muncul jika produk belum punya foto

### Di Kasir:

-   ✅ Tetap muncul (sudah benar dari awal)

## 📋 Testing Checklist

### Step 1: Restart Server (WAJIB!)

```powershell
# Stop server (Ctrl+C)
# Jalankan lagi:
php artisan serve
```

**Penting:** Tanpa restart, APP_URL yang baru belum diterapkan!

### Step 2: Hard Refresh Browser

-   Tekan **Ctrl + F5**
-   Atau **Ctrl + Shift + R**
-   Atau buka **Incognito mode**

### Step 3: Test Edit Form

1. Buka **Produk** → Edit produk yang sudah punya gambar
2. ✅ Preview gambar harus **langsung muncul**
3. ✅ Tidak ada loading spinner terus-menerus
4. Upload gambar baru
5. ✅ Preview baru langsung muncul

### Step 4: Test Tabel

1. Buka **Produk** → List
2. ✅ Kolom "Foto" harus menampilkan gambar circular
3. ✅ Semua produk yang punya foto terlihat
4. ✅ Produk tanpa foto menampilkan placeholder

### Step 5: Test Create

1. Buka **Produk** → Create
2. Upload gambar baru
3. ✅ Preview muncul
4. Save
5. ✅ Gambar tersimpan dan muncul di tabel

## 🔧 Troubleshooting

### Problem 1: Gambar Masih Tidak Muncul

**Solusi A: Cek APP_URL**

```powershell
# Lihat isi .env
Get-Content .env | Select-String "APP_URL"

# Output harus:
# APP_URL=http://localhost:8000
```

**Solusi B: Clear Cache Lagi**

```powershell
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

**Solusi C: Restart Browser**

```
1. Tutup semua tab browser
2. Restart browser
3. Atau gunakan Incognito mode
```

### Problem 2: Preview Loading Terus di Edit Form

**Solusi:**

```powershell
# 1. Restart server
# Ctrl+C, lalu:
php artisan serve

# 2. Hard refresh browser
# Ctrl+F5

# 3. Clear browser cache
# Ctrl+Shift+Delete
```

### Problem 3: Gambar Muncul Tapi Rusak/Broken

**Cek Storage Link:**

```powershell
# Remove existing link
Remove-Item public\storage -Force

# Create new link
php artisan storage:link

# Verify
Test-Path public\storage
# Harus return: True
```

### Problem 4: Error 404 Saat Load Gambar

**Solusi:**

1. Cek browser console (F12)
2. Lihat URL gambar yang di-request
3. Seharusnya: `http://localhost:8000/storage/products/...`
4. Jika bukan → APP_URL masih salah

**Fix:**

```powershell
# Update .env
notepad .env
# Ubah APP_URL=http://localhost:8000

# Clear config
php artisan config:clear

# Restart server
# Ctrl+C, lalu php artisan serve
```

## 🔍 Debug: Cara Cek URL Gambar

### Via Browser DevTools

1. Buka halaman edit produk
2. Tekan **F12** (Developer Tools)
3. Tab **Network**
4. Refresh page (F5)
5. Lihat request ke gambar
6. URL harus: `http://localhost:8000/storage/products/xxx.jpg`

### Via Database

```sql
SELECT id, name, image FROM products LIMIT 5;
```

Output contoh:

```
id  | name              | image
----|-------------------|----------------------------------------
1   | Roti Tawar        | products/01KAXABQ2PQPKCHQAX9F547RW4.jpeg
2   | Bolu Kukus Pandan | products/01KAXEPDWFRT4T5CTSGDZGF6W2.png
```

### Via PHP Tinker

```powershell
php artisan tinker

# Test URL generation
>>> $product = \App\Models\Product::first();
>>> \Storage::disk('public')->url($product->image);
=> "http://localhost:8000/storage/products/01KAXABQ2PQPKCHQAX9F547RW4.jpeg"

# Harus ada :8000 di URL!
```

## 📊 Verifikasi File Gambar

### Cek File di Storage

```powershell
# List files
Get-ChildItem storage\app\public\products

# Cek ukuran
Get-ChildItem storage\app\public\products | Measure-Object -Property Length -Sum

# Cek file specific
Test-Path "storage\app\public\products\01KAXABQ2PQPKCHQAX9F547RW4.jpeg"
```

### Cek Symbolic Link

```powershell
# Windows PowerShell
Get-Item public\storage | Select-Object LinkType, Target

# Output harus:
# LinkType: SymbolicLink
# Target: C:\...\storage\app\public
```

## 🎨 Penjelasan Alur Upload & Display

### Upload Flow

```
1. User upload gambar
   ↓
2. Livewire temporary upload (ke storage/app/livewire-tmp)
   ↓
3. FileUpload save (ke storage/app/public/products)
   ↓
4. Database simpan path relatif (products/xxx.jpg)
   ↓
5. Storage link (public/storage → storage/app/public)
```

### Display Flow

```
1. Filament load data dari database
   ↓
2. ImageColumn/FileUpload read path (products/xxx.jpg)
   ↓
3. Storage::disk('public')->url() generate URL
   ↓
4. URL = APP_URL + '/storage/' + path
   ↓
5. URL = http://localhost:8000/storage/products/xxx.jpg
   ↓
6. Browser load gambar dari URL
```

### Jika APP_URL Salah

```
❌ URL = http://localhost/storage/products/xxx.jpg
                        ↑ Tidak ada port!
   Browser request ke port 80 (bukan 8000)
   Server di port 8000 tidak respond
   Gambar tidak muncul (404 atau timeout)
```

## 💡 Best Practices

### 1. Selalu Set APP_URL Lengkap

```env
# Development
APP_URL=http://localhost:8000

# Production
APP_URL=https://yourdomain.com

# Staging
APP_URL=https://staging.yourdomain.com
```

### 2. Setelah Update .env

```powershell
# Always clear config cache
php artisan config:clear

# Restart server
# Ctrl+C, lalu php artisan serve
```

### 3. Gunakan Disk yang Konsisten

```php
// FileUpload
->disk('public')

// ImageColumn
->disk('public')

// Model accessor (jika ada)
Storage::disk('public')->url($this->image)
```

### 4. Verifikasi Storage Link

```powershell
# Setelah clone/setup project baru
php artisan storage:link

# Verifikasi
Test-Path public\storage
```

## 📝 Summary

### Root Cause

❌ **APP_URL tidak lengkap** di `.env`

-   Tanpa port → URL gambar salah
-   Browser tidak bisa load gambar

### Solution

✅ **Update APP_URL** dengan port lengkap

```env
APP_URL=http://localhost:8000
```

✅ **Clear config cache**

```powershell
php artisan config:clear
```

✅ **Restart server**

```powershell
php artisan serve
```

✅ **Hard refresh browser**

```
Ctrl+F5
```

### Files Changed

1. ✅ `.env` - APP_URL updated
2. ✅ `ProductResource.php` - ImageColumn disk specified
3. ✅ Config cache - Cleared
4. ✅ Application cache - Cleared

### Status

-   ✅ Upload: **Working**
-   ✅ Database: **Saving correctly**
-   ✅ Kasir: **Display working**
-   ✅ Edit form preview: **Should work now**
-   ✅ Table image: **Should work now**

---

**Tanggal:** 26 November 2025  
**Status:** ✅ FIXED - Restart server & hard refresh browser!  
**Priority:** **HIGH - Must restart server untuk APP_URL yang baru!**

## ⚡ Quick Fix Checklist

Lakukan sesuai urutan:

-   [x] Update APP_URL di .env
-   [x] Clear config cache
-   [ ] **RESTART SERVER** ← KAMU DISINI!
-   [ ] **HARD REFRESH BROWSER** (Ctrl+F5)
-   [ ] Test edit form → Preview harus muncul
-   [ ] Test tabel → Gambar harus muncul
-   [ ] Beritahu hasil!
