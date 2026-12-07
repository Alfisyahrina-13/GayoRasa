# Dokumentasi Perancangan GayoRasa

## 1. Panduan Figma

Figma tidak dapat dibuat otomatis dari sini, jadi berikut spesifikasi siap dibangun.

**Warna (buat sebagai Color Styles)**

| Nama | Hex | Pemakaian |
|---|---|---|
| Forest | #1F4D3A | tombol utama, judul |
| Forest Dark | #143225 | navbar, hero, sidebar admin |
| Cream | #F6EFE0 | latar halaman |
| Cream Deep | #EADFC6 | badge, header tabel |
| Coffee | #5A3A27 | teks sekunder, border |
| Coffee Dark | #2B1D14 | teks utama, footer |
| Gold | #C9A24B | aksen, menu aktif, tombol hero |
| Gold Soft | #E6D3A3 | logo, judul di atas gelap |
| White | #FFFFFF | kartu, tabel |

**Tipografi (Text Styles):** Fraunces Bold untuk judul (H1 56/64, H2 30/38, H3 18/26); Figtree Regular/Medium untuk isi (16/26), caption 12/16.

**Grid:** desktop 1440 (container 1152, 12 kolom, gutter 24); tablet 768 (8 kolom); mobile 375 (4 kolom, margin 16). Jarak kelipatan 8.

**Motif khas:** pola belah ketupat bergaya kerawang, garis emas 1,2 px, ukuran ubin 48 px (lihat `.kerawang-bg` di `partials/head.blade.php`). Dipakai di hero, header halaman, dan placeholder gambar.

**Komponen (Auto Layout + Variants):** Navbar (Default/Active/Mobile-open), Button (Primary/Secondary/Gold × Default/Hover/Focus), Card (Kuliner/Budaya/Wisata/Kerajinan/Artikel/Agenda), Badge kategori, Search bar + Select filter, Breadcrumb, Pagination, Footer, Sidebar admin, Table row, Form field (Default/Error), Alert (Success/Error).

**Frame (tiap halaman × Desktop/Tablet/Mobile):** Beranda, Kuliner, Detail Kuliner, Budaya, Detail Budaya, Wisata, Detail Wisata, Kerajinan, Artikel, Agenda, Tentang Kami, Login Admin, Dashboard Admin (+ Tabel, Form Tambah/Ubah).

**Prototype:** Beranda → klik tombol "Jelajahi Sekarang" → Kuliner → klik kartu → Detail Kuliner (Smart Animate, 200 ms). Navbar menghubungkan semua halaman publik; "Masuk admin" di footer → Login → Dashboard → Kelola → Form.

## 2. Analisis Kebutuhan

**Fungsional:** tampil data kuliner/budaya/wisata/kerajinan/artikel/agenda dari MySQL; pencarian dan filter kategori; login-logout admin; CRUD semua data; upload dan hapus gambar; statistik dashboard.
**Nonfungsional:** responsif; password di-hash (bcrypt); halaman admin dilindungi middleware `admin`; validasi input server-side; upload dibatasi jpg/png/webp ≤ 2 MB; login dibatasi 5 percobaan/menit; query memakai Eloquent (aman dari SQL injection); pagination untuk performa.

## 3. ERD

```mermaid
erDiagram
    USERS ||--o{ ARTICLES : menulis
    CATEGORIES ||--o{ CULINARY : mengelompokkan
    CATEGORIES ||--o{ CULTURES : mengelompokkan
    CATEGORIES ||--o{ DESTINATIONS : mengelompokkan
    CATEGORIES ||--o{ CRAFTS : mengelompokkan
    CATEGORIES ||--o{ ARTICLES : mengelompokkan

    USERS { bigint id PK
            string name
            string email UK
            string password
            boolean is_admin
            timestamp created_at
            timestamp updated_at }
    CATEGORIES { bigint id PK
            string name
            string slug UK
            enum type
            timestamp created_at
            timestamp updated_at }
    CULINARY { bigint id PK
            bigint category_id FK
            string name
            string slug UK
            string image
            text description
            text history
            text ingredients
            text instructions
            text extra_info
            boolean is_featured
            timestamp created_at
            timestamp updated_at }
    CULTURES { bigint id PK
            bigint category_id FK
            string name
            string slug UK
            string image
            text description
            text history
            boolean is_featured
            timestamp created_at
            timestamp updated_at }
    DESTINATIONS { bigint id PK
            bigint category_id FK
            string name
            string slug UK
            string image
            string location
            text description
            text visit_info
            boolean is_featured
            timestamp created_at
            timestamp updated_at }
    CRAFTS { bigint id PK
            bigint category_id FK
            string name
            string slug UK
            string image
            string artisan_name
            string price_info
            string contact
            text description
            boolean is_featured
            timestamp created_at
            timestamp updated_at }
    ARTICLES { bigint id PK
            bigint category_id FK
            bigint user_id FK
            string title
            string slug UK
            string image
            string excerpt
            longtext content
            date published_at
            timestamp created_at
            timestamp updated_at }
    EVENTS { bigint id PK
            string name
            string slug UK
            string image
            date start_date
            date end_date
            string location
            text description
            timestamp created_at
            timestamp updated_at }
```

Kardinalitas: users 1:N articles; categories 1:N untuk culinary, cultures, destinations, crafts, articles (kolom `type` memastikan kategori dipakai pada modul yang tepat); events berdiri sendiri. Tidak ada relasi N:M karena satu konten hanya memiliki satu kategori. Semua FK `nullOnDelete`, sehingga menghapus kategori tidak menghapus konten.

## 4. UML

**Use Case**

```mermaid
flowchart LR
    P([Pengunjung]) --> U1(Melihat informasi)
    P --> U2(Mencari & memfilter informasi)
    A([Admin]) --> L(Login / logout)
    A --> D(Melihat dashboard)
    A --> M1(Mengelola kuliner)
    A --> M2(Mengelola budaya)
    A --> M3(Mengelola wisata)
    A --> M4(Mengelola kerajinan)
    A --> M5(Mengelola artikel)
    A --> M6(Mengelola agenda)
    A --> M7(Mengelola kategori & gambar)
    M1 & M2 & M3 & M4 & M5 & M6 & M7 -.include.-> L
```

**Activity – Login admin**

```mermaid
flowchart TD
    S([Mulai]) --> F[Isi email & kata sandi] --> V{Valid & is_admin?}
    V -- Tidak --> E[Tampilkan pesan error] --> F
    V -- Ya --> R[Regenerasi sesi] --> D[Dashboard] --> X([Selesai])
```

**Activity – Kelola data (kuliner, budaya, artikel; pola sama)**

```mermaid
flowchart TD
    S([Mulai]) --> L[Buka daftar data] --> A{Aksi?}
    A -- Tambah/Ubah --> F[Isi form + unggah gambar] --> V{Validasi lolos?}
    V -- Tidak --> F
    V -- Ya --> W[Simpan ke database] --> N[Notifikasi berhasil] --> L
    A -- Hapus --> C{Konfirmasi?} -- Ya --> H[Hapus data + file gambar] --> N
    C -- Tidak --> L
```

**Activity – Pengunjung mencari informasi**

```mermaid
flowchart TD
    S([Mulai]) --> M[Pilih menu] --> K[Isi kata kunci / pilih kategori] --> Q[Sistem query database] --> H{Ada hasil?}
    H -- Ya --> T[Tampilkan kartu hasil] --> D[Buka detail] --> X([Selesai])
    H -- Tidak --> Z[Tampilkan pesan kosong] --> K
```

**Sequence – Login admin**

```mermaid
sequenceDiagram
    actor Admin
    Admin->>AuthController: POST /admin/login (email, password)
    AuthController->>Database: Auth::attempt (email, hash, is_admin)
    Database-->>AuthController: user / null
    alt berhasil
        AuthController-->>Admin: redirect /admin (sesi baru)
    else gagal
        AuthController-->>Admin: kembali + pesan error
    end
```

**Sequence – CRUD kuliner**

```mermaid
sequenceDiagram
    actor Admin
    Admin->>AdminMiddleware: request /admin/data/culinary
    AdminMiddleware->>ResourceController: lolos (is_admin)
    ResourceController->>Database: index / create / update / delete
    ResourceController->>Storage: simpan / hapus gambar
    Database-->>ResourceController: hasil
    ResourceController-->>Admin: redirect + notifikasi
```

**Sequence – Pengunjung melihat detail kuliner**

```mermaid
sequenceDiagram
    actor Pengunjung
    Pengunjung->>SectionController: GET /kuliner/{slug}
    SectionController->>Database: Culinary where slug + kategori + terkait
    Database-->>SectionController: data
    SectionController-->>Pengunjung: view public.show
```

## 5. DFD

**Level 0**

```mermaid
flowchart LR
    P[Pengunjung] -- permintaan & kata kunci --> S((0 Sistem GayoRasa))
    S -- informasi konten --> P
    A[Admin] -- kredensial & data konten --> S
    S -- status, statistik, notifikasi --> A
```

**Level 1**

```mermaid
flowchart LR
    P[Pengunjung] -->|kata kunci| P2((2.0 Cari & Filter))
    P -->|pilih halaman| P1((1.0 Tampilkan Konten))
    A[Admin] -->|kredensial| P3((3.0 Autentikasi))
    A -->|data & gambar| P4((4.0 Kelola Konten))
    A --> P5((5.0 Dashboard))
    P1 <--> DB[(MySQL)]
    P2 <--> DB
    P3 <--> D1[(users)]
    P4 <--> DB
    P4 --> FS[(Penyimpanan gambar)]
    P5 <--> DB
    P1 -->|konten| P
    P2 -->|hasil| P
    P3 -->|sesi| A
    P5 -->|statistik| A
```

**Level 2 – proses 4.0 Kelola Konten**

```mermaid
flowchart LR
    A[Admin] -->|form| V((4.1 Validasi))
    V -->|valid| U((4.2 Proses gambar))
    U --> W((4.3 Simpan / ubah / hapus))
    W <--> DB[(MySQL)]
    U --> FS[(Penyimpanan gambar)]
    V -->|error| A
    W -->|notifikasi| A
```

## 6. Cara memakai frame di Figma

1. Instal font **Fraunces** dan **Figtree** (Google Fonts) di komputer Anda.
2. Buka Figma, buat file baru, lalu seret semua file di folder `figma/` ke kanvas. Setiap file menjadi satu Frame berisi layer vektor dan teks yang bisa diedit.
3. Buat **Color Styles** dari tabel warna di bagian 1, dan **Text Styles** untuk H1/H2/H3/isi/caption.
4. Pilih elemen berulang (kartu, tombol, navbar), tekan `Ctrl+Alt+K` untuk menjadikannya Component, lalu buat Variant (Default/Hover).
5. Buat prototype: Beranda → "Jelajahi Sekarang" → Kuliner → kartu → Detail (Smart Animate, 300 ms, ease-out). Sambungkan navbar ke semua frame.
6. Untuk frame mobile 375 px dan tablet 768 px, duplikat frame desktop lalu atur ulang dengan Auto Layout.

Frame yang disediakan: Beranda desktop, Beranda mobile, Kuliner desktop, Detail Kuliner desktop, Dashboard Admin. Halaman lain (Budaya, Wisata, Kerajinan, Artikel, Agenda, Tentang Kami, Login) memakai komponen yang sama.
