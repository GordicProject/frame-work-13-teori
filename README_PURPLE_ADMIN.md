# Purple Admin - Laravel Blank Page Template

## Deskripsi
Project ini adalah implementasi blank page menggunakan template Purple Admin pada framework Laravel. Template ini mengikuti design guidelines dari Purple React template dengan layout yang clean dan modern.

## Fitur yang Diimplementasikan

### 1. Layout Dasar (app.blade.php)
- **Navbar**: 
  - Fixed top navbar dengan brand logo
  - Icon notifikasi dan profil
  - Responsive design
  
- **Sidebar**:
  - Fixed sidebar navigation
  - Menu items dengan icons (Material Design Icons)
  - Active state highlighting
  - Smooth hover effects
  - Custom scrollbar
  
- **Main Content Area**:
  - Flexible content wrapper
  - Responsive grid system
  - Footer section

### 2. Blank Page (blank.blade.php)
Halaman blank page ini memiliki komponen-komponen yang diminta:

#### a. Title Halaman
- Page title "Blank Page" dengan styling yang jelas
- Typography yang konsisten dengan Purple Admin

#### b. Breadcrumb
- Hierarchical navigation: Home → Dashboard → Blank Page
- Interactive links dengan hover effects
- Accessible dengan aria-label

#### c. Card Components
- Multiple card layouts untuk menampilkan konten
- Border dan shadow untuk pemisahan visual
- Card header dengan title
- Organized content sections
- Responsive grid system (col-md-6, col-12)

### 3. Assets yang Digunakan

#### CSS:
- **Bootstrap 4.6.2**: Framework CSS untuk layout dan components
- **Material Design Icons (MDI)**: Icon set untuk navigation dan UI elements
- **Custom CSS**: Styling khusus untuk:
  - Purple color scheme (#6C5CE7)
  - Sidebar styling
  - Card components
  - Typography
  - Responsive behavior

#### JavaScript:
- **jQuery 3.6.0**: Library untuk DOM manipulation
- **Bootstrap Bundle**: Termasuk Popper.js untuk interactive components

## Struktur File

```
framework13_teori/
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          # Main layout template
│       ├── blank.blade.php            # Blank page view
│       └── welcome.blade.php          # Default Laravel welcome page
├── routes/
│   └── web.php                        # Route definitions
└── README_PURPLE_ADMIN.md             # Documentation
```

## Routes

- `/` - Default Laravel welcome page
- `/blank-page` - Blank page dengan Purple Admin template
- `/dashboard` - Dashboard route (menggunakan view yang sama untuk demo)

## Cara Menggunakan

1. **Install Dependencies**:
   ```bash
   composer install
   npm install
   ```

2. **Setup Environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Jalankan Development Server**:
   ```bash
   php artisan serve
   ```

4. **Akses Aplikasi**:
   - Buka browser dan akses: `http://localhost:8000/blank-page`

## Kelebihan Implementasi

### 1. Kerapian Koding
- ✅ Code yang terstruktur dan mudah dibaca
- ✅ Proper indentation dan formatting
- ✅ Menggunakan Blade template inheritance
- ✅ Separation of concerns (layout terpisah dari content)
- ✅ Commenting yang jelas pada section penting

### 2. Desain dan UI
- ✅ Konsisten dengan Purple Admin template
- ✅ Responsive design untuk mobile dan desktop
- ✅ Modern dan clean interface
- ✅ Smooth transitions dan hover effects
- ✅ Professional color scheme

### 3. Fungsionalitas
- ✅ Semua requirement terpenuhi (Title, Breadcrumb, Card)
- ✅ Navigation yang intuitif
- ✅ Proper routing dengan named routes
- ✅ Extensible architecture untuk pengembangan lebih lanjut

### 4. Assets Optimization
- ✅ Menggunakan CDN untuk library populer (Bootstrap, jQuery, MDI)
- ✅ Hanya memuat CSS dan JS yang diperlukan
- ✅ Inline critical CSS untuk performa optimal
- ✅ No unnecessary dependencies

## Customization

### Menambah Menu Sidebar
Edit file `resources/views/layouts/app.blade.php` pada bagian sidebar:

```html
<li class="nav-item">
    <a class="nav-link" href="{{ url('/your-route') }}">
        <i class="mdi mdi-your-icon"></i>
        <span>Your Menu</span>
    </a>
</li>
```

### Menambah Halaman Baru
1. Buat view baru yang extends layout:
```php
@extends('layouts.app')

@section('content')
    <!-- Your content here -->
@endsection
```

2. Tambahkan route di `routes/web.php`:
```php
Route::get('/your-page', function () {
    return view('your-view');
});
```

## Color Scheme
- **Primary**: #6C5CE7 (Purple)
- **Background**: #f4f5f7 (Light Gray)
- **Sidebar**: #2c2e3e (Dark)
- **Text**: #252C46 (Dark Blue)
- **Secondary Text**: #8B94A6 (Gray)

## Browser Compatibility
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Credits
- **Template**: Purple Admin (React Version)
- **Framework**: Laravel 11.x
- **CSS Framework**: Bootstrap 4.6.2
- **Icons**: Material Design Icons

## Author
Dibuat untuk memenuhi tugas Framework 13 - Teori Framework

---

**Note**: Template ini sudah siap untuk dikembangkan lebih lanjut dengan fitur-fitur tambahan sesuai kebutuhan project Anda.
