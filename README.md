# CI4_Project_NIM

Integrasi template **AdminLTE 3** ke dalam **CodeIgniter 4** (View Layouts).

## Menjalankan
```bash
cp env .env          # lalu set CI_ENVIRONMENT=development & app.baseURL
php spark serve      # buka http://localhost:8080
```
Butuh PHP >= 8.1 dengan ekstensi intl & mbstring.

## Struktur
- `public/assets/{css,js,img,vendor}` : aset statis AdminLTE
- `app/Views/layout/{header,sidebar,topbar,footer,main}.php` : layout modular
- `app/Views/dashboard/index.php`, `app/Views/profil/index.php` : halaman (extend `layout/main`)
- `app/Controllers/{Dashboard,Profil}.php`
- Routes: `/` & `/dashboard` & `/profil` (tanpa `index.php`, `$indexPage = ''`)
