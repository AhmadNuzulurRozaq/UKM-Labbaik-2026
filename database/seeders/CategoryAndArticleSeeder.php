<?php

namespace Database\Seeders;

use App\Models\Articles;
use App\Models\Categories;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CategoryAndArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@labbaik.test'],
            [
                'name' => 'Admin UKM Labbaik',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Categories
        $categoriesData = [
            [
                'name' => 'Kabar UKM',
                'description' => 'Informasi terhangat mengenai kegiatan, event, dan berita seputar UKM Labbaik Politeknik Negeri Jember.',
            ],
            [
                'name' => 'Kajian Islam',
                'description' => 'Materi kajian, artikel keislaman, dan pengingat kebaikan untuk meningkatkan iman dan takwa.',
            ],
            [
                'name' => 'Fiqih',
                'description' => 'Pembahasan fikih ibadah sehari-hari yang relevan dan praktis untuk kalangan mahasiswa.',
            ],
            [
                'name' => 'Opini',
                'description' => 'Sudut pandang, gagasan, dan pemikiran kritis mahasiswa mengenai isu keislaman dan sosial kemasyarakatan.',
            ],
            [
                'name' => 'Tips & Trik',
                'description' => 'Tips praktis seputar dunia perkuliahan, manajemen waktu, dan pengembangan diri islami.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[] = Categories::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }

        // 3. Create Sample Articles
        $articlesData = [
            [
                'title' => 'UKM Labbaik Polije Gelar Kajian Rutin Mingguan untuk Mahasiswa Baru',
                'category_idx' => 0, // Kabar UKM
                'content' => "UKM Labbaik Politeknik Negeri Jember (Polije) sukses menyelenggarakan Kajian Rutin Mingguan perdana di semester ganjil ini. Acara yang bertajuk \"Meniti Cahaya Iman di Kampus Hijau\" ini dihadiri oleh puluhan mahasiswa baru dari berbagai jurusan di Politeknik Negeri Jember.\n\nKetua Umum UKM Labbaik menyampaikan bahwa kajian rutin ini diadakan dengan tujuan untuk membentengi moral dan spiritual mahasiswa baru di tengah transisi kehidupan kampus yang dinamis.\n\n\"Kami berharap kajian ini tidak hanya menjadi wadah silaturahmi, tetapi juga menjadi sarana penambah wawasan keislaman yang relevan bagi kehidupan sehari-hari mahasiswa,\" ujarnya saat memberikan sambutan di Masjid Al-Hikmah Polije.\n\nKajian rutin ini direncanakan akan berlangsung setiap hari Jumat sore pukul 15.45 WIB dengan menghadirkan ustadz-ustadz kompeten dari daerah Jember. Semua mahasiswa Polije, baik anggota maupun non-anggota UKM Labbaik, dipersilakan untuk hadir secara gratis.",
                'status' => 'published',
            ],
            [
                'title' => 'Menjaga Keikhlasan di Tengah Kesibukan Kuliah di Politeknik Negeri Jember',
                'category_idx' => 1, // Kajian Islam
                'content' => "Kehidupan perkuliahan sering kali menuntut perhatian penuh dari seorang mahasiswa. Tugas yang menumpuk, ujian praktikum yang padat, hingga tanggung jawab organisasi terkadang membuat kita lupa akan niat utama kita dalam menuntut ilmu.\n\nDi sinilah pentingnya menjaga keikhlasan. Keikhlasan adalah ruh dari setiap amal perbuatan. Tanpa keikhlasan, segala lelah dan cucuran keringat kita dalam belajar bisa jadi hanya akan berbuah nilai di atas kertas tanpa adanya keberkahan di sisi Allah SWT.\n\nBagaimana cara menjaga keikhlasan di tengah kesibukan kuliah?\n\n1. **Luruskan Niat**: Selalu ingatkan diri bahwa kita menuntut ilmu untuk menghilangkan kebodohan dan agar bermanfaat bagi umat, serta mencari ridha Allah.\n2. **Jadikan Tugas sebagai Ladang Ibadah**: Ketika mengerjakan laporan praktikum atau tugas kuliah, niatkan sebagai bentuk ikhtiar terbaik kita dalam menjalankan kewajiban sebagai penuntut ilmu.\n3. **Luangkan Waktu untuk Dzikir dan Berdoa**: Di sela-sela jeda kuliah, sempatkan untuk memperbarui niat dan memohon kekuatan serta petunjuk-Nya.\n\nSemoga setiap detik waktu yang kita habiskan di kampus Politeknik Negeri Jember bernilai pahala di sisi-Nya. Aamiin.",
                'status' => 'published',
            ],
            [
                'title' => 'Fikih Thaharah Praktis: Panduan Bersuci Bagi Mahasiswa Kost',
                'category_idx' => 2, // Fiqih
                'content' => "Bagi sebagian mahasiswa yang merantau dan tinggal di rumah kos, menjaga kebersihan dan kesucian pakaian terkadang menjadi tantangan tersendiri. Terutama dalam hal thaharah atau bersuci yang merupakan syarat sahnya ibadah shalat.\n\nBerikut adalah ringkasan fikih thaharah praktis yang sangat berguna bagi anak kos:\n\n### 1. Membedakan Najis dan Kotoran\nSeringkali mahasiswa menyamakan antara kotoran biasa (seperti debu, tinta pulpen, atau tanah) dengan najis. Ingatlah bahwa tidak semua yang kotor itu najis. Bersuci hanya wajib dilakukan jika terkena benda najis seperti air kencing, darah, atau kotoran hewan/manusia.\n\n### 2. Cara Mencuci Pakaian Terkena Najis\nKetika mencuci pakaian menggunakan mesin cuci atau ember, pastikan cara membilasnya benar:\n- Singkirkan dulu zat najisnya (warna, bau, rasanya) dari pakaian.\n- Jika mencuci di ember, siramkan air bersih ke atas pakaian yang telah diperas (air mendatangi najis, bukan pakaian najis dimasukkan ke dalam air yang sedikit sehingga mengotori air).\n- Air yang digunakan harus mutlak (suci dan mensucikan) dan volumenya mencukupi untuk menghilangkan najis.\n\n### 3. Berwudhu di Kamar Mandi Campur\nBagi kos yang memiliki kamar mandi luar/bersama, berwudhu di dalam kamar mandi diperbolehkan dengan syarat tetap menjaga aurat jika ada kemungkinan dilihat non-mahram, dan membaca basmalah di dalam hati sebelum masuk ke kamar mandi.\n\nSemoga panduan singkat ini membantu kita untuk terus menjaga kesucian ibadah kita di mana pun kita berada.",
                'status' => 'published',
            ],
            [
                'title' => 'Peran Mahasiswa Muslim dalam Menghadapi Era Digital 5.0',
                'category_idx' => 3, // Opini
                'content' => "Era Digital 5.0 menuntut integrasi yang kuat antara teknologi canggih dan kemanusiaan. Di era di mana kecerdasan buatan (AI) berkembang sangat pesat, tantangan moral dan etika juga menjadi semakin kompleks.\n\nSebagai mahasiswa muslim di institusi vokasi seperti Politeknik Negeri Jember, kita tidak boleh hanya menjadi penonton atau pengguna pasif dari teknologi. Kita dituntut untuk menjadi agen perubahan yang mampu menyelaraskan keahlian teknologi dengan nilai-nilai akhlakul karimah.\n\nTeknologi adalah alat, sedangkan manusia adalah pengendalinya. Apabila teknologi dipegang oleh orang-orang yang beriman dan bertakwa, ia akan menjadi sarana penyebaran kebaikan dan kemaslahatan yang luar biasa luas. Sebaliknya, tanpa kendali moral, teknologi berpotensi melahirkan kerusakan moral secara masif.\n\nOleh karena itu, UKM Labbaik Polije mengajak seluruh rekan-rekan mahasiswa untuk aktif berkontribusi. Mari gunakan media sosial untuk dakwah yang sejuk, ciptakan inovasi teknologi yang membantu sesama, dan tetap jaga etika komunikasi digital kita.",
                'status' => 'published',
            ],
            [
                'title' => '5 Tips Efektif Membagi Waktu Antara Kuliah dan Organisasi UKM',
                'category_idx' => 4, // Tips & Trik
                'content' => "Menjadi mahasiswa aktif yang kuliah sekaligus aktif di organisasi kemahasiswaan seperti UKM Labbaik Polije adalah sebuah kebanggaan. Namun, jika tidak pintar dalam membagi waktu, IPK bisa terancam turun atau program kerja organisasi terbengkalai.\n\nBerikut adalah 5 tips praktis agar sukses di akademik sekaligus aktif berorganisasi:\n\n1. **Buat Skala Prioritas (Eisenhower Matrix)**\n   Kelompokkan tugas-tugas Anda ke dalam empat kuadran: Penting & Mendesak, Penting tapi Kurang Mendesak, Kurang Penting tapi Mendesak, dan Kurang Penting & Kurang Mendesak. Kerjakan yang paling utama terlebih dahulu.\n\n2. **Gunakan Kalender Digital / To-Do List**\n   Catat semua deadline tugas kuliah, jadwal ujian praktikum, serta agenda rapat atau kegiatan UKM dalam satu kalender terpadu (seperti Google Calendar) agar tidak ada jadwal yang bentrok.\n\n3. **Disiplin Waktu Kuliah dan Organisasi**\n   Saat berada di kelas atau ruang laboratorium, fokuslah 100% pada pelajaran. Jangan mengerjakan tugas organisasi di sela-sela dosen menerangkan materi kuliah.\n\n4. **Belajar Berkata 'Tidak' Secara Sopan**\n   Jangan mengambil semua tanggung jawab kepanitiaan jika Anda tahu kapasitas waktu Anda sudah penuh dengan tugas akademik. Kenali batasan diri Anda.\n\n5. **Jaga Kesehatan dan Ruang Spiritual**\n   Jangan lupakan waktu tidur yang cukup, makan teratur, serta shalat tepat waktu dan berdoa agar selalu diberi kemudahan oleh Allah SWT dalam menuntut ilmu.\n\nIngatlah bahwa kuliah adalah amanah utama dari orang tua, sedangkan organisasi adalah laboratorium sosial untuk mengasah soft skill Anda. Keduanya bisa berjalan beriringan dengan komitmen yang kuat!",
                'status' => 'published',
            ],
        ];

        foreach ($articlesData as $art) {
            Articles::updateOrCreate(
                ['slug' => Str::slug($art['title'])],
                [
                    'article_code' => Str::random(10),
                    'user_id' => $admin->id,
                    'category_id' => $categories[$art['category_idx']]->id,
                    'title' => $art['title'],
                    'content' => $art['content'],
                    'status' => $art['status'],
                    'view_count' => rand(25, 120), // Seed some initial views
                    'image' => null, // Placeholder or null
                ]
            );
        }
    }
}
