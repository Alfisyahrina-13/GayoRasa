<?php

namespace Database\Seeders;

use App\Models\{Article, Category, Craft, Culinary, Culture, Destination, Event, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti kata sandi ini setelah login pertama.
        $admin = User::updateOrCreate(
            ['email' => 'admin@gayorasa.test'],
            ['name' => 'Admin GayoRasa', 'password' => 'Gayo@12345', 'is_admin' => true]
        );

        $cats = [];
        foreach ([
            'culinary' => ['Makanan Utama', 'Minuman', 'Kudapan', 'Buah Khas'],
            'culture' => ['Tarian', 'Seni Tutur', 'Seni Rupa & Motif', 'Tradisi'],
            'destination' => ['Wisata Alam', 'Wisata Kebun', 'Wisata Gua'],
            'craft' => ['Tekstil', 'Aksesori & Cendera Mata'],
            'article' => ['Sejarah', 'Kuliner', 'Tradisi'],
        ] as $type => $names) {
            foreach ($names as $n) {
                $cats[$type][$n] = Category::updateOrCreate(['slug' => $type.'-'.Str::slug($n)], ['name' => $n, 'type' => $type])->id;
            }
        }

        $note = 'Contoh data awal — lengkapi dan sesuaikan dengan sumber resmi melalui panel admin.';

        $oldDepik = Culinary::where('slug', 'ikan-depik')->first();
        if ($oldDepik && ! Culinary::where('slug', 'terong-belanda-gayo')->exists()) {
            $oldDepik->slug = 'terong-belanda-gayo';
            $oldDepik->save();
        }

        foreach ([
            [
                'Kopi Gayo', 'Minuman',
                'Kopi arabika dari dataran tinggi Gayo yang dikenal dengan aroma harum dan rasa yang seimbang.',
                'Ditanam di dataran tinggi Gayo dan menjadi salah satu sumber penghidupan masyarakat setempat.',
                'Kopi Gayo bubuk, air panas, gula (opsional).',
                'Seduh kopi dengan air panas, diamkan hingga ampas turun atau saring. Sajikan hangat.',
                'Cita rasa kopi dipengaruhi asal kebun, proses pengolahan, sangrai, dan cara seduh.',
            ],
            [
                'Terong Belanda Gayo', 'Buah Khas',
                'Buah bercita rasa manis-asam yang dapat dinikmati segar atau diolah menjadi jus.',
                'Terong Belanda dibudidayakan di kawasan dataran tinggi Gayo yang berhawa sejuk.',
                'Terong Belanda, air dan gula atau madu (opsional).',
                'Cuci dan belah buah, ambil dagingnya, lalu blender dengan air. Tambahkan pemanis bila suka.',
                'Buah ini juga dikenal sebagai tamarillo; rasa dan warna dagingnya dapat berbeda.',
            ],
            [
                'Asam Pedah', 'Makanan Utama',
                'Hidangan ikan berkuah dengan perpaduan rasa asam, pedas, dan rempah.',
                'Masakan rumahan Gayo yang mengolah ikan dengan bumbu bercita rasa segar.',
                'Ikan, cabai, bawang merah, bawang putih, kunyit, jahe, serai, dan asam sunti atau asam lainnya.',
                'Haluskan bumbu, tumis sebentar, tambahkan air dan asam. Masukkan ikan, lalu masak hingga matang.',
                'Jenis ikan dan racikan bumbu dapat disesuaikan dengan kebiasaan keluarga.',
            ],
            [
                'Lepat Gayo', 'Kudapan',
                'Kudapan manis berbahan tepung dan kelapa yang dibungkus daun lalu dikukus.',
                'Lepat kerap disajikan sebagai kudapan dalam suasana keluarga dan pertemuan.',
                'Tepung ketan, kelapa parut, gula merah, sedikit garam, dan daun pisang.',
                'Campur tepung dengan kelapa dan sedikit air hingga dapat dibentuk. Isi gula merah, bungkus daun pisang, lalu kukus hingga matang.',
                'Bentuk dan isi lepat dapat berbeda menurut resep keluarga.',
            ],
        ] as [$name, $cat, $desc, $hist, $ing, $how, $extra]) {
            Culinary::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category_id' => $cats['culinary'][$cat], 'description' => $desc, 'history' => $hist,
                'ingredients' => $ing, 'instructions' => $how, 'extra_info' => $extra, 'is_featured' => true,
            ]);
        }

        foreach ([
            [
                'Tari Saman', 'Tarian',
                'Tarian Gayo yang menampilkan gerak duduk kompak, tepukan, dan syair yang dilantunkan bersama.',
                'Tari Saman diwariskan di masyarakat Gayo dan ditampilkan dalam perayaan serta acara adat. Pada 2011, UNESCO memasukkannya ke daftar Warisan Budaya Takbenda yang Memerlukan Pelindungan Mendesak.',
            ],
            [
                'Didong', 'Seni Tutur',
                'Seni pertunjukan Gayo yang memadukan syair, nyanyian, tepukan, dan gerak dalam kelompok.',
                'Didong menjadi ruang menyampaikan cerita, nasihat, dan tanggapan terhadap kehidupan masyarakat. Syairnya diwariskan sekaligus berkembang melalui kreativitas para pelaku.',
            ],
            [
                'Tari Guel', 'Tarian',
                'Tarian tradisional Gayo dengan rangkaian gerak yang ekspresif dan diiringi musik.',
                'Tari Guel sering dikaitkan dengan kisah Gajah Putih dan ditampilkan dalam kegiatan adat maupun pertunjukan budaya. Geraknya mengandung cerita dan simbol yang diwariskan oleh masyarakat Gayo.',
            ],
            [
                'Kerawang Gayo', 'Seni Rupa & Motif',
                'Ragam hias khas Gayo dengan pola geometris yang diterapkan pada kain, pakaian, dan kerajinan.',
                'Motif Kerawang diwariskan melalui karya para perajin dan menjadi penanda identitas budaya Gayo. Bentuk, warna, dan penafsiran motif dapat berbeda menurut karya serta pembuatnya.',
            ],
        ] as [$name, $cat, $desc, $hist]) {
            Culture::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category_id' => $cats['culture'][$cat], 'description' => $desc, 'history' => $hist, 'is_featured' => true,
            ]);
        }

        foreach ([
            [
                'Danau Laut Tawar', 'Wisata Alam', 'Takengon, Aceh Tengah',
                'Danau di dataran tinggi Gayo yang menjadi bagian penting lanskap dan kehidupan masyarakat sekitar Takengon.',
                'Nikmati pemandangan danau dan perbukitan. Jaga kebersihan, dan tanyakan kepada warga tentang akses atau aktivitas yang tersedia saat berkunjung.',
            ],
            [
                'Pantan Terong', 'Wisata Alam', 'Aceh Tengah',
                'Kawasan perbukitan yang dikenal sebagai titik pandang untuk melihat Takengon dan Danau Laut Tawar dari ketinggian.',
                'Cuaca dapat memengaruhi jarak pandang; siapkan pakaian hangat dan periksa kondisi jalan sebelum berangkat.',
            ],
            [
                'Bur Telege', 'Wisata Alam', 'Aceh Tengah',
                'Destinasi perbukitan untuk menikmati suasana alam dan panorama dataran tinggi Gayo.',
                'Gunakan alas kaki yang nyaman dan berhati-hati di jalur menanjak. Fasilitas dan kondisi akses dapat berubah, jadi cek informasi setempat.',
            ],
            [
                'Loyang Koro', 'Wisata Gua', 'Aceh Tengah',
                'Gua alam di kawasan Gayo yang menarik untuk mengenal bentang alam serta cerita lokal di sekitarnya.',
                'Ikuti arahan pengelola atau pemandu, gunakan alas kaki yang sesuai, dan jangan merusak formasi maupun meninggalkan sampah di dalam gua.',
            ],
            [
                'Perkebunan Kopi Gayo', 'Wisata Kebun', 'Aceh Tengah & Bener Meriah',
                'Kawasan kebun kopi yang memperlihatkan hubungan erat antara budidaya arabika, mata pencarian petani, dan identitas Gayo.',
                'Kunjungan kebun sebaiknya diatur bersama pemilik atau pemandu lokal. Musim panen dan kegiatan yang dapat dilihat bergantung pada kebun.',
            ],
        ] as [$name, $cat, $loc, $desc, $visitInfo]) {
            Destination::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category_id' => $cats['destination'][$cat], 'location' => $loc, 'description' => $desc, 'visit_info' => $visitInfo, 'is_featured' => true,
            ]);
        }

        foreach ([
            [
                'Sulaman Kerawang Gayo',
                'Tekstil',
                "Sulaman Kerawang Gayo adalah hiasan tekstil khas Gayo yang dibuat dengan menyulam motif pada kain. Motifnya tersusun dari bentuk-bentuk geometris dan terinspirasi dari alam serta kehidupan setempat. Kerawang dapat ditemukan pada pakaian adat, selendang, dan perlengkapan acara budaya.\n\nPengerjaan sulaman membutuhkan ketelitian dalam memindahkan pola, memilih warna benang, dan menjaga kerapian jahitan. Motif dan warna bisa berbeda menurut perajin dan penggunaannya; karena itu, maknanya sebaiknya dipahami dari penjelasan pembuat atau pemilik tradisi. Kerajinan ini menarik karena memadukan keterampilan tangan, identitas Gayo, dan kreativitas yang terus berkembang.",
            ],
            [
                'Tas Motif Gayo',
                'Aksesori & Cendera Mata',
                "Tas Motif Gayo memadukan fungsi sehari-hari dengan ragam hias yang terinspirasi dari Kerawang Gayo. Motif dapat diaplikasikan melalui sulaman, bordir, tenun, atau teknik hias lain, bergantung pada bahan dan pembuatnya. Bentuknya beragam, dari tas kecil hingga tas untuk membawa barang.\n\nSaat memilih tas, perhatikan kerapian jahitan dan detail motif, kekuatan tali serta resleting, dan bahan yang digunakan. Membeli langsung dari perajin atau UMKM membantu mendukung keterampilan lokal. Tiap produk dapat berbeda karena dibuat dengan tangan dan menggunakan bahan yang tersedia.",
            ],
            [
                'Kain Tradisional Gayo',
                'Tekstil',
                "Kain Tradisional Gayo merupakan karya tekstil yang menampilkan identitas dan kreativitas masyarakat Gayo. Kain dapat dihias dengan motif Kerawang melalui sulaman atau bordir, sementara teknik, bahan, warna, dan penggunaannya berbeda-beda menurut perajin serta jenis kain. Kain bermotif Gayo dapat digunakan sebagai bagian dari busana, perlengkapan acara adat, maupun cendera mata.\n\nPembuatan kain hias memerlukan perencanaan pola dan ketekunan agar motif tampak rapi. Untuk merawatnya, ikuti petunjuk perajin atau label bahan; kain bersulam umumnya perlu dicuci lembut dan disimpan dalam keadaan kering. Menanyakan asal kain dan teknik pembuatannya membantu kita lebih menghargai karya serta pengetahuan di baliknya.",
            ],
            [
                'Cendera Mata Khas Gayo',
                'Aksesori & Cendera Mata',
                "Cendera Mata Khas Gayo mencakup beragam produk buatan perajin dan UMKM setempat, seperti kerajinan bermotif Kerawang, aksesori, dan produk tekstil. Ragam produk bergantung pada bahan dan kreativitas pembuatnya, sehingga setiap benda dapat membawa cerita tentang budaya, keterampilan, dan kehidupan di dataran tinggi Gayo.\n\nSebelum membeli, periksa bahan, kualitas pengerjaan, kegunaan, dan cara perawatannya. Tanyakan kepada penjual tentang pembuat, teknik, serta inspirasi motif agar cerita produknya tidak sekadar menjadi hiasan. Memilih produk lokal secara langsung merupakan salah satu cara menghargai kerja perajin dan ikut menjaga kerajinan Gayo tetap berkembang.",
            ],
        ] as [$name, $cat, $desc]) {
            Craft::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category_id' => $cats['craft'][$cat], 'description' => $desc, 'artisan_name' => 'UMKM Gayo (contoh)', 'is_featured' => true,
            ]);
        }

        $gayoArticle = [
            'title' => 'Mengenal Masyarakat Gayo',
            'category_id' => $cats['article']['Sejarah'],
            'excerpt' => 'Masyarakat Gayo hidup di dataran tinggi Aceh dan dikenal dengan tradisi gotong royong, seni tutur, tata adat, serta kearifan dalam mengolah alam.',
            'content' =>
                "Siapa Masyarakat Gayo\n".
                "Masyarakat Gayo adalah kelompok etnik yang berasal dan berkembang di wilayah dataran tinggi Aceh, terutama Aceh Tengah, Bener Meriah, dan Gayo Lues. Wilayah ini memiliki pegunungan, danau, hutan, perkebunan, serta iklim yang mendukung kehidupan pertanian. Bahasa Gayo yang digunakan dalam komunikasi sehari-hari menjadi salah satu identitas penting masyarakat Gayo.\n\n".
                "Sifat Gotong Royong dan Kehidupan Bersama\n".
                "Hubungan kekeluargaan menjadi bagian kuat dalam kehidupan masyarakat Gayo. Gotong royong tampak dalam kegiatan menyiapkan rumah, pertanian, pesta adat, dan keperluan duka maupun sukacita. Tradisi musyawarah juga penting agar keputusan yang menyangkut keluarga, desa, atau masyarakat dapat diterima bersama.\n\n".
                "Budaya Seni yang Hidup\n".
                "Salah satu seni tutur Gayo yang terkenal adalah Didong. Pertunjukan ini memadukan syair, vokal, gerak, tepukan, humor, serta pesan moral. Tari Guel sering ditampilkan dalam upacara adat dan perayaan sebagai simbol kebersamaan, penghormatan, dan identitas daerah. Motif Kerawang Gayo menghiasi kain, ukiran, rumah, dan benda kerajinan dengan pola yang sarat makna.\n\n".
                "Kearifan Alam dan Mata Pencarian\n".
                "Pertanian menjadi mata pencarian utama, dengan kopi arabika Gayo sebagai komoditas yang paling dikenal. Selain kopi, masyarakat Gayo juga mengembangkan tanaman pangan, sayur, buah, ternak, serta hasil hutan. Kebun dan ladang dikelola dengan pengetahuan turun-temurun tentang musim, tanah, air, dan perlindungan lingkungan.\n\n".
                "Yang Menarik untuk Dikenal\n".
                "Keunikan masyarakat Gayo terletak pada perpaduan alam pegunungan, adat istiadat, seni, bahasa, dan semangat gotong royong. Nilai-nilai lama tetap dijaga, tetapi masyarakat Gayo juga terus beradaptasi melalui pendidikan, ekonomi kreatif, pariwisata, dan penggunaan teknologi.",
        ];

        $coffeeArticle = [
            'title' => 'Kopi dan Dapur Gayo',
            'category_id' => $cats['article']['Kuliner'],
            'excerpt' => 'Kopi Gayo bukan hanya minuman, tetapi bagian dari ritme bercocok tanam, keramahan keluarga, tradisi berkumpul, dan kekayaan rasa dapur masyarakat Gayo.',
            'content' =>
                "Identitas Kopi Gayo\n".
                "Kopi Gayo merupakan kopi arabika yang tumbuh dan diproduksi di dataran tinggi Gayo, terutama Aceh Tengah, Bener Meriah, dan Gayo Lues. Tanaman kopi tumbuh pada ketinggian dan iklim sejuk, dengan tanah vulkanik serta pengelolaan kebun yang beragam. Bagi masyarakat setempat, kopi menjadi mata pencarian sekaligus bagian dari kehidupan sehari-hari.\n\n".
                "Sajian Kopi dan Tradisi Berkumpul\n".
                "Secangkir kopi sering menjadi pembuka percakapan di rumah, warung, kebun, atau tempat pertemuan. Waktu menikmati kopi dapat menjadi ruang untuk menyambut tamu, istirahat setelah bekerja, berdiskusi, atau sekadar menjaga kehangatan suasana. Cara menyeduh dapat disesuaikan: disaring dengan kain atau alat modern, disajikan panas atau dingin, serta dibuat manis atau tawar.\n\n".
                "Aroma dan Cita Rasa\n".
                "Karakter Kopi Gayo dapat dipengaruhi oleh varietas tanaman, ketinggian kebun, proses panen, pascapanen, tingkat sangrai, dan metode seduh. Secara umum, kopi arabika Gayo dikenal memiliki aroma wangi, rasa kompleks, tubuh sedang hingga penuh, serta tingkat keasaman yang seimbang. Setiap petani, kelompok tani, dan pemasak kopi dapat menghasilkan profil rasa yang berbeda.\n\n".
                "Peran Kopi dalam Dapur Gayo\n".
                "Selain diminum sebagai minuman, kopi dapat menjadi unsur dalam hidangan modern seperti kopi susu, saus, sirup, atau kue. Di dapur tradisional Gayo, kopi berada dekat dengan makanan khas yang menggambarkan hasil alam setempat. Asam Pedah menghadirkan rasa pedas dan asam yang segar, Lepat Gayo menjadi kudapan berbungkus daun, sedangkan Terong Belanda disajikan sebagai buah segar atau olahan minuman.\n\n".
                "Dari Kebun Sampai Cangkir\n".
                "Proses kopi dimulai dari pemeliharaan pohon, pemetikan buah merah yang matang, pengolahan biji, pengeringan, penyangraian, penggilingan, hingga penyeduhan. Setiap tahap membutuhkan keahlian dan ketelitian. Dukungan terhadap petani Gayo dapat dilakukan dengan memilih kopi yang ditawarkan secara transparan, menghargai hasil produksi, serta menjaga kualitas dan keberlanjutan kebun.\n\n".
                "Pesona Kopi sebagai Penghubung\n".
                "Yang menarik dari Kopi Gayo bukan hanya rasanya, tetapi juga cerita di baliknya: kerja petani, kehangatan keluarga, dan kebiasaan masyarakat Gayo untuk berkumpul. Kopi menjadi jembatan yang menghubungkan dapur, kebun, budaya, dan pengunjung yang ingin mengenal dataran tinggi Gayo.",
        ];

        foreach ([$gayoArticle, $coffeeArticle] as $article) {
            Article::updateOrCreate(['slug' => Str::slug($article['title'])], [
                'title' => $article['title'],
                'category_id' => $article['category_id'],
                'user_id' => $admin->id,
                'excerpt' => $article['excerpt'],
                'content' => $article['content'],
                'published_at' => today(),
            ]);
        }

        foreach ([
            [
                'Festival Budaya Gayo (contoh)', 30,
                'Agenda contoh untuk mengenalkan seni dan tradisi masyarakat Gayo. Kegiatan dapat mencakup pertunjukan Didong dan Tari Guel, pengenalan adat, serta sajian kuliner lokal. Jadwal dan rangkaian acara perlu dikonfirmasi kepada penyelenggara.',
            ],
            [
                'Pameran Kerajinan Gayo (contoh)', 60,
                'Agenda contoh yang menampilkan karya perajin Gayo, seperti Kerawang, kain, dan aksesori bermotif lokal. Pengunjung dapat mengenal bahan dan proses pembuatannya serta mendukung UMKM dengan membeli langsung dari perajin. Informasi peserta dan kegiatan perlu dikonfirmasi kepada penyelenggara.',
            ],
        ] as [$name, $days, $description]) {
            Event::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'start_date' => today()->addDays($days), 'end_date' => today()->addDays($days + 2),
                'location' => 'Takengon, Aceh Tengah', 'description' => $description,
            ]);
        }
    }
}
