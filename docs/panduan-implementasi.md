# Panduan Implementasi Aplikasi POS Singgah Ngopi

**Stack:** Laravel 13 · Livewire 4 (class-based) · Tailwind CSS · MySQL  
**Pola:** MVC · DB::transaction() untuk kasir · Route::resource() untuk CRUD  
**Prinsip:** Dokumentasi Bab 3 adalah blueprint — implementasi mengikuti dokumen, bukan sebaliknya

---

## Daftar Isi

1. [Fase 0 — Fondasi & Database](#fase-0--fondasi--database)
2. [Fase 1 — Autentikasi](#fase-1--autentikasi)
3. [Fase 2 — Manajemen Kategori & Produk](#fase-2--manajemen-kategori--produk)
4. [Fase 3 — Manajemen Bahan Baku & Resep](#fase-3--manajemen-bahan-baku--resep)
5. [Fase 4 — Kasir & Transaksi](#fase-4--kasir--transaksi)
6. [Fase 5 — Laporan & Dashboard](#fase-5--laporan--dashboard)
7. [Fase 6 — Landing Page](#fase-6--landing-page)
8. [Fase 7 — Penyempurnaan & Persiapan Pengujian](#fase-7--penyempurnaan--persiapan-pengujian)
9. [Referensi Cepat](#referensi-cepat)

---

## FASE 0 — Fondasi & Database

**Target:** Project bersih, 8 tabel terbentuk, data dummy siap.

### Langkah 0.1 — Buat Project Baru

```bash
laravel new singgah-ngopi
cd singgah-ngopi
```

> Jangan modifikasi project lama. Project lama hanya dibuka sebagai referensi logika.

### Langkah 0.2 — Install Livewire 4

```bash
composer require livewire/livewire
```

Livewire 4 tidak memerlukan konfigurasi tambahan (zero-config). Asset CSS/JS di-inject otomatis.

### Langkah 0.3 — Konfigurasi .env

```env
APP_NAME="Singgah Ngopi"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=singgah_ngopi
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong bernama `singgah_ngopi` di MySQL/phpMyAdmin.

### Langkah 0.4 — Buat Migration (urutan wajib diikuti karena foreign key)

Buat migration dalam urutan berikut:

```bash
php artisan make:migration create_users_table          # sudah ada default Laravel
php artisan make:migration create_categories_table
php artisan make:migration create_products_table
php artisan make:migration create_ingredients_table
php artisan make:migration create_recipes_table
php artisan make:migration create_transactions_table
php artisan make:migration create_transaction_details_table
php artisan make:migration create_shop_profiles_table
```

**Struktur tiap migration:**

`users` — sudah ada bawaan Laravel, hapus kolom `email_verified_at` jika tidak diperlukan.

`categories`:

```php
$table->id();
$table->string('name');
$table->timestamps();
```

`products`:

```php
$table->id();
$table->foreignId('category_id')->constrained()->cascadeOnDelete();
$table->string('name');
$table->text('description')->nullable();
$table->decimal('price', 10, 2);
$table->string('image')->nullable();
$table->boolean('is_active')->default(true);
$table->timestamps();
```

`ingredients`:

```php
$table->id();
$table->string('name');
$table->string('unit');       // satuan: gram, ml, buah, dll
$table->decimal('stock', 10, 2)->default(0);
$table->decimal('min_stock', 10, 2)->default(0); // threshold peringatan
$table->timestamps();
```

`recipes` — tabel penghubung many-to-many products ↔ ingredients:

```php
$table->id();
$table->foreignId('product_id')->constrained()->cascadeOnDelete();
$table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
$table->decimal('quantity', 10, 2); // jumlah bahan per 1 porsi produk
$table->timestamps();
```

`transactions`:

```php
$table->id();
$table->string('invoice_number')->unique();
$table->decimal('total_amount', 10, 2);
$table->decimal('paid_amount', 10, 2);
$table->decimal('change_amount', 10, 2);
$table->timestamp('transaction_date')->useCurrent();
$table->timestamps();
```

`transaction_details`:

```php
$table->id();
$table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
$table->foreignId('product_id')->constrained();
$table->string('product_name');    // snapshot nama produk saat transaksi
$table->decimal('price', 10, 2);   // snapshot harga saat transaksi
$table->integer('quantity');
$table->decimal('subtotal', 10, 2);
$table->timestamps();
```

> **Kenapa snapshot nama & harga?** Jika produk diedit atau dihapus di masa depan, riwayat transaksi tetap mencatat data yang benar pada saat transaksi terjadi.

`shop_profiles`:

```php
$table->id();
$table->string('shop_name');
$table->text('description')->nullable();
$table->string('address')->nullable();
$table->string('phone')->nullable();
$table->string('instagram')->nullable();
$table->string('tiktok')->nullable();
$table->string('whatsapp')->nullable();
$table->string('open_hours')->nullable();
$table->string('logo')->nullable();
$table->timestamps();
```

### Langkah 0.5 — Jalankan Migration

```bash
php artisan migrate
```

Pastikan semua 8 tabel terbentuk tanpa error sebelum lanjut.

### Langkah 0.6 — Buat Seeder

```bash
php artisan make:seeder DatabaseSeeder
```

Isi minimal untuk pengembangan:

- 1 user (pemilik)
- 3 kategori (Minuman Kopi, Minuman Non-Kopi, Makanan)
- 5 produk
- 5 bahan baku
- Resep untuk masing-masing produk
- 1 baris shop_profiles

```bash
php artisan db:seed
```

### Checklist Fase 0

- [ ] Project Laravel baru berjalan di lokal
- [ ] Livewire 4 terinstall
- [ ] 8 tabel terbentuk di database
- [ ] `php artisan migrate` berjalan tanpa error
- [ ] Data dummy tersedia via seeder

---

## FASE 1 — Autentikasi

**Target:** Login/logout berfungsi. Semua halaman admin terlindungi.

> **Catatan dokumen:** Sistem menggunakan 1 aktor (Pemilik). Tidak ada multi-role. Gunakan middleware `auth` bawaan Laravel tanpa modifikasi.

### Langkah 1.1 — Buat AuthController

```bash
php artisan make:controller AuthController
```

Method yang dibutuhkan:

- `showLogin()` — tampilkan form login
- `login()` — proses login dengan validasi
- `logout()` — proses logout

### Langkah 1.2 — Buat View Login

Buat file: `resources/views/auth/login.blade.php`

Elemen wajib:

- Form dengan `action="{{ route('login') }}"` method POST
- Input `email` / `username`
- Input `password`
- Tampilkan `$errors` jika ada
- Tombol submit

### Langkah 1.3 — Daftarkan Route Auth

Di `routes/web.php`:

```php
// Route publik
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua route admin dibungkus middleware auth
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ... route lain ditambahkan di fase berikutnya
});
```

### Langkah 1.4 — Buat Layout Utama

Buat file: `resources/views/layouts/app.blade.php`

Layout ini digunakan oleh semua halaman admin. Berisi:

- `<head>` dengan Tailwind CSS CDN atau build
- Sidebar / navbar navigasi
- `@yield('content')` atau `{{ $slot }}` untuk konten halaman
- `@livewireScripts` di bagian bawah body

### Langkah 1.5 — Uji Autentikasi

- [ ] Akses `/dashboard` tanpa login → redirect ke `/login`
- [ ] Login dengan kredensial salah → muncul pesan error
- [ ] Login dengan kredensial benar → masuk ke dashboard
- [ ] Klik logout → kembali ke halaman login

---

## FASE 2 — Manajemen Kategori & Produk

**Target:** CRUD kategori dan produk berfungsi lengkap dengan validasi.

### Langkah 2.1 — Buat Model

```bash
php artisan make:model Category
php artisan make:model Product
```

`Category.php`:

```php
protected $fillable = ['name'];

public function products()
{
    return $this->hasMany(Product::class);
}
```

`Product.php`:

```php
protected $fillable = ['category_id', 'name', 'description', 'price', 'image', 'is_active'];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function recipes()
{
    return $this->hasMany(Recipe::class);
}
```

### Langkah 2.2 — Buat Controller

```bash
php artisan make:controller CategoryController --resource
php artisan make:controller ProductController --resource
```

Flag `--resource` otomatis membuat method: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`.

### Langkah 2.3 — Daftarkan Route Resource

Di dalam group `middleware('auth')`:

```php
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
```

### Langkah 2.4 — Buat View

Untuk setiap resource, buat:

- `index.blade.php` — tabel daftar data + tombol tambah/edit/hapus
- `create.blade.php` — form tambah
- `edit.blade.php` — form edit (pre-filled dengan data existing)

### Langkah 2.5 — Implementasi Validasi

Di `store()` dan `update()` pada masing-masing controller:

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',
    // tambahkan rule lain sesuai kolom
]);
```

### Checklist Fase 2

- [ ] Tambah kategori → tersimpan di database
- [ ] Edit kategori → data terupdate
- [ ] Hapus kategori → terhapus (perhatikan: produk dengan kategori ini ikut terhapus karena `cascadeOnDelete`)
- [ ] Tambah produk dengan kategori → tersimpan
- [ ] Input harga bukan angka → muncul pesan error validasi
- [ ] Edit dan hapus produk berfungsi

---

## FASE 3 — Manajemen Bahan Baku & Resep

**Target:** Stok bahan baku dan komposisi resep per produk bisa dikelola.

> **Ini fitur yang tidak ada di codebase lama.** Bangun dari nol. Jangan terburu-buru lanjut ke Fase 4 sebelum relasi resep benar-benar teruji.

### Langkah 3.1 — Buat Model

```bash
php artisan make:model Ingredient
php artisan make:model Recipe
```

`Ingredient.php`:

```php
protected $fillable = ['name', 'unit', 'stock', 'min_stock'];

public function recipes()
{
    return $this->hasMany(Recipe::class);
}
```

`Recipe.php`:

```php
protected $fillable = ['product_id', 'ingredient_id', 'quantity'];

public function product()
{
    return $this->belongsTo(Product::class);
}

public function ingredient()
{
    return $this->belongsTo(Ingredient::class);
}
```

### Langkah 3.2 — Buat Controller Bahan Baku

```bash
php artisan make:controller IngredientController --resource
```

Implementasi CRUD standar: tambah, edit, hapus, tampilkan daftar bahan baku beserta stok saat ini.

### Langkah 3.3 — Buat Controller Resep

```bash
php artisan make:controller RecipeController
```

Method yang dibutuhkan:

- `index($productId)` — tampilkan daftar bahan baku untuk produk tertentu
- `store($productId)` — tambah bahan baku ke resep produk
- `update($id)` — ubah kuantitas bahan dalam resep
- `destroy($id)` — hapus satu bahan dari resep

### Langkah 3.4 — Logika Penting: Validasi Stok Cukup

Sebelum transaksi diproses (akan dipakai di Fase 4), buat helper method di `Product` model untuk mengecek apakah stok semua bahan baku mencukupi untuk sejumlah porsi:

```php
// Di Product.php
public function hasEnoughStock(int $quantity): bool
{
    foreach ($this->recipes as $recipe) {
        $required = $recipe->quantity * $quantity;
        if ($recipe->ingredient->stock < $required) {
            return false;
        }
    }
    return true;
}
```

### Checklist Fase 3

- [ ] Tambah bahan baku dengan satuan dan stok awal → tersimpan
- [ ] Edit stok bahan baku → terupdate
- [ ] Buka halaman resep untuk produk tertentu → tampil daftar bahan baku
- [ ] Tambah bahan baku ke resep dengan kuantitas → tersimpan
- [ ] Edit kuantitas bahan dalam resep → terupdate
- [ ] Hapus satu bahan dari resep → terhapus, bahan lain tidak terpengaruh
- [ ] Method `hasEnoughStock()` mengembalikan `false` jika stok kurang

---

## FASE 4 — Kasir & Transaksi

**Target:** Transaksi tercatat lengkap, stok terpotong otomatis sesuai resep.

> **Fase paling kompleks.** Jangan lanjut sebelum Fase 3 benar-benar lulus semua checklist.

### Langkah 4.1 — Buat Livewire Component Kasir

```bash
php artisan make:livewire Kasir
```

Ini menghasilkan dua file:

- `app/Livewire/Kasir.php` — class component
- `resources/views/livewire/kasir.blade.php` — view component

### Langkah 4.2 — Property dan Method di Kasir.php

Property yang dibutuhkan:

```php
public $cart = [];           // keranjang belanja: array of ['product_id', 'name', 'price', 'qty', 'subtotal']
public $search = '';         // filter pencarian produk
public $paidAmount = 0;      // jumlah uang yang dibayar
public $changeAmount = 0;    // kembalian
```

Method yang dibutuhkan:

- `getProductsProperty()` — computed property, ambil produk aktif (filter by $search)
- `addToCart($productId)` — tambah produk ke keranjang atau increment qty
- `removeFromCart($productId)` — hapus produk dari keranjang
- `updateQty($productId, $qty)` — ubah jumlah item di keranjang
- `getTotalProperty()` — computed property, hitung total belanja
- `calculateChange()` — hitung kembalian berdasarkan `$paidAmount`
- `processPayment()` — proses pembayaran (lihat detail di bawah)
- `cancelTransaction()` — kosongkan keranjang

### Langkah 4.3 — Logika processPayment() dengan DB::transaction

```php
public function processPayment()
{
    // 1. Validasi keranjang tidak kosong
    if (empty($this->cart)) {
        // tampilkan error
        return;
    }

    // 2. Validasi uang bayar mencukupi
    if ($this->paidAmount < $this->total) {
        // tampilkan error
        return;
    }

    // 3. Validasi stok semua produk mencukupi
    foreach ($this->cart as $item) {
        $product = Product::with('recipes.ingredient')->find($item['product_id']);
        if (!$product->hasEnoughStock($item['qty'])) {
            // tampilkan error: stok bahan baku tidak cukup untuk produk X
            return;
        }
    }

    // 4. Proses dalam satu transaksi database — semua atau tidak sama sekali
    DB::transaction(function () {
        // a. Simpan transaksi
        $transaction = Transaction::create([
            'invoice_number' => 'INV-' . date('YmdHis'),
            'total_amount'   => $this->total,
            'paid_amount'    => $this->paidAmount,
            'change_amount'  => $this->changeAmount,
        ]);

        foreach ($this->cart as $item) {
            // b. Simpan detail transaksi (snapshot nama & harga)
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id'     => $item['product_id'],
                'product_name'   => $item['name'],
                'price'          => $item['price'],
                'quantity'       => $item['qty'],
                'subtotal'       => $item['subtotal'],
            ]);

            // c. Kurangi stok bahan baku sesuai resep
            $recipes = Recipe::where('product_id', $item['product_id'])->get();
            foreach ($recipes as $recipe) {
                Ingredient::where('id', $recipe->ingredient_id)
                    ->decrement('stock', $recipe->quantity * $item['qty']);
            }
        }
    });

    // 5. Reset keranjang setelah berhasil
    $this->cart = [];
    $this->paidAmount = 0;
    $this->changeAmount = 0;

    // 6. Tampilkan notifikasi sukses / arahkan ke struk
}
```

### Langkah 4.4 — Daftarkan Route Kasir

```php
// Di dalam group middleware('auth')
Route::get('/kasir', Kasir::class)->name('kasir');
```

Livewire 4 mendukung full-page component — component langsung menjadi halaman tanpa controller terpisah.

### Langkah 4.5 — Riwayat Transaksi

```bash
php artisan make:controller TransactionController
```

Method:

- `index()` — tampilkan daftar semua transaksi dengan pagination
- `show($id)` — tampilkan detail satu transaksi (struk)

### Checklist Fase 4

- [ ] Halaman kasir menampilkan daftar produk aktif
- [ ] Klik produk → masuk keranjang
- [ ] Klik produk yang sudah ada di keranjang → qty bertambah
- [ ] Ubah qty manual di keranjang → total terupdate
- [ ] Hapus item dari keranjang → item hilang, total terupdate
- [ ] Input nominal bayar → kembalian dihitung otomatis
- [ ] Bayar dengan uang kurang → muncul pesan error
- [ ] Transaksi berhasil → cek tabel `transactions` ada 1 baris baru
- [ ] Cek tabel `transaction_details` → ada baris sesuai item di keranjang
- [ ] Cek tabel `ingredients` → stok terpotong sesuai resep × qty
- [ ] Halaman riwayat transaksi → menampilkan semua transaksi

---

## FASE 5 — Laporan & Dashboard

**Target:** Data penjualan bisa dilihat secara agregat di laporan dan dashboard.

> **Catatan dokumen (3.4.5):** Dashboard dan Laporan Penjualan adalah dua halaman terpisah.

### Langkah 5.1 — Dashboard

```bash
php artisan make:controller DashboardController
```

Data yang ditampilkan (sesuai dokumen 3.4.5):

- Total penjualan hari ini → `Transaction::whereDate('transaction_date', today())->sum('total_amount')`
- Jumlah transaksi hari ini → `Transaction::whereDate('transaction_date', today())->count()`
- Peringatan stok bahan baku menipis → `Ingredient::where('stock', '<=', DB::raw('min_stock'))->get()`

### Langkah 5.2 — Laporan Penjualan

```bash
php artisan make:controller ReportController
```

Fitur:

- Filter rentang tanggal (dari — sampai)
- Tabel daftar transaksi dalam rentang tersebut
- Total pendapatan periode tersebut
- Query contoh:

```php
$transactions = Transaction::whereBetween('transaction_date', [$startDate, $endDate])
    ->with('details')
    ->orderBy('transaction_date', 'desc')
    ->get();

$totalRevenue = $transactions->sum('total_amount');
```

### Checklist Fase 5

- [ ] Dashboard menampilkan total penjualan hari ini dengan benar
- [ ] Dashboard menampilkan jumlah transaksi hari ini
- [ ] Dashboard menampilkan daftar bahan baku yang stoknya di bawah minimum
- [ ] Laporan: filter tanggal → hanya transaksi dalam rentang yang muncul
- [ ] Laporan: total pendapatan sesuai dengan jumlah transaksi yang tampil

---

## FASE 6 — Landing Page

**Target:** Halaman publik menampilkan data dari tabel `shop_profiles`.

> **Catatan dokumen (3.4.5 & Bab 1):** Seluruh konten landing page bersumber dari tabel `shop_profiles` yang dikelola melalui panel admin. Landing page dapat diakses publik tanpa login.

### Langkah 6.1 — Buat Model & Seeder

```bash
php artisan make:model ShopProfile
```

```php
protected $fillable = [
    'shop_name', 'description', 'address', 'phone',
    'instagram', 'tiktok', 'whatsapp', 'open_hours', 'logo'
];
```

Pastikan seeder sudah mengisi 1 baris data di tabel `shop_profiles`.

### Langkah 6.2 — Buat Controller

```bash
php artisan make:controller ShopProfileController
```

Method:

- `public()` — ambil data `ShopProfile::first()`, render view landing page (route publik, tanpa auth)
- `edit()` — tampilkan form edit profil toko (route admin, butuh auth)
- `update()` — simpan perubahan profil toko

### Langkah 6.3 — Daftarkan Route

```php
// Route PUBLIK — di luar group middleware auth
Route::get('/', [ShopProfileController::class, 'public'])->name('landing');

// Route ADMIN — di dalam group middleware auth
Route::get('/shop-profile/edit', [ShopProfileController::class, 'edit'])->name('shop-profile.edit');
Route::put('/shop-profile', [ShopProfileController::class, 'update'])->name('shop-profile.update');
```

### Langkah 6.4 — Buat View Landing Page

Buat file: `resources/views/landing.blade.php`

Ini adalah halaman **terpisah dari layout admin**. Tidak perlu sidebar/navbar admin. Tampilkan:

- Nama toko dan deskripsi
- Jam buka
- Kontak (WhatsApp, Instagram, TikTok)
- Alamat

### Checklist Fase 6

- [ ] Akses `/` tanpa login → landing page tampil
- [ ] Data toko tampil sesuai isi tabel `shop_profiles`
- [ ] Edit profil toko di admin → simpan
- [ ] Buka kembali landing page → data terupdate

---

## FASE 7 — Penyempurnaan & Persiapan Pengujian

**Target:** Sistem siap diuji Black Box dan SUS.

### Langkah 7.1 — Konsistensi UI

- Pastikan semua halaman menggunakan layout yang sama (`layouts/app.blade.php`)
- Navbar menampilkan menu: Dashboard, Kasir, Produk, Kategori, Bahan Baku, Resep, Transaksi, Laporan, Profil Toko
- Halaman aktif ditandai di navigasi (highlight menu yang sedang dibuka)

### Langkah 7.2 — Validasi Menyeluruh

Periksa semua form memiliki:

- Validasi di sisi server (bukan hanya `required` di HTML)
- Pesan error yang jelas dan spesifik (`@error('field_name')`)
- Tidak ada form yang bisa disubmit dengan data kosong

### Langkah 7.3 — Edge Case yang Wajib Ditangani

| Situasi                              | Penanganan yang diharapkan                                 |
| ------------------------------------ | ---------------------------------------------------------- |
| Produk tanpa resep ditambah ke kasir | Transaksi tetap bisa diproses, stok tidak dipotong         |
| Stok bahan baku 0, produk dipesan    | Muncul pesan error, transaksi dibatalkan                   |
| Hapus kategori yang punya produk     | Produk ikut terhapus (cascade) — atau tampilkan konfirmasi |
| Hapus produk yang ada di resep       | Resep ikut terhapus (cascade)                              |
| Bayar dengan nilai 0                 | Validasi menolak                                           |

### Langkah 7.4 — Review Final Terhadap Dokumen

Cocokkan satu per satu dengan dokumen Bab 3:

- [ ] 9 use case di dokumen 3.4.1 → semua sudah diimplementasi?
    1. Login ✓
    2. Kelola Produk ✓
    3. Kelola Kategori ✓
    4. Kelola Bahan Baku ✓
    5. Kelola Resep ✓
    6. Proses Transaksi Kasir ✓
    7. Lihat Riwayat Transaksi ✓
    8. Lihat Laporan Penjualan ✓
    9. Kelola Landing Page ✓
- [ ] 8 tabel di ERD (3.4.3) → semua ada di database?
- [ ] Alur activity diagram login (3.4.2) → diimplementasi di AuthController?
- [ ] Alur activity diagram kasir (3.4.2) → diimplementasi di Livewire Kasir?
- [ ] Kebutuhan non-fungsional (3.3.5) → antarmuka sederhana, login terlindungi, tidak kehilangan data, bisa diakses dari smartphone?

### Langkah 7.5 — Persiapan Data untuk Pengujian

Pastikan seeder menghasilkan data yang representatif:

- Minimal 3 kategori
- Minimal 5 produk aktif dengan harga bervariasi
- Minimal 5 bahan baku dengan stok realistis
- Resep lengkap untuk setiap produk
- 1 data shop_profiles yang lengkap

---

## Referensi Cepat

### Perintah Artisan yang Sering Dipakai

```bash
# Jalankan server lokal
php artisan serve

# Buat file sekaligus
php artisan make:model NamaModel -mc    # model + migration + controller

# Reset dan isi ulang database
php artisan migrate:fresh --seed

# Buat Livewire component
php artisan make:livewire NamaComponent

# Clear cache saat ada perubahan config
php artisan config:clear
php artisan view:clear
php artisan cache:clear
```

### Struktur File Penting

```
app/
├── Http/Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── CategoryController.php
│   ├── ProductController.php
│   ├── IngredientController.php
│   ├── RecipeController.php
│   ├── TransactionController.php
│   ├── ReportController.php
│   └── ShopProfileController.php
├── Livewire/
│   └── Kasir.php                    ← satu-satunya Livewire component
└── Models/
    ├── User.php
    ├── Category.php
    ├── Product.php
    ├── Ingredient.php
    ├── Recipe.php
    ├── Transaction.php
    ├── TransactionDetail.php
    └── ShopProfile.php

resources/views/
├── auth/login.blade.php
├── layouts/app.blade.php            ← layout utama admin
├── landing.blade.php                ← halaman publik (tanpa layout admin)
├── dashboard/index.blade.php
├── categories/{index,create,edit}.blade.php
├── products/{index,create,edit}.blade.php
├── ingredients/{index,create,edit}.blade.php
├── recipes/index.blade.php
├── transactions/{index,show}.blade.php
├── reports/index.blade.php
├── shop-profile/edit.blade.php
└── livewire/kasir.blade.php

routes/web.php
```

### Urutan Dependensi Antar Fase

```
Fase 0 (Fondasi)
    └── Fase 1 (Auth)
            └── Fase 2 (Produk & Kategori)
                    └── Fase 3 (Bahan Baku & Resep)  ← JANGAN lewati ini
                                └── Fase 4 (Kasir)
                                        ├── Fase 5 (Laporan & Dashboard)
                                        └── Fase 6 (Landing Page)
                                                └── Fase 7 (Penyempurnaan)
```

> **Aturan:** Jangan lanjut ke fase berikutnya sebelum semua checklist fase saat ini lulus.

---

_Dokumen ini adalah panduan implementasi internal — bukan bagian dari skripsi._  
_Referensi codebase lama hanya untuk logika, bukan copy-paste._
