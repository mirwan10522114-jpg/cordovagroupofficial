<?php
declare(strict_types=1);

$manifestPath = __DIR__ . '/../assets/img/manifest.json';
$imgManifest = file_exists($manifestPath)
    ? json_decode((string) file_get_contents($manifestPath), true)
    : [];

function img_dims(string $relPath, array $manifest): string {
    if (isset($manifest[$relPath]) && is_array($manifest[$relPath]) && count($manifest[$relPath]) === 2) {
        return 'width="' . (int) $manifest[$relPath][0] . '" height="' . (int) $manifest[$relPath][1] . '"';
    }
    return '';
}

$site = [
    'brand' => 'Cordova Group',
    'partner' => 'PT. Adam Indonesia Bahagia',
    'foundation' => 'Yayasan Cordova',
    'tagline' => 'Jembatan Menuju Baitullah',
    'tagline_alt' => 'Ibadah Tenang, Perjalanan Nyaman',
    'motto_adam' => 'Melayani Anda adalah Kebanggaan Kami',
    'motto_adam_short' => 'Melayani Anda Kebanggaan Kami',
    'motto_adam_alt' => 'Berkhidmah Kepada Tamu Allah Kebanggaan Kami',
    'principles' => 'Syiar, Muamalah, Berkah | Tanpa Hutang | Tanpa Riba',
    'ppiu' => '23122200020530001/2024',
    'pihk' => '14122301176270003',
    'whatsapp_display' => '0821-1113-1334',
    'whatsapp_raw' => '6282111131334',
    'instagram_handle' => '@cordovagroupofficial',
    'instagram_url' => 'https://instagram.com/cordovagroupofficial',
    'adam_web' => 'https://www.cordovagroupofficial.com',
    'adam_web_alt' => 'https://www.pensyiarbaitullah.com',
    'adam_ig' => '@adamindonesiaofc',
    'adam_ig_url' => 'https://instagram.com/adamindonesiaofc',
    'office_cordova' => [
        'label' => 'Kantor Cordova Group (Tangerang)',
        'address' => 'Ruko Nextgen, Jl. Raya Panongan, Blok Unit 36, Kec. Panongan, Kabupaten Tangerang, Banten 15710',
        'maps_query' => 'https://maps.google.com/?q=Ruko+Nextgen+Jl.+Raya+Panongan+Kabupaten+Tangerang+Banten+15710',
    ],
    'office_adam' => [
        'label' => 'Kantor Pusat PT. Adam Indonesia Bahagia (Malang)',
        'address' => 'Perum Zahidah Regency B2, Jl. Diponegoro, Penarukan, Kepanjen, Malang, Jawa Timur',
        'maps_query' => 'https://maps.google.com/?q=Perum+Zahidah+Regency+Jl.+Diponegoro+Kepanjen+Malang+Jawa+Timur',
    ],
    'representatives' => [
        [
            'city' => 'Cepu, Blora',
            'address' => 'Jl. Lorong Bengawan 1 No. 6 RT 01/RW 03, Cepu, Blora, Jawa Tengah',
            'pic' => 'Ust. H. Anwar Sholih',
        ],
        [
            'city' => 'Pasuruan',
            'address' => 'Ponpes Singa Putih Munfaridin, Jl. Raya Ngemplak, Bosem, Gambiran, Prigen, Pasuruan, Jawa Timur',
            'pic' => 'Gus H. Ahmad Adib Muta\'ali',
        ],
        [
            'city' => 'Jember',
            'address' => 'Ponpes Zaidul Ali, Jl. Stasiun Sukosari RT 02/RW 02, Sukowono, Jember, Jawa Timur',
            'pic' => 'Ust. Amir',
        ],
    ],
];

$services = [
    [
        'id' => 'umroh-cordova',
        'featured' => true,
        'tag' => 'Start From Rp 29,9 Juta',
        'title' => 'Umroh Akhir Tahun 2027 Cordova Group',
        'icon' => 'kaaba',
        'layered_icon' => 'compass-gold',
        'description' => 'Program utama 9 Hari ALL IN (Makkah 4 Hari, Madinah 3 Hari) dengan Hotel Dar Al Salam Andalus (5 menit ke Nabawi) dan Snood Ajyad (5 menit ke Masjidil Haram), plus gratis Tour Kapal Pesiar Al Ahlam, Visit Museum Haramain, dan jamuan di Restoran Sarmad Jeddah.',
        'meta' => ['9 Hari ALL IN', 'Nov - Des 2027'],
        'cta_label' => 'Lihat Pricelist 2027',
        'cta_href' => '#program',
        'filter_target' => '',
    ],
    [
        'id' => 'rombongan-instansi',
        'featured' => false,
        'tag' => 'Lembaga & Keluarga',
        'title' => 'Umroh Rombongan Sekolah, Yayasan & Keluarga',
        'icon' => 'users',
        'layered_icon' => 'users-green',
        'description' => 'Pendampingan khusus rombongan instansi pendidikan, guru, pegawai, keluarga besar, maupun perusahaan seperti keberangkatan rombongan Cordova Islamic School Indonesia, lengkap dengan manasik terjadwal dan tim dokumenter penuh.',
        'meta' => ['Jadwal Fleksibel', 'Dokumentasi Penuh'],
        'cta_label' => 'Diskusikan Rombongan',
        'cta_href' => '#kontak',
        'filter_target' => '',
    ],
    [
        'id' => 'mitra-resmi-adam',
        'featured' => false,
        'tag' => 'Izin Resmi PPIU & PIHK',
        'title' => 'Sinergi Operasional PT. Adam Indonesia Bahagia',
        'icon' => 'badge-verified',
        'layered_icon' => 'shield-green',
        'description' => 'Seluruh keberangkatan Cordova Group dioperasikan bersama PT. Adam Indonesia Bahagia yang berpengalaman sejak 2016 serta memegang izin resmi PPIU dan PIHK Kementerian Agama RI, termasuk layanan konsultasi Haji Furodha sesuai permintaan.',
        'meta' => ['PPIU & PIHK Resmi', 'Berpengalaman Sejak 2016'],
        'cta_label' => 'Lihat Legalitas Mitra',
        'cta_href' => '#tentang',
        'filter_target' => '',
    ],
];

$credentials = [
    [
        'value' => 'Sejak 2016',
        'label' => 'Rekam Jejak Memberangkatkan Jamaah',
        'detail' => 'Lebih dari 8 tahun mendampingi perjalanan Umrah bersama PT. Adam Indonesia Bahagia (berdiri administratif 2023).',
        'icon' => 'calendar-check',
        'layered_icon' => 'calendar-gold',
    ],
    [
        'value' => '2 Izin Resmi',
        'label' => 'PPIU & PIHK Terdaftar',
        'detail' => 'PPIU 23122200020530001/2024 dan PIHK 14122301176270003 sebagai landasan hukum operasional yang amanah.',
        'icon' => 'badge-verified',
        'layered_icon' => 'shield-gold',
    ],
    [
        'value' => '5 Titik Layanan',
        'label' => 'Kantor & Jaringan Perwakilan',
        'detail' => 'Kantor Cordova Group di Tangerang, Kantor Pusat PT. Adam Indonesia di Malang, serta perwakilan Cepu, Pasuruan, dan Jember.',
        'icon' => 'map',
        'layered_icon' => 'pin-gold',
    ],
];

$cordovaPricelist = [
    'id' => 'umroh-akhir-tahun-2027',
    'category' => 'cordova',
    'category_label' => 'Pricelist Resmi Cordova Group 2027',
    'title' => 'Umroh Akhir Tahun 2027',
    'subtitle' => 'November - Desember 2027 · Jembatan Menuju Baitullah',
    'duration' => '9 Hari ALL IN',
    'duration_key' => '9',
    'route' => 'Makkah 4 Hari · Madinah 3 Hari',
    'price_prefix' => 'Start From',
    'price_amount' => 'Rp 29,9 Juta',
    'price_display' => 'Start From Rp 29,9 Juta',
    'price_note' => 'Paket ALL IN 9 Hari · November - Desember 2027',
    'hotel_madinah_name' => 'Dar Al Salam Andalus',
    'hotel_madinah_meta' => '3 Hari · 5 Menit Menuju Masjid Nabawi',
    'hotel_madinah' => 'Dar Al Salam Andalus (3 Hari | 5 Menit Menuju Masjid Nabawi)',
    'hotel_makkah_name' => 'Snood Ajyad',
    'hotel_makkah_meta' => '4 Hari · 5 Menit Menuju Masjidil Haram',
    'hotel_makkah' => 'Snood Ajyad (4 Hari | 5 Menit Menuju Masjidil Haram)',
    'airlines' => ['Saudia', 'Emirates', 'Qatar Airways', 'Garuda Indonesia'],
    'image' => 'packages/pkg-umroh-2027.webp',
    'brochure' => 'packages/brosur-umroh-2027-23kg.webp',
    'brochure_ver' => '4',
    'brochure_w' => $imgManifest['packages/brosur-umroh-2027.webp'][0] ?? 819,
    'brochure_h' => $imgManifest['packages/brosur-umroh-2027.webp'][1] ?? 1024,
    'pdf_url' => 'assets/docs/Cordova-Group-2027.pdf',
    'include' => [
        'Tiket Pesawat PP',
        'Bagasi 23 kg',
        'Visa Umroh',
        'Makan 3x Sehari',
        'Handling Airport PP',
        'Asuransi Perjalanan',
        'Transportasi Saudi',
        'Bimbingan Manasik',
        'Air Zam-Zam 5L',
        'Perlengkapan Fullset',
        'Handling Hotel',
        'Tour Leader & Muthowif',
    ],
    'bonuses' => [
        [
            'title' => 'Free Penginapan Transit Jeddah',
            'desc' => 'Istirahat nyaman di Jeddah sebelum penerbangan pulang ke tanah air.',
            'icon' => 'building-office',
            'icon_img' => 'assets/img/icons/bonus-hotel.png',
        ],
        [
            'title' => 'Free Tour Kapal Pesiar Al Ahlam Jeddah',
            'desc' => 'City tour menyusuri pesisir Laut Merah bersama rombongan jamaah.',
            'icon' => 'compass',
            'icon_img' => 'assets/img/icons/bonus-yacht.png',
        ],
        [
            'title' => 'Free Visit Museum Haramain - Makkah',
            'desc' => 'Kunjungan edukatif mengenal sejarah arsitektur Masjidil Haram dan Nabawi.',
            'icon' => 'kaaba',
            'icon_img' => 'assets/img/icons/bonus-museum.png',
        ],
        [
            'title' => 'Free Dinner di Restoran Sarmad',
            'desc' => 'Jamuan makan malam hangat khas Timur Tengah di Jeddah.',
            'icon' => 'award',
            'icon_img' => 'assets/img/icons/bonus-dinner.png',
        ],
        [
            'title' => 'Dokumentasi Lengkap',
            'desc' => 'Diabadikan oleh tim dokumenter resmi sepanjang rangkaian ibadah.',
            'icon' => 'camera-retro',
            'icon_img' => 'assets/img/icons/bonus-camera.png',
        ],
        [
            'title' => 'City Tour Jeddah',
            'desc' => 'Kunjungan destinasi pilihan dan suasana kota pesisir Jeddah sebelum pulang.',
            'icon' => 'map',
            'icon_img' => 'assets/img/icons/bonus-jeddah.png',
        ],
    ],
    'exclude' => [
        'Pembuatan atau perpanjangan paspor',
        'Vaksinasi yang dipersyaratkan',
        'Kelebihan bagasi di luar ketentuan maskapai dan keperluan pribadi',
    ],
];

$programs = [$cordovaPricelist];

$cordovaCompanionPrograms = [
    [
        'id' => 'rombongan-cordova',
        'badge' => 'Program Khusus Lembaga',
        'title' => 'Umroh Rombongan Sekolah, Yayasan & Instansi',
        'desc' => 'Dirancang fleksibel untuk rombongan guru, pegawai, keluarga besar, maupun instansi seperti keberangkatan Cordova Islamic School Indonesia. Jadwal, pilihan hotel, dan pembimbing disesuaikan dengan kebutuhan rombongan Anda.',
        'cta_label' => 'Diskusikan Jadwal Rombongan',
        'select_value' => 'Umroh Rombongan Sekolah / Yayasan / Instansi (Cordova Group)',
    ],
    [
        'id' => 'khusus-haji-mitra',
        'badge' => 'Layanan Mitra Berizin PIHK',
        'title' => 'Permintaan Jadwal Khusus & Konsultasi Haji',
        'desc' => 'Membutuhkan keberangkatan di luar periode Akhir Tahun 2027 atau informasi Haji Furodha tanpa antre? Cordova Group siap mendampingi pendaftaran bersama mitra penyelenggara resmi PT. Adam Indonesia Bahagia (PPIU & PIHK).',
        'cta_label' => 'Konsultasi Program Khusus',
        'select_value' => 'Konsultasi Program Khusus / Haji (Bersama Mitra Resmi PIHK)',
    ],
];

$galleryJsonPath = __DIR__ . '/gallery.json';
$galleryData = file_exists($galleryJsonPath)
    ? json_decode((string) file_get_contents($galleryJsonPath), true)
    : ['total_photos' => 0, 'days' => []];
$journeyDays = $galleryData['days'] ?? [];
$totalGalleryPhotos = (int) ($galleryData['total_photos'] ?? 0);

$ebookJsonPath = __DIR__ . '/ebook.json';
$masterEbook = file_exists($ebookJsonPath)
    ? (json_decode((string) file_get_contents($ebookJsonPath), true) ?: [])
    : [];

$feedIgJsonPath = __DIR__ . '/feed-ig.json';
$feedIg = file_exists($feedIgJsonPath)
    ? (json_decode((string) file_get_contents($feedIgJsonPath), true) ?: [])
    : [];

$teamMembers = [
    [
        'name' => 'Putri Nur Aisyiah Labaika',
        'role' => 'Owner Cordova Group',
        'org' => 'Pimpinan & Pengawal Utama Rombongan',
        'summary' => 'Memimpin langsung pelayanan jamaah Cordova Group dengan komitmen Khidmah, Amanah, dan Barakah sejak persiapan di tanah air hingga kembali bersama keluarga.',
        'image' => 'team/owner-cordova.webp',
    ],
    [
        'name' => 'H. Muhammad Nahrowi',
        'role' => 'Owner PT. Adam Indonesia Bahagia',
        'org' => 'Mitra Penyelenggara Resmi (PPIU & PIHK)',
        'summary' => 'Memimpin penyelenggaraan perjalanan Umrah dan Haji sejak 2016 dengan prinsip Syiar, Muamalah, Berkah tanpa hutang dan tanpa riba.',
        'image' => 'team/owner-adam.webp',
    ],
    [
        'name' => 'Muhamad Riski Ramadhan',
        'role' => 'Tour Leader & Dokumenter',
        'org' => 'Pendamping Rombongan & Dokumentasi',
        'summary' => 'Mengawal kesiapan rombongan sejak keberangkatan, koordinasi akomodasi hotel, sekaligus mendokumentasikan setiap momen berharga jamaah di Tanah Suci.',
        'image' => 'team/tim-dokumenter.webp',
    ],
    [
        'name' => 'Muhammad Nursyef Azmi',
        'role' => 'Muthowif',
        'org' => 'Pembimbing Ibadah di Tanah Suci',
        'summary' => 'Membimbing langsung pelaksanaan manasik, niat miqot, thawaf, sa\'i, serta ziarah bersejarah di Madinah dan Makkah.',
        'image' => 'team/muthowif.webp',
    ],
    [
        'name' => 'Anas Baharudin',
        'role' => 'Tim Based on Saudi',
        'org' => 'Koordinator & Pendamping di Arab Saudi',
        'summary' => 'Personel Cordova Group yang berdomisili dan bersiaga langsung di Arab Saudi untuk mengawal koordinasi operasional, akomodasi, serta kelancaran ibadah jamaah di Madinah, Makkah, dan Jeddah.',
        'image' => 'team/anas-baharudin.webp',
    ],
];

$handlingTeam = [
    'role' => 'Tim Handling',
    'org' => 'Tim Handling Lapangan Arab Saudi',
    'summary' => 'Tim handling lapangan yang bersiaga sejak kedatangan jamaah di Bandara Internasional King Abdulaziz Jeddah, mengurus penyambutan, bagasi, transportasi bus, hingga kepulangan menuju tanah air.',
    'image' => 'team/tim-handling-jeddah.webp',
];

$airlines = [
    [
        'name' => 'Saudia Airlines',
        'filter' => 'Saudia',
        'logo' => 'airlines/saudia.png',
        'shape' => 'tall',
    ],
    [
        'name' => 'Emirates',
        'filter' => 'Emirates',
        'logo' => 'airlines/emirates.png',
        'shape' => 'tall',
    ],
    [
        'name' => 'Qatar Airways',
        'filter' => 'Qatar Airways',
        'logo' => 'airlines/qatar.png',
        'shape' => 'wide',
    ],
    [
        'name' => 'Garuda Indonesia',
        'filter' => 'Garuda Indonesia',
        'logo' => 'airlines/garuda.png',
        'shape' => 'wide',
    ],
];

$adamProfile = [
    'vision' => 'Menjadi salah satu perusahaan travel Ibadah Umrah dan Haji yang dikenal di Indonesia.',
    'missions' => [
        'Melayani tamu-tamu Allah yang pergi ke tanah suci dengan sepenuh hati.',
        'Ikut serta dalam menyebarkan syiar Islam kepada jamaah melalui program berangkat Umrah dan Haji.',
    ],
    'history' => [
        'PT. Adam Indonesia Bahagia merupakan biro perjalanan yang secara administratif berdiri pada tahun 2023 dan bekerja sama dengan travel berizin, serta telah memberangkatkan banyak jamaah Umrah sejak tahun 2016 (lebih dari 8 tahun pengalaman pelayanan prima).',
        'Selain ibadah Umrah dan Haji, biro ini bergerak di bidang jasa perjalanan dan pelayanan wisata domestik maupun mancanegara, termasuk layanan study tour, visit company, dan study visit program.',
        'Didukung tim yang membantu mengurus dokumen dan mengantar reservasi dari manapun Anda berada dengan pelayanan yang hangat, ramah, terbuka, dan mengutamakan kepuasan jamaah.',
    ],
    'greeting' => [
        'opening' => "Assalamu'alaikum warahmatullahi wabarakatuh",
        'body' => 'Puji syukur kehadirat Allah Ta\'ala yang telah mencurahkan nikmat, karunia, serta hidayah-Nya kepada kita semua. Kepariwisataan berwawasan Agama (Religious Tourism) yang terus berkembang semakin pesat di Indonesia membutuhkan berbagai pelayanan untuk memenuhi tingginya minat masyarakat yang ingin berwisata religius setiap tahunnya. Hadirnya PT. Adam Indonesia Bahagia berperan memajukan kepariwisataan berwawasan Agama dengan produk dan tujuan kepuasan serta kepercayaan sesuai moto kami yaitu "Melayani Anda adalah Kebanggaan Kami" yang dapat menjadi mitra terbaik dan terpercaya bagi jamaah.',
        'closing' => "Wassalamu'alaikum warahmatullahi wabarakatuh",
        'author' => 'M. Zainuddin Muzaini',
        'role' => 'Direktur Utama PT. Adam Indonesia Bahagia',
    ],
    'organization' => [
        ['role' => 'Dewan Komisaris', 'name' => 'H. Muhammad Nahrowi'],
        ['role' => 'Direktur Utama', 'name' => 'H. Ahmad Zainuddin'],
        ['role' => 'Direktur Operasional', 'name' => 'H. Fahrur Rozi'],
        ['role' => 'Manager Finance', 'name' => 'H. Muhammad Fatoni'],
        ['role' => 'Staff Dokumen', 'name' => 'Ahmad Hadziq Afifuddin'],
        ['role' => 'Staff Desain', 'name' => 'Ahmad Doni Alfredo'],
    ],
    'archives' => [
        [
            'image' => 'about/adam-nov-2024-quba.webp',
            'label' => 'Keberangkatan 04 - 19 November 2024',
            'caption' => 'Rombongan Jamaah Umrah PT. Adam Indonesia Bahagia di pelataran Masjid Quba, Madinah.',
        ],
        [
            'image' => 'about/adam-des-2024-bandara.webp',
            'label' => 'Keberangkatan 09 - 24 Desember 2024',
            'caption' => 'Pelepasan rombongan Jamaah Umrah PT. Adam Indonesia Bahagia di bandara keberangkatan.',
        ],
    ],
];

// Verified regulatory & official operating entities only (unverified associations such as IATA/ASITA/AMPHURI
// are intentionally excluded until client confirms active membership).
$legalEndorsements = [
    [
        'type' => 'image',
        'logo' => 'legal/kemenag-ri.png',
        'title' => 'Kementerian Agama RI',
        'sub' => 'Izin Resmi PPIU & PIHK',
    ],
    [
        'type' => 'image',
        'logo' => 'legal/siskopatuh.png',
        'title' => 'SISKOPATUH & 5 Pasti',
        'sub' => 'Pengawasan Resmi Kemenag RI',
    ],
    [
        'type' => 'image',
        'logo' => 'brand/adam-logo.png',
        'title' => 'PT. Adam Indonesia Bahagia',
        'sub' => 'PIHK 14122301176270003',
    ],
    [
        'type' => 'image',
        'logo' => 'brand/cordova-emblem.png',
        'title' => 'Cordova Group',
        'sub' => 'Yayasan Cordova Indonesia',
    ],
];
