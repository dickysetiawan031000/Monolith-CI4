# Aplikasi CodeIgniter-4

Aplikasi ini dibangun menggunakan CodeIgniter 4, dengan fitur CRUD untuk **Product** dan **Category**. Aplikasi ini juga menampilkan penggunaan **AJAX dan DataTables** pada fitur Product, serta menggunakan **JOIN** untuk mengambil data relasi antara Product dan Category.

## Fitur

### Product
- Create, Read, Update, Delete (CRUD)
- Modal Form menggunakan AJAX
- Tabel interaktif menggunakan DataTables
- Relasi ke Category dengan JOIN

### Category
- Create, Read, Update, Delete (CRUD)
- Form sederhana tanpa AJAX

## Teknologi
- Backend: CodeIgniter 4 (Monolith)
- Frontend: Tailwind CSS, jQuery, DataTables
- Database: MySQL
- AJAX: Untuk fitur Product

## Cara Menjalankan

### 1. Clone Repositori
```bash
git clone https://github.com/dickysetiawan031000/Monolith-CI4.git

cd nama-repo
```

### 2. Salin dan Sesuaikan `.env`
```bash
cp env .env
```
Edit konfigurasi database:
```
database.default.hostname = localhost
database.default.database = database_ci4
database.default.username = root
database.default.password = root
database.default.DBDriver = MySQLi
```

### 3. Migrate Table
```bash
php spark migrate
```

### 4. Jalankan Development Server
```bash
php spark serve
```

Akses aplikasi di `http://localhost:8080`

## Struktur Folder Penting
```
app/
├── Controllers/
│   └── ProductController.php
│   └── CategoryController.php
├── Models/
│   └── ProductModel.php
│   └── CategoryModel.php
├── Views/
│   └── product/
│   └── category/
public/
├── js/
│   └── product.js
│   └── category.js
```

---


© 2025 - Dicky Setiawan
