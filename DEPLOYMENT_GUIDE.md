# Cara Upload ke Cloud Storage dan Testing

## Langkah-langkah Upload ke Cloud Storage

### 1. Persiapan Project

```bash
# Pastikan semua file sudah siap
cd c:\laragon\www\framework13_teori

# Install dependencies (jika belum)
composer install --no-dev --optimize-autoloader

# Generate application key
php artisan key:generate

# Clear dan optimize
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
```

### 2. Upload ke Google Drive (Recommended)

1. **Zip Project**:
   - Zip folder `framework13_teori`
   - Pastikan file `.env.example` ada
   - Exclude folder: `node_modules`, `vendor` (akan di-install ulang)

2. **Upload ke Google Drive**:
   - Upload file zip ke Google Drive
   - Klik kanan pada file → Bagikan → Dapatkan link
   - Ubah izin menjadi "Siapa saja yang memiliki link dapat melihat"
   - Copy link untuk submission

### 3. Alternative: GitHub (Public Repository)

```bash
# Initialize git (jika belum)
git init

# Add remote repository
git remote add origin https://github.com/username/framework13_teori.git

# Add files
git add .

# Commit
git commit -m "Purple Admin Blank Page Implementation"

# Push ke GitHub
git push -u origin main
```

Pastikan repository di-set sebagai **Public**.

## Testing Lokal

### 1. Start Development Server

```bash
# Via PHP artisan
php artisan serve

# Atau via Laragon
# Start Laragon → Apache & MySQL akan start otomatis
```

### 2. Akses Aplikasi

- **Blank Page**: http://localhost:8000/blank-page
- **Default Welcome**: http://localhost:8000/

### 3. Test Checklist

✅ **Page Title**:
- [ ] Title "Blank Page" muncul di halaman
- [ ] Page title muncul di browser tab

✅ **Breadcrumb**:
- [ ] Breadcrumb navigation terlihat
- [ ] Links "Home" dan "Dashboard" clickable
- [ ] "Blank Page" sebagai active item

✅ **Card Components**:
- [ ] Card dengan border terlihat
- [ ] Multiple cards dalam grid responsive
- [ ] Card title dan content terformat dengan baik
- [ ] Shadow effect pada cards

✅ **Navigation**:
- [ ] Sidebar muncul dengan menu items
- [ ] Active state pada "Blank Page" menu
- [ ] Hover effect pada menu items
- [ ] Navbar dengan brand logo terlihat

✅ **Responsive**:
- [ ] Test di desktop (full width)
- [ ] Test di tablet (medium breakpoint)
- [ ] Test di mobile (small breakpoint)

## Structure untuk Submission

```
framework13_teori.zip
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php    ← LAYOUT UTAMA
│       └── blank.blade.php      ← BLANK PAGE
├── routes/
│   └── web.php                  ← ROUTES
├── .env.example
├── artisan
├── composer.json
├── package.json
├── README_PURPLE_ADMIN.md       ← DOKUMENTASI
└── DEPLOYMENT_GUIDE.md          ← FILE INI
```

## Screenshot Areas (untuk dokumentasi)

Ambil screenshot dari:

1. **Full Page View**: 
   - Menampilkan navbar, sidebar, dan content area
   
2. **Breadcrumb Close-up**:
   - Zoom pada breadcrumb navigation
   
3. **Card Components**:
   - Menampilkan card dengan border yang jelas
   
4. **Sidebar Navigation**:
   - Active state pada menu "Blank Page"
   
5. **Mobile View**:
   - Tampilan responsive di mobile device

## Penilaian Checklist

### a) Waktu Submit
- ⏰ Submit sesegera mungkin
- 📅 Perhitungan per menit
- 🎯 Yang lebih cepat submit dapat nilai lebih tinggi

### b) Kerapian dan Kebenaran Koding
- ✅ Clean code structure
- ✅ Proper indentation (4 spaces)
- ✅ Blade syntax yang benar
- ✅ No hardcoded values
- ✅ Reusable layout components
- ✅ Proper comments
- ✅ Semantic HTML
- ✅ CSS organized dan readable

### c) Output yang Dihasilkan
- ✅ Title halaman jelas dan terlihat
- ✅ Breadcrumb functional dengan styling proper
- ✅ Card dengan border yang jelas
- ✅ Layout sesuai dengan Purple Admin template
- ✅ Responsive design berfungsi
- ✅ Navigation intuitif
- ✅ Professional appearance

## Troubleshooting

### Error: "Target class [App\Http\Controllers\Controller] does not exist"
```bash
composer dump-autoload
```

### Error: CSS/JS tidak load
- Pastikan menggunakan HTTPS untuk CDN links
- Check network tab di browser console

### Error: Route not found
```bash
php artisan route:clear
php artisan route:cache
```

### Sidebar tidak muncul di mobile
- Check browser console untuk JavaScript errors
- Pastikan Bootstrap JS sudah loaded

## Performance Tips

1. **Optimize Assets**:
   - Gunakan CDN untuk library populer
   - Minify custom CSS jika ada

2. **Caching**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Production Ready**:
   - Set `APP_ENV=production` di .env
   - Set `APP_DEBUG=false` di .env

## Final Check Before Submission

- [ ] Project berjalan tanpa error
- [ ] Semua routes accessible
- [ ] Title, Breadcrumb, Card terlihat jelas
- [ ] Layout responsive
- [ ] README.md lengkap
- [ ] Link cloud storage public dan accessible
- [ ] Testing di browser berbeda (Chrome, Firefox)

## Contact

Jika ada pertanyaan atau issue, silakan hubungi dosen pengampu atau asisten praktikum.

---

**Good Luck! 🚀**

Semoga nilai Anda bagus dan submit lebih cepat dari yang lain! 😊
