<?php
// Registry konten GayoRasa: dipakai oleh halaman publik DAN CRUD admin.
$img = ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'rules' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'];
$cat = ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'category', 'rules' => 'required|exists:categories,id'];
$featured = ['name' => 'is_featured', 'label' => 'Tampilkan di Beranda', 'type' => 'checkbox', 'rules' => 'nullable|boolean'];
$text = fn ($n, $l, $req = true, $max = 150) => ['name' => $n, 'label' => $l, 'type' => 'text', 'rules' => ($req ? 'required' : 'nullable') . '|string|max:' . $max];
$area = fn ($n, $l, $req = false) => ['name' => $n, 'label' => $l, 'type' => 'textarea', 'rules' => ($req ? 'required' : 'nullable') . '|string'];

return [
    'resources' => [
        'categories' => [
            'label' => 'Kategori', 'path' => null, 'model' => \App\Models\Category::class,
            'title' => 'name', 'columns' => ['name' => 'Nama', 'type' => 'Jenis'],
            'fields' => [
                $text('name', 'Nama Kategori', true, 100),
                ['name' => 'type', 'label' => 'Jenis Konten', 'type' => 'select', 'rules' => 'required|in:culinary,culture,destination,craft,article',
                    'options' => ['culinary' => 'Kuliner', 'culture' => 'Budaya', 'destination' => 'Wisata', 'craft' => 'Kerajinan', 'article' => 'Artikel']],
            ],
        ],
        'culinary' => [
            'label' => 'Kuliner', 'path' => 'kuliner', 'model' => \App\Models\Culinary::class, 'title' => 'name', 'summary' => 'description',
            'category' => 'culinary', 'with' => ['category'],
            'columns' => ['name' => 'Nama', 'category.name' => 'Kategori'],
            'detail' => ['history' => 'Sejarah & Asal-usul', 'ingredients' => 'Bahan Utama', 'instructions' => 'Cara Pembuatan', 'extra_info' => 'Informasi Tambahan'],
            'fields' => [$text('name', 'Nama Makanan'), $cat, $img, $area('description', 'Deskripsi', true), $area('history', 'Sejarah / Asal-usul'),
                $area('ingredients', 'Bahan Utama'), $area('instructions', 'Cara Pembuatan'), $area('extra_info', 'Informasi Tambahan'), $featured],
        ],
        'cultures' => [
            'label' => 'Budaya', 'path' => 'budaya', 'model' => \App\Models\Culture::class, 'title' => 'name', 'summary' => 'description',
            'category' => 'culture', 'with' => ['category'],
            'columns' => ['name' => 'Judul', 'category.name' => 'Kategori'],
            'detail' => ['history' => 'Sejarah'],
            'fields' => [$text('name', 'Judul'), $cat, $img, $area('description', 'Deskripsi', true), $area('history', 'Sejarah'), $featured],
        ],
        'destinations' => [
            'label' => 'Wisata', 'path' => 'wisata', 'model' => \App\Models\Destination::class, 'title' => 'name', 'summary' => 'description',
            'category' => 'destination', 'with' => ['category'],
            'columns' => ['name' => 'Destinasi', 'location' => 'Lokasi', 'category.name' => 'Kategori'],
            'meta' => ['location' => 'Lokasi'],
            'detail' => ['visit_info' => 'Informasi Wisata'],
            'fields' => [$text('name', 'Nama Destinasi'), $cat, $img, $text('location', 'Lokasi', true, 200), $area('description', 'Deskripsi', true),
                $area('visit_info', 'Informasi Wisata (jam buka, tiket, tips)'), $featured],
        ],
        'crafts' => [
            'label' => 'Kerajinan', 'path' => 'kerajinan', 'model' => \App\Models\Craft::class, 'title' => 'name', 'summary' => 'description',
            'category' => 'craft', 'with' => ['category'],
            'columns' => ['name' => 'Produk', 'artisan_name' => 'Pengrajin/UMKM', 'category.name' => 'Kategori'],
            'meta' => ['artisan_name' => 'Pengrajin / UMKM', 'price_info' => 'Harga', 'contact' => 'Kontak'],
            'fields' => [$text('name', 'Nama Produk'), $cat, $img, $text('artisan_name', 'Nama Pengrajin / UMKM', false), $text('price_info', 'Info Harga', false, 100),
                $text('contact', 'Kontak (WA / telepon)', false, 100), $area('description', 'Deskripsi', true), $featured],
        ],
        'articles' => [
            'label' => 'Artikel', 'path' => 'artikel', 'model' => \App\Models\Article::class, 'title' => 'title', 'summary' => 'excerpt',
            'category' => 'article', 'with' => ['category', 'author'], 'order' => ['published_at', 'desc'], 'set_user' => true,
            'columns' => ['title' => 'Judul', 'category.name' => 'Kategori', 'published_at' => 'Tanggal Terbit'],
            'detail' => ['content' => 'Isi Artikel'],
            'fields' => [$text('title', 'Judul', true, 200), $cat, $img, $text('excerpt', 'Ringkasan', true, 300), $area('content', 'Isi Artikel', true),
                ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date', 'rules' => 'required|date']],
        ],
        'events' => [
            'label' => 'Agenda', 'path' => 'agenda', 'model' => \App\Models\Event::class, 'title' => 'name', 'summary' => 'description',
            'with' => [], 'order' => ['start_date', 'asc'],
            'columns' => ['name' => 'Kegiatan', 'start_date' => 'Mulai', 'location' => 'Lokasi'],
            'meta' => ['location' => 'Lokasi'],
            'fields' => [$text('name', 'Nama Kegiatan'), $img, ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'rules' => 'required|date'],
                ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date', 'rules' => 'nullable|date|after_or_equal:start_date'],
                $text('location', 'Lokasi', true, 200), $area('description', 'Deskripsi', true)],
        ],
    ],
];
