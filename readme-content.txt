================================================================================
                        NIMONSPEDIA - E-COMMERCE PLATFORM
================================================================================

a. DESKRIPSI APLIKASI WEB
================================================================================

Nimonspedia adalah platform e-commerce berbasis web yang memungkinkan pengguna
untuk berbelanja online dan menjual produk secara digital. Aplikasi ini 
dibangun dengan arsitektur MVC (Model-View-Controller) menggunakan PHP native
tanpa framework, dengan PostgreSQL sebagai database backend.

FITUR UTAMA:

1. Sistem Autentikasi
   - Login dan Register untuk Buyer dan Seller
   - Session management dengan middleware
   - Role-based access control (BUYER/SELLER)

2. Fitur Buyer:
   - Browse produk dengan search, filter, dan pagination
   - Detail produk dengan deskripsi lengkap
   - Shopping cart dengan multiple items
   - Checkout dan pembayaran menggunakan saldo
   - Top-up saldo (balance management)
   - Order history dan tracking status pesanan
   - Profile management (ubah nama, password, foto)
   - Confirm received untuk pesanan yang sudah sampai

3. Fitur Seller:
   - Dashboard penjualan dengan statistik
   - Manajemen produk (Create, Read, Update, Delete)
   - Rich text editor untuk deskripsi produk (Quill.js)
   - Upload multiple images untuk produk
   - Manajemen pesanan (approve, reject, set delivery time)
   - Melihat order history dan revenue

4. Fitur Umum:
   - Responsive design (desktop & mobile)
   - Real-time notifications menggunakan Toast
   - AJAX untuk interaksi seamless tanpa reload
   - Image upload dengan validasi
   - Search dengan debouncing
   - Filter produk berdasarkan kategori dan harga

ARSITEKTUR & TEKNOLOGI:

Backend Stack:
- PHP 8.2 (Native, tanpa framework)
- Custom MVC architecture dengan Router
- PDO untuk database abstraction
- Session-based authentication
- Middleware untuk authorization (AuthMiddleware, RoleMiddleware)

Database:
- PostgreSQL 15
- Schema dengan foreign keys dan constraints
- Prepared statements untuk security

Frontend:
- HTML5 dengan semantic markup
- CSS3 (Grid, Flexbox, CSS Variables)
- Vanilla JavaScript (ES6+) dengan AJAX
- Responsive design untuk mobile & desktop
- Quill.js untuk rich text editor

DevOps:
- Docker untuk containerization
- Docker Compose untuk orchestration
- Apache 2.4 sebagai web server
- Volume mounting untuk development


b. DAFTAR REQUIREMENT
================================================================================

SOFTWARE REQUIREMENTS:

1. Docker Desktop
   - Version: 20.10 atau lebih baru
   - Download: https://www.docker.com/products/docker-desktop

2. Docker Compose
   - Version: 2.0 atau lebih baru
   - Biasanya sudah include dengan Docker Desktop

3. Git (untuk clone repository)
   - Version: 2.x atau lebih baru

4. Text Editor / IDE (optional, untuk development)
   - Recommended: VS Code, PhpStorm, atau Sublime Text

SISTEM OPERASI:
- Windows 10/11 (dengan WSL2 untuk Docker)
- macOS 10.15 atau lebih baru
- Linux (Ubuntu 20.04+, Debian, Fedora, dll)

BROWSER YANG DIDUKUNG:
- Google Chrome 90+
- Mozilla Firefox 88+
- Microsoft Edge 90+
- Safari 14+

RESOURCES MINIMUM:
- RAM: 4 GB (8 GB recommended)
- Storage: 2 GB free space
- CPU: 2 cores minimum

CONTAINER REQUIREMENTS (otomatis di-handle Docker):
- PHP 8.2 dengan extensions:
  * pdo_pgsql
  * pgsql
  * mbstring
  * openssl
  * gd (untuk image processing)
- PostgreSQL 15
- Apache 2.4 dengan mod_rewrite enabled


c. CARA INSTALASI
================================================================================

LANGKAH 1: Clone Repository
----------------------------
Buka terminal/command prompt dan jalankan:

    git clone https://github.com/Labpro-22/milestone-1-tugas-besar-if-3110-web-based-development-k02-11.git
    cd milestone-1-tugas-besar-if-3110-web-based-development-k02-11


LANGKAH 2: Setup Environment Variables (Optional)
--------------------------------------------------
Jika ada file .env.example, copy dan rename menjadi .env:

    # Windows (PowerShell)
    Copy-Item .env.example .env

    # Linux/Mac
    cp .env.example .env

Edit file .env jika perlu mengubah konfigurasi database atau port.
Default configuration:
    - Database: nimonspedia_db
    - DB User: postgres
    - DB Password: postgres
    - DB Port: 5432
    - Web Port: 8080


LANGKAH 3: Build Docker Containers
-----------------------------------
Jalankan perintah berikut untuk build images:

    docker-compose build

Proses ini akan memakan waktu beberapa menit untuk pertama kali.


LANGKAH 4: Jalankan Containers
-------------------------------
Start semua services:

    docker-compose up -d

Perintah ini akan menjalankan:
    - PHP Apache container (port 8080)
    - PostgreSQL container (port 5432)


LANGKAH 5: Setup Database
--------------------------
Import schema database:

    # Windows PowerShell
    Get-Content src/database/schema.sql | docker exec -i nimonspedia-postgres psql -U postgres -d nimonspedia

    # Windows Command Prompt
    type src\database\schema.sql | docker exec -i nimonspedia-postgres psql -U postgres -d nimonspedia

    # Linux/MacOS
    cat src/database/schema.sql | docker exec -i nimonspedia-postgres psql -U postgres -d nimonspedia

Import seed data (optional, untuk testing):

    # Jalankan seeds.php untuk populate dummy data
    docker exec nimonspedia-php php src/database/seeds.php

Atau import manual:

    # Masuk ke PostgreSQL container
    docker exec -it nimonspedia-postgres psql -U postgres -d nimonspedia
    
    # Di dalam psql, paste isi schema.sql
    # Kemudian exit dengan \q


LANGKAH 6: Set Permissions (Linux/Mac only)
--------------------------------------------
Jika menggunakan Linux/Mac, set permissions untuk folder uploads:

    chmod -R 777 public/uploads


LANGKAH 7: Verifikasi Instalasi
--------------------------------
Cek status containers:

    docker-compose ps

Harus ada 2 containers running:
    - nimonspedia-php (web server)
    - nimonspedia-postgres (database)

Buka browser dan akses:

    http://localhost:8080

Jika halaman home Nimonspedia muncul, instalasi berhasil!

Untuk login testing (jika seeds.php sudah dijalankan):
    Buyer Account:
    - Email: buyer@test.com
    - Password: password123

    Seller Account:
    - Email: seller@test.com
    - Password: password123

Atau daftar akun baru melalui halaman Register.


TROUBLESHOOTING INSTALASI:
---------------------------
1. Port 8080 sudah digunakan:
   Edit docker-compose.yml, ubah port mapping:
   ports:
     - "8081:80"  # atau port lain yang available

2. Database connection error:
   Pastikan container db sudah running:
   docker-compose ps
   
   Jika belum, restart:
   docker-compose restart db

3. Permission denied untuk uploads:
   chmod -R 777 public/uploads

4. Docker tidak bisa start:
   Pastikan Docker Desktop sudah running
   Restart Docker Desktop


d. CARA MENJALANKAN SERVER
================================================================================

MENJALANKAN DEVELOPMENT SERVER:
--------------------------------

1. Start semua services:

    docker-compose up

   Atau untuk run di background:

    docker-compose up -d


2. Akses aplikasi di browser:

    http://localhost:8080


3. Untuk melihat logs (jika run di background):

    docker-compose logs -f


MENGHENTIKAN SERVER:
--------------------

1. Jika run di foreground (tanpa -d):
   Tekan Ctrl+C di terminal

2. Jika run di background:

    docker-compose down


RESTART SERVER:
---------------

    docker-compose restart


REBUILD SETELAH PERUBAHAN CODE:
--------------------------------

Jika ada perubahan di Dockerfile atau dependencies:

    docker-compose down
    docker-compose build
    docker-compose up -d


AKSES DATABASE:
---------------

Via Docker exec (langsung dari terminal):

    docker exec -it nimonspedia-postgres psql -U postgres -d nimonspedia

Perintah SQL berguna di psql:
    \dt              - List semua tables
    \d users         - Describe struktur table users
    \du              - List database users
    SELECT * FROM users LIMIT 5;  - Query data
    \q               - Exit psql

Via external client (DBeaver, pgAdmin, TablePlus, dll):
    - Host: localhost
    - Port: 5432
    - Database: nimonspedia
    - User: postgres
    - Password: postgres


PERINTAH BERGUNA:
-----------------

# Lihat status containers
docker-compose ps

# Lihat logs container tertentu
docker-compose logs -f web
docker-compose logs -f db

# Masuk ke container web (untuk debugging)
docker-compose exec web bash

# Restart container tertentu
docker-compose restart web

# Stop semua services
docker-compose stop

# Remove containers (data tetap ada)
docker-compose down

# Remove containers + volumes (hapus database)
docker-compose down -v

# Rebuild tanpa cache
docker-compose build --no-cache


DEVELOPMENT WORKFLOW:
---------------------

1. Edit code di local machine:
   - src/controllers/    - Backend logic
   - src/models/         - Database models
   - src/views/          - HTML templates
   - public/assets/css/  - Stylesheets
   - public/assets/js/   - JavaScript

2. Changes otomatis sync ke container (via volume mounting)

3. Refresh browser untuk melihat perubahan:
   - PHP/HTML: Cukup refresh biasa (F5)
   - CSS/JS: Hard refresh (Ctrl+F5 atau Cmd+Shift+R)

4. Tidak perlu restart container untuk:
   - Perubahan code PHP
   - Perubahan views
   - Perubahan CSS/JS

5. Perlu restart container jika:
   - Mengubah config/database.php
   - Mengubah autoload.php
   - Install/update dependencies

6. Debug dengan logs:
   docker-compose logs -f php
   
   Atau lihat PHP errors:
   docker exec nimonspedia-php tail -f /var/log/apache2/error.log


PRODUCTION NOTES:
-----------------

Untuk production deployment, perlu tambahan:
1. Ganti password database default
2. Set environment ke production di .env
3. Enable HTTPS/SSL
4. Setup reverse proxy (Nginx)
5. Implement caching (Redis)
6. Setup backup database otomatis
7. Monitor logs dan errors


TESTING & QUALITY ASSURANCE:
----------------------------

1. Manual Testing:
   - Test semua fitur di browser
   - Cek responsive di mobile view
   - Test dengan akun Buyer dan Seller berbeda

2. Database Testing:
   - Verifikasi foreign keys bekerja
   - Test transaction rollback
   - Cek constraint violations

3. Security Testing:
   - Test SQL injection protection (PDO prepared statements)
   - Test XSS protection (htmlspecialchars)
   - Test session hijacking protection
   - Test unauthorized access (middleware)

4. Performance Testing:
   - Check query performance dengan EXPLAIN
   - Monitor container resources: docker stats
   - Test dengan multiple concurrent users


FILE STRUCTURE (SIMPLIFIED):
----------------------------

nimonspedia/
├── public/                  # Web root
│   ├── index.php           # Entry point & router
│   ├── assets/             # CSS, JS, images
│   └── uploads/            # User uploaded files
├── src/
│   ├── config/             # Configuration files
│   ├── core/               # Framework core (Router, DB, etc)
│   ├── controllers/        # Business logic
│   ├── models/             # Database models
│   ├── views/              # HTML templates
│   ├── middlewares/        # Auth & Role middlewares
│   ├── utils/              # Helper utilities
│   └── database/           # Schema & seeds
├── docker-compose.yml      # Docker orchestration
├── Dockerfile              # PHP container definition
└── README.md               # This file


API ENDPOINTS (for AJAX):
--------------------------

Public:
- POST /api/check-email            - Check email availability

Buyer:
- POST /api/balance/topup          - Top-up balance (AJAX)
- POST /cart/add                   - Add to cart
- POST /cart/update                - Update cart item
- POST /cart/delete                - Remove from cart
- POST /process-checkout           - Process order
- POST /order/confirm              - Confirm order received

Seller:
- POST /seller/products/create     - Create product
- POST /seller/products/edit/{id}  - Update product
- POST /seller/products/delete     - Delete product
- POST /order/approve              - Approve order
- POST /order/reject               - Reject order
- GET  /order/detail/{id}          - Get order details (AJAX)


================================================================================
                                END OF DOCUMENT
================================================================================

CATATAN PENTING:

1. SECURITY:
   - Semua password di-hash dengan bcrypt
   - SQL injection protection dengan PDO prepared statements
   - XSS protection dengan htmlspecialchars()
   - CSRF protection dengan session tokens (future)
   - Role-based access control dengan middleware

2. PERFORMANCE:
   - Image optimization recommended sebelum upload
   - Pagination untuk list produk (24 items per page)
   - Debouncing pada search input (500ms)
   - Lazy loading untuk images (future)

3. BROWSER COMPATIBILITY:
   - Tested di Chrome 120+, Firefox 121+, Edge 120+
   - Responsive breakpoints: 1200px, 968px, 640px
   - Fallback untuk browser lama (CSS Grid → Flexbox)

4. LIMITATIONS:
   - Max file upload: 10MB (configurable)
   - Max products per seller: Unlimited
   - Session timeout: 1 hour (configurable)
   - PostgreSQL max connections: 100

5. FUTURE IMPROVEMENTS:
   - Email verification untuk registrasi
   - Forgot password functionality
   - Product reviews & ratings
   - Real-time notifications dengan WebSocket
   - Payment gateway integration
   - Shipping provider API integration
   - Admin dashboard untuk monitoring
   - Analytics & reporting

6. KONTRIBUSI:
   - Fork repository
   - Buat branch baru: git checkout -b feature/nama-fitur
   - Commit changes: git commit -m 'Add some feature'
   - Push ke branch: git push origin feature/nama-fitur
   - Submit pull request

7. LICENSE:
   - Educational purpose only
   - Not for commercial use without permission

8. KONTAK & SUPPORT:
   - GitHub Issues: https://github.com/Labpro-22/.../issues
   - Email: team@nimonspedia.com (contoh)

================================================================================

Dokumen ini dibuat pada: November 3, 2025
Versi: 1.0.0
Terakhir diupdate: November 3, 2025

================================================================================
