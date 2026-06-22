Pembagian tugas, sementara di Readme dulu

## List of content
- [Struktur repository](#struktur-repository)
- [Pembagian tugas](#pembagian-tugas)

## Struktur repository
```
nimonspedia/
│
├── 📄 README.md
├── 📄 .gitignore
├── 📄 .env.example
├── 📄 autoload.php
├── 📄 Dockerfile
├── 📄 docker-compose.yml
├── 📄 apache-config.conf
│
├── 📁 public/                              # Document Root (Web accessible)
│   ├── 📄 index.php                        
│   ├── 📄 .htaccess
│   │
│   ├── 📁 assets/
│   │   │
│   │   ├── 📁 css/
│   │   │   ├── 📄 global.css              # Global styles, CSS variables, resets
│   │   │   │
│   │   │   ├── 📁 components/             # Reusable component styles
│   │   │   │   ├── 📄 navbar.css
│   │   │   │   ├── 📄 product-card.css
│   │   │   │   ├── 📄 filter.css
│   │   │   │   ├── 📄 pagination.css
│   │   │   │   ├── 📄 toast.css
│   │   │   │   ├── 📄 modal.css
│   │   │   │   └── 📄 loader.css
│   │   │   │
│   │   │   └── 📁 pages/                  # Page-specific styles
│   │   │       ├── 📄 login.css
│   │   │       ├── 📄 register.css
│   │   │       ├── 📄 home.css          
│   │   │       ├── 📄 product-detail.css
│   │   │       ├── 📄 store-detail.css
│   │   │       ├── 📄 cart.css
│   │   │       ├── 📄 checkout.css
│   │   │       ├── 📄 order-history.css
│   │   │       ├── 📄 profile.css
│   │   │       ├── 📄 seller-dashboard.css
│   │   │       ├── 📄 seller-products.css
│   │   │       ├── 📄 seller-product-form.css
│   │   │       └── 📄 seller-orders.css
│   │   │
│   │   ├── 📁 js/
│   │   │   │
│   │   │   ├── 📁 utils/                  # Helper functions
│   │   │   │   ├── 📄 ajax.js       
│   │   │   │   ├── 📄 validation.js 
│   │   │   │   └── 📄 helpers.js    
│   │   │   │
│   │   │   ├── 📁 components/             # Reusable JS components
│   │   │   │   ├── 📄 navbar.js
│   │   │   │   ├── 📄 cart-badge.js
│   │   │   │   ├── 📄 search.js
│   │   │   │   ├── 📄 filter.js
│   │   │   │   ├── 📄 pagination.js
│   │   │   │   ├── 📄 toast.js
│   │   │   │   ├── 📄 modal.js
│   │   │   │   ├── 📄 loader.js
│   │   │   │   └── 📄 rich-text-editor.js
│   │   │   │
│   │   │   └── 📁 pages/                  # Page-specific JS
│   │   │       ├── 📄 login.js
│   │   │       ├── 📄 register.js
│   │   │       ├── 📄 home.js
│   │   │       ├── 📄 product-detail.js
│   │   │       ├── 📄 store-detail.js
│   │   │       ├── 📄 cart.js
│   │   │       ├── 📄 checkout.js
│   │   │       ├── 📄 order-history.js
│   │   │       ├── 📄 profile.js
│   │   │       ├── 📄 seller-dashboard.js
│   │   │       ├── 📄 seller-products.js
│   │   │       ├── 📄 seller-product-form.js
│   │   │       └── 📄 seller-orders.js
│   │   │
│   │   └── 📁 images/                     # Static images (logo, icons, etc)
│   │       └── 📄 logo.png
│   │
│   └── 📁 uploads/                         # User uploaded files (NOT in git)
│       ├── 📄 .htaccess                    
│       ├── 📄 .gitkeep                     
│       ├── 📁 products/                    # Product images
│       └── 📁 stores/                      # Store logos
│
├── 📁 src/                                 # Application Source Code
│   │
│   ├── 📁 config/                          # Configuration files
│   │   ├── 📄 database.php
│   │   └── 📄 app.php
│   │
│   ├── 📁 core/                            # Core framework classes
│   │   ├── 📄 Database.php                 
│   │   ├── 📄 Router.php                   
│   │   ├── 📄 Request.php                  
│   │   ├── 📄 Response.php                 
│   │   └── 📄 Session.php                 
│   │
│   ├── 📁 controllers/                     
│   │   ├── 📄 AuthController.php         
│   │   ├── 📄 BuyerController.php         
│   │   ├── 📄 ProductController.php      
│   │   ├── 📄 StoreController.php         
│   │   ├── 📄 CartController.php          
│   │   ├── 📄 OrderController.php          
│   │   └── 📄 SellerController.php     
│   │
│   ├── 📁 models/                          # Database models
│   │   ├── 📄 User.php              
│   │   ├── 📄 Store.php                  
│   │   ├── 📄 Product.php                
│   │   ├── 📄 Cart.php                   
│   │   ├── 📄 Order.php                  
│   │   └── 📄 Category.php               
│   │
│   ├── 📁 views/                           # HTML templates
│   │   │
│   │   ├── 📁 layouts/                     # Shared layout components
│   │   │   ├── 📄 header.php          
│   │   │   ├── 📄 navbar.php            
│   │   │   └── 📄 footer.php              
│   │   │
│   │   ├── 📁 auth/                        # Authentication pages
│   │   │   ├── 📄 login.php
│   │   │   └── 📄 register.php
│   │   │
│   │   ├── 📁 buyer/                       # Buyer pages
│   │   │   ├── 📄 home.php          
│   │   │   ├── 📄 product-detail.php
│   │   │   ├── 📄 store-detail.php        
│   │   │   ├── 📄 cart.php                
│   │   │   ├── 📄 checkout.php            
│   │   │   ├── 📄 order-history.php       
│   │   │   └── 📄 profile.php             
│   │   │
│   │   └── 📁 seller/                      # Seller pages
│   │       ├── 📄 dashboard.php           
│   │       ├── 📄 products.php         
│   │       ├── 📄 product-form.php         
│   │       └── 📄 orders.php              
│   │
│   ├── 📁 middlewares/                     # Request middlewares
│   │   ├── 📄 AuthMiddleware.php
│   │   └── 📄 RoleMiddleware.php
│   │
│   ├── 📁 utils/                           # Utility classes
│   │   ├── 📄 Validator.php               
│   │   ├── 📄 FileUpload.php              
│   │   └── 📄 Sanitizer.php               
│   │
│   └── 📁 database/                        # Database files
│       ├── 📄 schema.sql
│       └── 📄 seeds.sql
│
├── 📁 vendor/                              # Third-party libraries
│   └── 📁 quill/
│       ├── 📄 quill.min.js
│       └── 📄 quill.snow.css
│
└── 📁 docs/
    └── 📁 screenshots/
        ├── 📄 login.png
        ├── 📄 home-desktop.png
        ├── 📄 home-mobile.png
        └── ...
```

## Deskripsi Aplikasi

**Nimonspedia** adalah platform e-commerce yang menghubungkan pembeli dan penjual dalam satu ekosistem perdagangan digital. Dibangun dengan arsitektur MVC menggunakan PHP native dan PostgreSQL, platform ini menyediakan pengalaman berbelanja yang responsif dan fitur manajemen toko yang lengkap.


### Fitur Utama

#### 🛍️ Untuk Pembeli (Buyer)
- **Katalog & Pencarian**: Browse produk dengan search real-time, filter kategori, dan pagination
- **Keranjang Belanja**: Manajemen cart dinamis dengan AJAX, grouped by store
- **Checkout & Pembayaran**: Sistem saldo virtual untuk transaksi cepat dan aman
- **Riwayat Pesanan**: Tracking status pesanan dan konfirmasi penerimaan
- **Manajemen Profil**: Edit profil, ubah password, kelola alamat, dan top-up balance

#### 🏪 Untuk Penjual (Seller)
- **Dashboard Toko**: Statistik penjualan dan performa toko real-time
- **Manajemen Produk**: CRUD produk dengan rich text editor (Quill.js) dan upload gambar
- **Manajemen Pesanan**: Approve/reject order, set delivery time, auto refund system
- **Balance Tracking**: Pantau pemasukan dari transaksi yang disetujui

### Teknologi
- **Backend**: PHP Native (MVC), PostgreSQL
- **Frontend**: Vanilla JavaScript, Custom CSS
- **Infrastructure**: Docker & Docker Compose
- **Security**: Session management, middleware protection, CSRF validation

## Daftar Requirement
### Minimum Hardware
- **RAM**: 8 GB direkomendasikan
- **Network**: Koneksi internet buat download dependencies
### Operating System
- **Windows**: Windows 10/11 (64-bit) dengan WSL2
- **macOS**: macOS 10.15 (Catalina) atau lebih baru
- **Linux**: Ubuntu 20.04 LTS atau distribusi Linux modern lainnya

## Cara Instalasi

### 1. Install Docker & Docker Compose

#### Windows
1. Download **Docker Desktop** dari [https://www.docker.com/products/docker-desktop/](https://www.docker.com/products/docker-desktop/)
2. Install Docker Desktop
3. Aktifkan WSL 2 jika diminta
4. Restart komputer
5. Buka Docker Desktop dan tunggu sampai running
6. Verifikasi instalasi:
   ```bash
   docker --version
   docker-compose --version
   ```

#### macOS
1. Download Docker Desktop dari https://www.docker.com/products/docker-desktop/
2. Drag Docker.app ke Applications folder
3. Buka Docker dari Applications
4. Tunggu sampai Docker running (icon whale di menu bar)
5. Verifikasi instalasi:

  ```bash
   docker --version
   docker-compose --version
   ```
#### Linux (Ubuntu/Debian)
 ```bash
# Update package index
sudo apt-get update

# Install dependencies
sudo apt-get install ca-certificates curl gnupg lsb-release

# Add Docker's official GPG key
sudo mkdir -p /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg

# Set up repository
echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker Engine
sudo apt-get update
sudo apt-get install docker-ce docker-ce-cli containerd.io docker-compose-plugin

# Verifikasi instalasi
docker --version
docker compose version
 ```

### 2. Clone Repository
```bash
git clone https://github.com/Labpro-22/milestone-1-tugas-besar-if-3110-web-based-development-k02-11.git
cd Tubes
```

### 3. Build dan Run Container
```bash
docker-compose up --build
docker-compose down
```

#### Masalah Umum Docker
**Port sudah digunakan:**
```bash
# Ubah port di docker-compose.yml
# Ganti 8000:80 menjadi 8080:80 (misalnya)
```


## Cara Menjalankan Server

```bash
# Start server (di background)
docker-compose up -d --build

# View logs
docker-compose logs -f

# Stop server
docker-compose down -v
```

## Tangkapan Layar Aplikasi
**Login**

![Login](/ReadmeImages/TangkapanLayar/Login.png)

**Register**

![Register](/ReadmeImages/TangkapanLayar/Register.png)

**TopUp**

![TopUp](/ReadmeImages/TangkapanLayar/TopUp.png)

**ProfileBuyer**

![ProfileBuyer](/ReadmeImages/TangkapanLayar/ProfileBuyer.png)

**Balance**

![Balance](/ReadmeImages/TangkapanLayar/Balance.png)
**Dashboard Seller**

![DashboardSeller](/ReadmeImages/TangkapanLayar/DashboardSeller.png)

**Product Management**

![ProductManagement](/ReadmeImages/TangkapanLayar/ProductManagement.png)

**Order Management**

![OrderManagement](/ReadmeImages/TangkapanLayar/OrderManagement.png)

## Tangkapan Layar Lighthouse Sebelum Diubah

| Halaman | Screenshot | Nilai Lighthouse |
|---------|------------|------------------|
| **Login** | ![Login Before](ReadmeImages/Lighthouse/Before/login-screenshot.png) | ![Login Lighthouse Before](ReadmeImages/Lighthouse/Before/login-lighthouse.png) |
| **Register** | ![Register Before](ReadmeImages/Lighthouse/Before/register-screenshot.png) | ![Register Lighthouse Before](ReadmeImages/Lighthouse/Before/register-screenshot.png) |
| **Home (Desktop)** | ![Home Desktop Before](ReadmeImages/Lighthouse/Before/home-desktop-screenshot.png) | ![Home Desktop Lighthouse Before](ReadmeImages/Lighthouse/Before/home-desktop-lighthouse.png) |
| **Home (Mobile)** | ![Home Mobile Before](ReadmeImages/Lighthouse/Before/home-mobile-screenshot.png) | ![Home Mobile Lighthouse Before](ReadmeImages/Lighthouse/Before/home-mobile-lighthouse.png) |
| **Product Detail** | ![Product Detail Before](ReadmeImages/Lighthouse/Before/product-detail-screenshot.png) | ![Product Detail Lighthouse Before](ReadmeImages/Lighthouse/Before/product-detail-lighthouse.png) |
| **Cart** | ![Cart Before](ReadmeImages/Lighthouse/Before/cart-screenshot.png) | ![Cart Lighthouse Before](ReadmeImages/Lighthouse/Before/cart-lighthouse.png) |
| **Checkout** | ![Checkout Before](ReadmeImages/Lighthouse/Before/checkout-screenshot.png) | ![Checkout Lighthouse Before](ReadmeImages/Lighthouse/Before/checkout-lighthouse.png) |
| **Order History** | ![Order History Before](ReadmeImages/Lighthouse/Before/order-history-screenshot.png) | ![Order History Lighthouse Before](ReadmeImages/Lighthouse/Before/order-history-lighthouse.png) |
| **Profile** | ![Profile Before](ReadmeImages/Lighthouse/Before/profile-screenshot.png) | ![Profile Lighthouse Before](ReadmeImages/Lighthouse/Before/profile-lighthouse.png) |
| **Store Detail** | ![Store Detail Before](ReadmeImages/Lighthouse/Before/store-detail-screenshot.png) | ![Store Detail Lighthouse Before](ReadmeImages/Lighthouse/Before/store-detail-lighthouse.png) |
| **Seller Dashboard** | ![Seller Dashboard Before](ReadmeImages/Lighthouse/Before/seller-dashboard-screenshot.png) | ![Seller Dashboard Lighthouse Before](ReadmeImages/Lighthouse/Before/seller-dashboard-screenshot.png) |
| **Product Management** | ![Product Management Before](ReadmeImages/Lighthouse/Before/product-management.png) | ![Product Management Lighthouse Before](ReadmeImages/Lighthouse/Before/product-management.png) |
| **Product Form** | ![Product Form Before](ReadmeImages/Lighthouse/Before/product-form.png) | ![Product Form Lighthouse Before](ReadmeImages/Lighthouse/Before/product-form.png) |
| **Order Management** | ![Order Management Before](ReadmeImages/Lighthouse/Before/order-management.png) | ![Order Management Lighthouse Before](ReadmeImages/Lighthouse/Before/order-management.png) |
| **Buyer Balance** | ![Buyer Balance Before](ReadmeImages/Lighthouse/Before/buyer-balance.png) | ![Buyer Balance Lighthouse Before](ReadmeImages/Lighthouse/Before/buyer-balance.png) |


## Tangkapan Layar Lighthouse Setelah Diubah

| Halaman | Screenshot | Nilai Lighthouse |
|---------|------------|------------------|
| **Login** | ![Login After](ReadmeImages/Lighthouse/After/login-screenshot.png) | ![Login Lighthouse After](ReadmeImages/Lighthouse/After/login-lighthouse.png) |
| **Register** | ![Register After](ReadmeImages/Lighthouse/After/register-screenshot.png) | ![Register Lighthouse After](ReadmeImages/Lighthouse/After/register-screenshot.png) |
| **Home (Desktop)** | ![Home Desktop After](ReadmeImages/Lighthouse/After/home-desktop-screenshot.png) | ![Home Desktop Lighthouse After](ReadmeImages/Lighthouse/After/home-desktop-lighthouse.png) |
| **Home (Mobile)** | ![Home Mobile After](ReadmeImages/Lighthouse/After/home-mobile-screenshot.png) | ![Home Mobile Lighthouse After](ReadmeImages/Lighthouse/After/home-mobile-lighthouse.png) |
| **Product Detail** | ![Product Detail After](ReadmeImages/Lighthouse/After/product-detail-screenshot.png) | ![Product Detail Lighthouse After](ReadmeImages/Lighthouse/After/product-detail-lighthouse.png) |
| **Cart** | ![Cart After](ReadmeImages/Lighthouse/After/cart-screenshot.png) | ![Cart Lighthouse After](ReadmeImages/Lighthouse/After/cart-lighthouse.png) |
| **Checkout** | ![Checkout After](ReadmeImages/Lighthouse/After/checkout-screenshot.png) | ![Checkout Lighthouse After](ReadmeImages/Lighthouse/After/checkout-screenshot.png) |
| **Order History** | ![Order History After](ReadmeImages/Lighthouse/After/order-history-screenshot.png) | ![Order History Lighthouse After](ReadmeImages/Lighthouse/After/order-history-screenshot.png) |
| **Profile** | ![Profile After](ReadmeImages/Lighthouse/After/profile-screenshot.png) | ![Profile Lighthouse After](ReadmeImages/Lighthouse/After/profile-lighthouse.png) |
| **Store Detail** | ![Store Detail After](ReadmeImages/Lighthouse/After/store-detail-screenshot.png) | ![Store Detail Lighthouse After](ReadmeImages/Lighthouse/After/store-detail-lighthouse.png) |
| **Seller Dashboard** | ![Seller Dashboard After](ReadmeImages/Lighthouse/After/seller-dashboard-screenshot.png) | ![Seller Dashboard Lighthouse After](ReadmeImages/Lighthouse/After/seller-dashboard-screenshot.png) |
| **Product Management** | ![Product Management Before](ReadmeImages/Lighthouse/Before/product-management.png) | ![Product Management Lighthouse Before](ReadmeImages/Lighthouse/Before/product-management.png) |
| **Product Form** | ![Product Form Before](ReadmeImages/Lighthouse/Before/product-form.png) | ![Product Form Lighthouse Before](ReadmeImages/Lighthouse/Before/product-form.png) |
| **Order Management** | ![Order Management Before](ReadmeImages/Lighthouse/Before/order-management.png) | ![Order Management Lighthouse Before](ReadmeImages/Lighthouse/Before/order-management.png) |
| **Buyer Balance** | ![Buyer Balance Before](ReadmeImages/Lighthouse/Before/buyer-balance.png) | ![Buyer Balance Lighthouse Before](ReadmeImages/Lighthouse/Before/buyer-balance.png) |

---

**Catatan:** 
- Simpan screenshot halaman di: `ReadmeImages/Lighthouse/Before/` dan `ReadmeImages/Lighthouse/After/`
- Format nama: `[nama-halaman]-screenshot.png` untuk screenshot UI
- Format nama: `[nama-halaman]-lighthouse.png` untuk hasil Lighthouse audit
- Lighthouse audit mencakup: Performance, Accessibility, Best Practices, SEO


### Halaman dengan Peningkatan Aksesibilitas

#### 1. Dashboard (Penjual)
**Perubahan yang Dilakukan:**
- Mengkonversi tata letak dari berbasis div menjadi HTML semantik dengan tag `<main>`, `<header>`, dan `<section>`
- Mengubah kartu statistik dari `<h3>` menjadi `<p>` untuk nilai statistik agar hierarki heading tetap benar

**Dampak:** Meningkatkan navigasi pembaca layar dan struktur semantik untuk pemahaman hierarki halaman yang lebih baik.

#### 2. Halaman Checkout
**Perubahan yang Dilakukan:**
- Menambahkan `role="region"` dan `aria-label` pada kontainer item pesanan untuk konteks yang lebih baik
- Menambahkan `role="status"` dan `aria-live="polite"` pada indikator loading

#### 3. Halaman home deskop
**Perubahan yang Dilakukan:**
- Mengubah warna dari Product Rating Contrast dari fbbf4 menjadi #92400e 
- Mengubah warna dari Product Sold Contrast dari #9ca3afmenjadi #4b5563
- Mengubah label pada sort-label di home.php 
- Mengubah h3 menjadi h2 pada class filter-



#### 4. Halaman product detail
**Perubahan yang Dilakukan:**
- Mengubah warna pada bagian beranda di breadcrumb
- Mengubah warna rating
- Mengubah h3 menjadi h2 pada fontsize di description
- Menambah label pada product quantity

#### 5. Halaman Store detail
**Perubahan yang Dilakukan:**
- Add label for search input
- Add label to search button
- Change h3 to h2 for proper heading order
- Change h4 to h3 

#### 6. Halaman Cart detail
**Perubahan yang Dilakukan:**
- Add label to decrease button
- Add label for quantity input
- Add aria-label to increase button
- Change h3 to h2 for proper heading hierarchy
- Change h3 to h2
- Update item-price contrast
- Update store-total-price contrast




## Pembagian Tugas

| Fitur              | Bagian            | Anggota            |
|--------------------|-------------------|--------------------|
| **Login**          | Server-side (PHP) | 13523104, 13523088|
|                    | Client-side (HTML, CSS, JS) | 13523104 |
| **Register**       | Server-side (PHP) | 13523104           |
|                    | Client-side (HTML, CSS, JS) | 13523104           |
| **Profile Management** | Server-side (PHP) | 13523104, 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523104           |
| **Balance & Top-up** | Server-side (PHP) | 13523020, 13523104           |
|                    | Client-side (HTML, CSS, JS) | 13523020, 13523104           |
| **Product Discovery** | Server-side (PHP) | 13523020           |
|                    | Client-side (HTML, CSS, JS) | 13523020           |
| **Product Detail** | Server-side (PHP) | 13523020           |
|                    | Client-side (HTML, CSS, JS) | 13523020           |
| **Store Detail**   | Server-side (PHP) | 13523020           |
|                    | Client-side (HTML, CSS, JS) | 13523020           |
| **Shopping Cart**  | Server-side (PHP) | 13523020           |
|                    | Client-side (HTML, CSS, JS) | 13523020           |
| **Checkout**       | Server-side (PHP) | 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523088           |
| **Order History (Buyer)** | Server-side (PHP) | 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523088           |
| **Seller Dashboard** | Server-side (PHP) | 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523088           |
| **Product Management (Seller)** | Server-side (PHP) | 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523088           |
| **Order Management (Seller)** | Server-side (PHP) | 13523088           |
|                    | Client-side (HTML, CSS, JS) | 13523088           |
| **Core Infrastructure** | Database, Router, Session | 13523104, 13523088 |
| **Shared Components** | Toast, Modal, Loader, AJAX Utils | 13523104, 13523088 |
| **Database Schema & Seeds** | SQL Schema & Initial Data | 13523088, 13523020, 13523104 |

---

### Detail Pembagian per Anggota

#### **Anggota 1 (13523104) - Auth, Profile & Shared Infrastructure**

**Backend:**
- AuthController (login, register, logout)
- ProfileController (showProfile, updateProfile, changePassword, topUpBalance)
- User Model (create, findByEmail, findById, updateProfile, updatePassword, addBalance, decreaseBalance)
- Session Management
- AuthMiddleware & RoleMiddleware
- Core Infrastructure (autoload, Router, Database connection)

**Frontend:**
- Login & Register pages (HTML, CSS, JS)
- Profile page (HTML, CSS, JS)
- Balance page & Top-up modal
- Shared components: Toast, Modal, Loader
- Utility functions: ajax.js

---

#### **Anggota 2 (13523020) - Products, Cart & Store**

**Backend:**
- ProductController (index, show, search, filter, apiIndex, apiSuggestions)
- Product Model (getAll, search, filter, paginate, findById, getByCategory)
- Category Model (getAll, findById)
- StoreController (show, getProducts)
- Store Model (findById, getProducts)
- CartController (index, add, update, delete, getCount)
- Cart Model (getByBuyer, add, update, delete, groupByStore, clearByBuyer)

**Frontend:**
- Product Discovery/Home page (HTML, CSS, JS)
- Product Detail page (HTML, CSS, JS)
- Store Detail page (HTML, CSS, JS)
- Shopping Cart page (HTML, CSS, JS)
- Components: product-card, filter, pagination, search, cart-badge
- Database Seeds untuk Products & Categories

---

#### **Anggota 3 (13523088) - Orders, Seller & Infrastructure**

**Backend:**
- OrderController (showCheckout, processCheckout, buyerOrders, sellerOrders, confirmReceived, approve, reject, setDelivery)
- Order Model (create, createOrderItems, getByBuyer, getBySeller, filterByStatus, updateStatus, approve, reject, refundBuyer)
- SellerController (dashboard, updateStore, showProducts, storeProduct, updateProduct, deleteProduct)
- Product Model - Write operations (create, update, softDelete, decreaseStock, getByStore)
- Store Model - Management (create, update, getStats)
- Utilities: FileUpload, Sanitizer
- Core Infrastructure (Router, Database connection)

**Frontend:**
- Checkout page (HTML, CSS, JS)
- Order History - Buyer (HTML, CSS, JS)
- Seller Dashboard (HTML, CSS, JS)
- Product Management - Seller (HTML, CSS, JS)
- Product Form - Add/Edit (HTML, CSS, JS)
- Order Management - Seller (HTML, CSS, JS)
- Rich Text Editor integration (Quill.js)
- Database Schema & Seeds untuk Orders & Stores
- Utility functions: ajax.js


---

### Ringkasan Fokus per Anggota

- **13523104**: Authentication, User Profile, Balance Management, Shared Frontend Components
- **13523020**: Product Catalog, Shopping Cart, Store Pages, Product Discovery UI
- **13523088**: Order System, Seller Features, Checkout Flow, Database Infrastructure, Shared Frontend 
