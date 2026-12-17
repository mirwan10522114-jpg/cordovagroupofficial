<?php
declare(strict_types=1);
require __DIR__ . '/data/content.php';
require __DIR__ . '/includes/icons.php';

function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$waDirectHref = 'https://wa.me/' . $site['whatsapp_raw'] . '?text=' . rawurlencode("Assalamu'alaikum Cordova Group, saya ingin konsultasi mengenai program Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Juta).");

$flatPhotos = [];
$flatCounter = 0;
foreach ($journeyDays as $dIdx => $day) {
    foreach ($day['moments'] as $moment) {
        foreach ($moment['photos'] as $p) {
            $flatPhotos[] = [
                'flat_idx' => $flatCounter,
                'id' => $p['id'],
                'full' => $p['full'],
                'w' => (int) $p['w'],
                'h' => (int) $p['h'],
                'title' => $p['title'],
                'location' => $p['location'],
                'caption' => $p['caption'],
                'day_label' => $day['day'] . ' (' . $day['date_ref'] . ')',
                'moment_label' => $p['moment_label'],
                'index_in_moment' => (int) $p['index_in_moment'],
                'total_in_moment' => (int) $p['total_in_moment'],
            ];
            $flatCounter++;
        }
    }
}

$extraGalleryPhotos = [
    [
        'id' => 'galeri-khandamah-1',
        'full' => 'assets/img/gallery/ref_extra/jabal_khandamah_real.jpg',
        'thumb' => 'assets/img/gallery/thumb/galeri_jabal-khandamah_01.webp',
        'w' => 1600,
        'h' => 2844,
        'title' => 'Potret Keluarga di Jabal Khandamah',
        'location' => 'Jabal Khandamah, Makkah',
        'caption' => 'Dokumentasi asli keluarga jamaah Cordova Group berlatar Menara Zamzam saat senja.',
        'day_label' => 'Galeri Pilihan',
        'moment_label' => 'Jabal Khandamah',
        'index_in_moment' => 1,
        'total_in_moment' => 2,
    ],
    [
        'id' => 'galeri-khandamah-2',
        'full' => 'assets/img/gallery/ref_extra/jabal_khandamah_panorama.jpg',
        'thumb' => 'assets/img/gallery/thumb/galeri_jabal-khandamah_02.webp',
        'w' => 1600,
        'h' => 2844,
        'title' => 'Panorama Senja Jabal Khandamah',
        'location' => 'Jabal Khandamah, Makkah',
        'caption' => 'Panorama perbukitan Jabal Khandamah menghadap cakrawala Kota Makkah.',
        'day_label' => 'Galeri Pilihan',
        'moment_label' => 'Jabal Khandamah',
        'index_in_moment' => 2,
        'total_in_moment' => 2,
    ],
    [
        'id' => 'galeri-thaif-1',
        'full' => 'assets/img/gallery/ref_extra/thaif_02.jpg',
        'thumb' => 'assets/img/gallery/thumb/galeri_city-tour-thaif_01.webp',
        'w' => 720,
        'h' => 1280,
        'title' => 'Kabin Kereta Gantung Al-Hada',
        'location' => 'Telefric Al-Hada, Kota Thaif',
        'caption' => 'Kebersamaan keluarga jamaah Cordova Group di dalam kabin kereta gantung Al-Hada Thaif.',
        'day_label' => 'Galeri Pilihan',
        'moment_label' => 'City Tour Thaif',
        'index_in_moment' => 1,
        'total_in_moment' => 2,
    ],
    [
        'id' => 'galeri-thaif-2',
        'full' => 'assets/img/gallery/ref_extra/thaif_03_real.jpg',
        'thumb' => 'assets/img/gallery/thumb/galeri_city-tour-thaif_02.webp',
        'w' => 1240,
        'h' => 900,
        'title' => 'Panorama Pegunungan Thaif',
        'location' => 'Telefric Al-Hada, Kota Thaif',
        'caption' => 'Suasana sejuk pegunungan Kota Thaif dari jalur kereta gantung Telefric Al-Hada.',
        'day_label' => 'Galeri Pilihan',
        'moment_label' => 'City Tour Thaif',
        'index_in_moment' => 2,
        'total_in_moment' => 2,
    ],
];
$extraStartIdx = $flatCounter;
foreach ($extraGalleryPhotos as $ep) {
    $ep['flat_idx'] = $flatCounter;
    $flatPhotos[] = $ep;
    $flatCounter++;
}

$docsJson = json_encode([
    'photos' => $flatPhotos,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$cssVer = @filemtime(__DIR__ . '/assets/css/style.css') ?: 1;
$docsJsVer = @filemtime(__DIR__ . '/assets/js/dokumentasi.js') ?: 1;
$iconJsVer = @filemtime(__DIR__ . '/assets/js/icon-motion.js') ?: 1;
$firstPhoto = $flatPhotos[0] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dokumentasi Perjalanan 9 Hari (<?= $totalGalleryPhotos ?> Foto) | Cordova Group</title>
  <meta name="description" content="Arsip lengkap <?= $totalGalleryPhotos ?> foto dokumentasi asli perjalanan Umroh 9 Hari jamaah Cordova Group bersama PT. Adam Indonesia Bahagia dari Jakarta, Madinah, Makkah, hingga Jeddah.">
  <link rel="icon" type="image/png" href="assets/img/brand/cordova-emblem.png?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&amp;family=Lora:ital,wght@0,500;0,600;0,700;1,500;1,600&amp;family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVer ?>">
</head>
<body>
  <a class="skip-link" href="#konten-dokumentasi">Lewati ke galeri dokumentasi</a>

  <!-- Solid Corporate Header -->
  <header class="site-header site-header--solid" id="site-header">
    <div class="container site-header__inner">
      <a class="brand-lockup" href="index.php#beranda" aria-label="Beranda Cordova Group dan PT. Adam Indonesia Bahagia">
        <img class="brand-lockup__emblem" src="assets/img/brand/cordova-emblem.png?v=2" alt="Logo Cordova Group" <?= img_dims('brand/cordova-emblem.png', $imgManifest) ?>>
        <span class="brand-lockup__text">
          <span class="brand-lockup__name">CORDOVA GROUP</span>
          <span class="brand-lockup__sub">UMROH &amp; HAJI</span>
        </span>
      </a>

      <nav class="main-nav" aria-label="Navigasi utama">
        <a href="index.php#tentang">Tentang Kami</a>
        <a href="index.php#layanan">Layanan</a>
        <a href="index.php#program">Pricelist 2027</a>
        <a href="index.php#perjalanan">Perjalanan</a>
        <a href="dokumentasi.php" aria-current="page">Dokumentasi</a>
        <a href="index.php#ebook">E-Book</a>
        <a href="index.php#tim">Tim Kami</a>
        <a href="index.php#kontak">Kontak</a>
      </nav>

      <div class="header-actions">
        <a class="btn btn-primary btn-sm header-cta-desktop" href="<?= h($waDirectHref) ?>" target="_blank" rel="noopener noreferrer">
          <span>Konsultasi Umroh</span>
          <span class="btn__disc"><?= svg_icon('phone') ?></span>
        </a>
        <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="mobile-drawer">
          <?= svg_icon('menu') ?>
          <span>Menu</span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Menu navigasi mobile">
    <div class="mobile-drawer__backdrop"></div>
    <div class="mobile-drawer__panel">
      <div class="mobile-drawer__head">
        <span class="brand-lockup__name" style="font-size:1.15rem;">CORDOVA GROUP</span>
        <button type="button" class="mobile-drawer__close" id="drawer-close" aria-label="Tutup menu navigasi">
          <?= svg_icon('close') ?>
        </button>
      </div>
      <nav class="mobile-drawer__nav" aria-label="Navigasi mobile">
        <a href="index.php#beranda">Beranda</a>
        <a href="index.php#tentang">Tentang Yayasan &amp; Legalitas</a>
        <a href="index.php#layanan">Layanan Perjalanan</a>
        <a href="index.php#program">Pricelist Umroh 2027 (Rp 29,9 Jt)</a>
        <a href="index.php#perjalanan">Perjalanan 9 Hari</a>
        <a href="dokumentasi.php" aria-current="page">Dokumentasi (<?= $totalGalleryPhotos ?> Foto)</a>
        <a href="index.php#ebook">Master E-Book (<?= (int) ($masterEbook['total_pages'] ?? 0) ?> Halaman)</a>
        <a href="index.php#tim">Tim Pendamping</a>
        <a href="index.php#kontak">Alamat Kantor &amp; Konsultasi</a>
      </nav>
      <div class="mobile-drawer__footer">
        <a class="btn btn-primary" href="<?= h($waDirectHref) ?>" target="_blank" rel="noopener noreferrer">
          <?= svg_icon('phone') ?>
          <span>WhatsApp <?= h($site['whatsapp_display']) ?></span>
        </a>
        <a class="btn btn-ghost-light" href="<?= h($site['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">
          <?= svg_icon('instagram') ?>
          <span><?= h($site['instagram_handle']) ?></span>
        </a>
      </div>
    </div>
  </div>

  <main id="konten-dokumentasi">
    <!-- Clean Editorial Archive Header -->
    <section class="docs-hero surface-ivory">
      <div class="container">
        <div class="docs-breadcrumb">
          <a href="index.php">Beranda</a>
          <span aria-hidden="true">/</span>
          <span>Dokumentasi Perjalanan</span>
        </div>

        <div class="docs-hero__row">
          <div>
            <h1 class="section-title">
              Dokumentasi <span class="tone-warm">Perjalanan 9 Hari</span>
            </h1>
            <p class="section-lead">
              Kumpulan <?= $totalGalleryPhotos ?> foto asli dokumentasi perjalanan jamaah Cordova Group. Saring per hari atau klik foto untuk melihat ukuran penuh.
            </p>
          </div>
          <a class="btn btn-ghost-dark btn-sm" href="index.php#perjalanan">
            <?= svg_icon('chev-left') ?>
            <span>Kembali ke Beranda</span>
          </a>
        </div>

        <div class="docs-filter-wrap" role="group" aria-label="Saring dokumentasi berdasarkan hari perjalanan">
          <button type="button" class="docs-day-chip" data-docs-day="all" aria-pressed="true">
            Semua Foto (<?= $totalGalleryPhotos ?>)
          </button>
          <?php foreach ($journeyDays as $dIdx => $day): ?>
            <button type="button" class="docs-day-chip" data-docs-day="<?= $dIdx ?>" aria-pressed="false">
              <?= h($day['day']) ?> (<?= (int) $day['photo_count'] ?>)
            </button>
          <?php endforeach; ?>
        </div>

        <p class="docs-status-bar" id="docs-status-bar" aria-live="polite">
          Menampilkan seluruh <?= $totalGalleryPhotos ?> dokumentasi asli dari 8 hari perjalanan (23 momen).
        </p>
      </div>
    </section>

    <!-- Pure Visual 124-Photo Gallery Wall (No Repeated Storytelling Blocks) -->
    <section class="docs-archive surface-white">
      <div class="container">
        <div class="docs-grid docs-grid--wall" id="docs-photo-grid">
          <?php
          $globalIdx = 0;
          foreach ($journeyDays as $dIdx => $day):
            foreach ($day['moments'] as $moment):
              foreach ($moment['photos'] as $p):
          ?>
            <button
              type="button"
              class="docs-photo-btn"
              data-day-idx="<?= $dIdx ?>"
              data-open-lightbox="<?= $globalIdx ?>"
              aria-label="Perbesar foto <?= $globalIdx + 1 ?>: <?= h($p['moment_label']) ?>"
            >
              <img
                src="<?= h($p['thumb']) ?>"
                alt="<?= h($p['moment_label']) ?> - <?= h($day['day']) ?>"
                width="320"
                height="210"
                loading="lazy"
              >
              <span class="docs-photo-btn__hover"><?= h($day['day']) ?> · <?= h($p['moment_label']) ?></span>
            </button>
          <?php
                $globalIdx++;
              endforeach;
            endforeach;
          endforeach;
          ?>
        </div>
      </div>
    </section>

    <!-- Separate Archive Gallery for Destinations Outside the 28 Nov - 6 Des Route -->
    <section class="docs-archive surface-ivory" id="galeri-pilihan" aria-labelledby="galeri-pilihan-heading">
      <div class="container">
        <div class="docs-day-head">
          <div>
            <h2 id="galeri-pilihan-heading">Galeri Destinasi Pilihan</h2>
            <p class="section-lead" style="margin-top:6px;">
              Arsip dokumentasi asli destinasi di luar rangkaian perjalanan 28 November &ndash; 6 Desember: Jabal Khandamah dan City Tour Thaif.
            </p>
          </div>
          <span class="docs-day-head__meta"><?= count($extraGalleryPhotos) ?> Foto Asli · Di Luar Rute Utama</span>
        </div>

        <div class="docs-grid" id="docs-extra-grid">
          <?php foreach ($extraGalleryPhotos as $eOffset => $ep): ?>
            <button
              type="button"
              class="docs-photo-btn"
              data-open-lightbox="<?= $extraStartIdx + $eOffset ?>"
              aria-label="Perbesar foto galeri: <?= h($ep['title']) ?>"
            >
              <img
                src="<?= h($ep['thumb']) ?>"
                alt="<?= h($ep['title']) ?> - <?= h($ep['location']) ?>"
                width="320"
                height="210"
                style="object-position:center;"
                loading="lazy"
              >
              <span class="docs-photo-btn__hover"><?= h($ep['moment_label']) ?> · <?= h($ep['location']) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <!-- Grounded Corporate Footer -->
  <footer class="site-footer surface-dark">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="brand-lockup" href="index.php#beranda">
            <img class="brand-lockup__emblem" src="assets/img/brand/cordova-emblem.png?v=2" alt="Logo Cordova Group" <?= img_dims('brand/cordova-emblem.png', $imgManifest) ?> loading="lazy">
            <span class="brand-lockup__text">
              <span class="brand-lockup__name">CORDOVA GROUP</span>
              <span class="brand-lockup__sub">UMROH &amp; HAJI</span>
            </span>
          </a>
          <p>
            Perluasan khidmat Yayasan Cordova dari dunia pendidikan menuju pelayanan perjalanan ibadah Umroh dan Haji yang amanah bersama PT. Adam Indonesia Bahagia.
          </p>
          <div class="footer-legal-pill">
            <img src="assets/img/legal/kemenag-ri.png?v=2" alt="Logo Kementerian Agama RI" <?= img_dims('legal/kemenag-ri.png', $imgManifest) ?> loading="lazy">
            <span>
              Terdaftar Resmi Kementerian Agama RI<br>
              Izin PPIU: <?= h($site['ppiu']) ?><br>
              Izin PIHK: <?= h($site['pihk']) ?>
            </span>
          </div>
        </div>

        <div class="footer-col">
          <h4>Navigasi Halaman</h4>
          <ul class="footer-links">
            <li><a href="index.php#tentang">Tentang Yayasan &amp; Legalitas</a></li>
            <li><a href="index.php#layanan">Layanan Perjalanan</a></li>
            <li><a href="index.php#program">Pricelist Umroh 2027</a></li>
            <li><a href="index.php#perjalanan">Perjalanan 9 Hari</a></li>
            <li><a href="dokumentasi.php">Dokumentasi (<?= $totalGalleryPhotos ?> Foto)</a></li>
            <li><a href="index.php#ebook">Master E-Book (<?= (int) ($masterEbook['total_pages'] ?? 0) ?> Halaman)</a></li>
            <li><a href="index.php#tim">Tim Pendamping</a></li>
            <li><a href="index.php#kontak">Alamat Kantor &amp; Konsultasi</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Saluran Resmi</h4>
          <ul class="footer-links">
            <li>
              <a href="<?= h($waDirectHref) ?>" target="_blank" rel="noopener noreferrer">
                WhatsApp: <?= h($site['whatsapp_display']) ?>
              </a>
            </li>
            <li>
              <a href="<?= h($site['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">
                Instagram Cordova: <?= h($site['instagram_handle']) ?>
              </a>
            </li>
            <li>
              <a href="<?= h($site['adam_web']) ?>" target="_blank" rel="noopener noreferrer">
                Website Resmi: cordovagroupofficial.com
              </a>
            </li>
            <li>
              <a href="<?= h($site['adam_web_alt']) ?>" target="_blank" rel="noopener noreferrer">
                Portal Syiar: pensyiarbaitullah.com
              </a>
            </li>
            <li>
              <a href="<?= h($site['adam_ig_url']) ?>" target="_blank" rel="noopener noreferrer">
                Instagram PT. Adam Indonesia: <?= h($site['adam_ig']) ?>
              </a>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 Cordova Group &amp; PT. Adam Indonesia Bahagia. Seluruh dokumentasi adalah arsip perjalanan resmi jamaah.</span>
        <span>Jembatan Menuju Baitullah</span>
      </div>
    </div>
  </footer>

  <!-- Full-Screen 124-Photo Lightbox -->
  <div class="modal-backdrop" id="photo-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
    <div class="lightbox-dialog">
      <div class="lightbox-top">
        <span class="lightbox-counter" id="lightbox-counter">1 / <?= $totalGalleryPhotos ?></span>
        <button type="button" class="mobile-drawer__close" id="lightbox-close" aria-label="Tutup galeri foto">
          <?= svg_icon('close') ?>
        </button>
      </div>
      <div class="lightbox-media">
        <img id="lightbox-img" src="<?= $firstPhoto ? h($firstPhoto['full']) : '' ?>" alt="Dokumentasi perjalanan jamaah Cordova Group" width="<?= $firstPhoto ? (int) $firstPhoto['w'] : 1280 ?>" height="<?= $firstPhoto ? (int) $firstPhoto['h'] : 853 ?>">
      </div>
      <div class="lightbox-caption lightbox-caption--minimal">
        <h3 id="lightbox-title">Dokumentasi Perjalanan</h3>
      </div>
      <div class="lightbox-controls">
        <button type="button" class="btn btn-ghost-light btn-sm" id="lightbox-prev">Foto Sebelumnya</button>
        <button type="button" class="btn btn-primary btn-sm" id="lightbox-next">Foto Berikutnya</button>
      </div>
    </div>
  </div>

  <script id="cordova-docs-data" type="application/json"><?= $docsJson ?></script>
  <script src="assets/js/dokumentasi.js?v=<?= $docsJsVer ?>" defer></script>
  <script src="assets/js/icon-motion.js?v=<?= $iconJsVer ?>" defer></script>
</body>
</html>
