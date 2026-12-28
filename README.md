### Aplikasi yang dibutuhkan : 
* VS Code
* XAMPP 8.3+
* Composer
* Node.js
* PHP 8.3+

### Buka XAMPP
- Klik Start MySQL & Apache
- Klik "Admin" dan akan ada Terminal terbuka, command :
```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE informatics_gathering CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```
- Minimize XAMPP & Tutup Terminal nya

### Buka GitHub Desktop
- Klik "Vinn-46/Informatics_Gathering"
- Klik "Clone Vinn-46/Informatics_Gathering"

### Clone a repository
- Klik "GitHub", _ubah path nya jika mau_
- Klik "Clone"

### Current repository: Informatics_Gathering
- Ubah "Current branch" dari "main" ke "origin/back-end/chris"
- Klik "Open in Visual Studio Code"

Buka Terminal di VS Code, command :
```powershell
composer install
npm install                 
Copy-Item .env.example .env
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan db:seed
npm run build
```
Tambah Terminal baru, command :
```powershell
php artisan serve
```
Jika mau jalan local dengan Wi-Fi (dapat diakses dengan perangkat lain) :
```powershell
php artisan serve --host=0.0.0.0 --port=8000
```
Buka Terminal Windows, command :
```powershell
ipconfig
```
lihat IPv4, pakai IP tersebut dengan port "8000" di HP, Tablet, dsb.
Link: "http://IPv4:8000"
### Akun Panitia (.env)
- User : panitia
- Pass : admin123
### Jika mengubah .blade.php, .css, dan .js
Biarkan `php artisan serve` tetap berjalan, namun jangan lupa gunakan command ini :
```powershell
npm run build
php artisan view:clear
php artisan config:clear
php artisan optimize:clear
```
