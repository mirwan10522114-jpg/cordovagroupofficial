<?php
declare(strict_types=1);
require __DIR__ . '/data/content.php';
require __DIR__ . '/includes/icons.php';

function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function short_airline(string $airline): string {
    return $airline === 'Garuda Indonesia' ? 'Garuda' : $airline;
}

$clientJson = json_encode([
    'waRaw' => $site['whatsapp_raw'],
    'programs' => $programs,
    'cordovaPricelist' => $cordovaPricelist,
    'journeyDays' => $journeyDays,
    'ebook' => $masterEbook,
    'feedIg' => $feedIg,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$feedSlides = $feedIg['slides'] ?? [];
$feedTotal = (int) ($feedIg['total_slides'] ?? count($feedSlides));
$feedFirst = $feedSlides[0] ?? null;

$ebookPages = $masterEbook['pages'] ?? [];
$ebookChapters = $masterEbook['chapters'] ?? [];
$ebookLockedHighlights = $masterEbook['locked_highlights'] ?? [];
$ebookTotalPages = (int) ($masterEbook['total_pages'] ?? 45);
$ebookPreviewCount = (int) ($masterEbook['preview_count'] ?? count($ebookPages));
$ebookLockedCount = (int) ($masterEbook['locked_count'] ?? max(0, $ebookTotalPages - $ebookPreviewCount));
$ebookCover = $ebookPages[0] ?? null;
$ebookSecond = $ebookPages[3] ?? ($ebookPages[1] ?? null);
$ebookQuickSlots = [
    ['idx' => 0, 'label' => 'Sampul'],
    ['idx' => 1, 'label' => 'Profil'],
    ['idx' => 3, 'label' => 'Pricelist'],
    ['idx' => 5, 'label' => 'Alur 9 Hari'],
];

$waDirectHref = 'https://wa.me/' . $site['whatsapp_raw'] . '?text=' . rawurlencode("Assalamu'alaikum Cordova Group, saya ingin konsultasi mengenai program Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Juta).");
$waCordovaHref = 'https://wa.me/' . $site['whatsapp_raw'] . '?text=' . rawurlencode("Assalamu'alaikum Cordova Group, saya ingin mendaftar / konsultasi paket Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Juta). Mohon info ketersediaan kursi dan syarat pendaftarannya.");

$firstDay = $journeyDays[0] ?? null;
$firstMoment = $firstDay['moments'][0] ?? null;
$firstPhoto = $firstMoment['photos'][0] ?? null;
$firstIsPortrait = $firstPhoto && ((int) $firstPhoto['h'] > (int) $firstPhoto['w']);

$cssVer = @filemtime(__DIR__ . '/assets/css/style.css') ?: 1;
$jsVer = @filemtime(__DIR__ . '/assets/js/app.js') ?: 1;
$iconJsVer = @filemtime(__DIR__ . '/assets/js/icon-motion.js') ?: 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cordova Group x PT. Adam Indonesia Bahagia | Jembatan Menuju Baitullah</title>
  <meta name="description" content="Cordova Group (Yayasan Cordova) bersama PT. Adam Indonesia Bahagia (PPIU 23122200020530001/2024 &amp; PIHK 14122301176270003) melayani perjalanan Umroh dan Haji dengan bimbingan amanah dan 124 dokumentasi perjalanan asli.">
  <link rel="icon" type="image/png" href="assets/img/brand/cordova-emblem.png?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&amp;family=Lora:ital,wght@0,500;0,600;0,700;1,500;1,600&amp;family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=<?= $cssVer ?>">
</head>
<body>
  <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

  <!-- Translucent Floating Header that Morphs Smoothly on Scroll -->
  <header class="site-header" id="site-header">
    <div class="container site-header__inner">
      <a class="brand-lockup" href="#beranda" aria-label="Beranda Cordova Group dan PT. Adam Indonesia Bahagia">
        <img class="brand-lockup__emblem" src="assets/img/brand/cordova-emblem.png?v=2" alt="Logo Cordova Group" <?= img_dims('brand/cordova-emblem.png', $imgManifest) ?>>
        <span class="brand-lockup__text">
          <span class="brand-lockup__name">CORDOVA GROUP</span>
          <span class="brand-lockup__sub">UMROH &amp; HAJI</span>
        </span>
      </a>

      <nav class="main-nav" aria-label="Navigasi utama">
        <a href="#tentang">Tentang Kami</a>
        <a href="#layanan">Layanan</a>
        <a href="#program">Pricelist 2027</a>
        <a href="#perjalanan">Perjalanan</a>
        <a href="dokumentasi.php">Dokumentasi</a>
        <a href="#ebook">E-Book</a>
        <a href="#tim">Tim Kami</a>
        <a href="#kontak">Kontak</a>
      </nav>

      <div class="header-actions">
        <a class="btn btn-primary btn-sm header-cta-desktop" href="<?= h($waDirectHref) ?>" target="_blank" rel="noopener noreferrer">
          <?= svg_icon('phone') ?>
          <span>Konsultasi Umroh</span>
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
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang Yayasan &amp; Legalitas</a>
        <a href="#layanan">Layanan Perjalanan</a>
        <a href="#program">Pricelist Umroh 2027 (Rp 29,9 Jt)</a>
        <a href="#perjalanan">Perjalanan 9 Hari</a>
        <a href="dokumentasi.php">Dokumentasi (<?= $totalGalleryPhotos ?> Foto)</a>
        <a href="#ebook">Master E-Book (<?= (int) ($masterEbook['total_pages'] ?? 0) ?> Halaman)</a>
        <?php if (!empty($feedSlides)): ?>
        <a href="#feed-ig">Feed Instagram (<?= $feedTotal ?> Slide)</a>
        <?php endif; ?>
        <a href="#tim">Tim Pendamping</a>
        <a href="#kontak">Alamat Kantor &amp; Konsultasi</a>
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

  <main id="konten-utama">
    <!-- 1. Hero Section + Tilted Plaque + Clean Executive Summary Bar -->
    <div class="hero-wrap surface-ivory" id="beranda">
      <section class="hero" aria-labelledby="hero-heading">
        <div class="hero__media">
          <img
            class="hero__img"
            src="assets/img/hero/hero-kaabah.webp"
            alt="Jamaah Cordova Group memanjatkan doa bersama di hadapan Ka'bah, Masjidil Haram Makkah"
            <?= img_dims('hero/hero-kaabah.webp', $imgManifest) ?>
            fetchpriority="high"
          >
          <div class="hero__scrim" aria-hidden="true"></div>
        </div>

        <div class="container hero__content">
          <div class="hero-seals" aria-label="Mitra resmi dan pengawasan pemerintah">
            <img src="assets/img/brand/adam-logo.png?v=2" alt="PT. Adam Indonesia Bahagia" <?= img_dims('brand/adam-logo.png', $imgManifest) ?> fetchpriority="high">
            <span class="hero-seals__div" aria-hidden="true"></span>
            <img src="assets/img/legal/kemenag-ri.png?v=2" alt="Kementerian Agama Republik Indonesia" <?= img_dims('legal/kemenag-ri.png', $imgManifest) ?> fetchpriority="high">
            <span class="hero-seals__div" aria-hidden="true"></span>
            <img class="hero-seals__sisko" src="assets/img/legal/siskopatuh.png?v=2" alt="SISKOPATUH Kementerian Agama RI" <?= img_dims('legal/siskopatuh.png', $imgManifest) ?> fetchpriority="high">
          </div>
          <p class="hero__origin">Yayasan Cordova bersama PT. Adam Indonesia Bahagia</p>
          <h1 id="hero-heading" class="hero__title">
            <span class="hero__title-line">KHIDMAH &bull; AMANAH &bull; BARAKAH</span>
            <span class="hero__plaque">Jembatan Menuju Baitullah</span>
          </h1>
          <p class="hero__subtitle">
            Berangkat dari dedikasi di dunia pendidikan, Cordova Group bersama PT. Adam Indonesia Bahagia (berpengalaman sejak 2016 dengan izin resmi PPIU dan PIHK) mendampingi perjalanan Umroh dan Haji Anda secara tenang, nyaman, dan penuh kekeluargaan.
          </p>
          <div class="hero__cta-row">
            <a class="btn btn-primary" href="#program">Lihat Pricelist Umroh 2027</a>
          </div>
        </div>
      </section>

      <!-- Clean Executive Package Summary Bar (No Confusing Filter Dropdowns) -->
      <div class="container hero-dock">
        <div class="hero-summary-bar" aria-label="Ringkasan paket utama Umroh Akhir Tahun 2027 Cordova Group">
          <div class="hero-summary-item">
            <span class="hero-summary-item__icon"><?= svg_icon('kaaba') ?></span>
            <div>
              <span class="hero-summary-item__label">Program Resmi Cordova Group</span>
              <strong class="hero-summary-item__val">Umroh Akhir Tahun 2027 · 9 Hari ALL IN</strong>
            </div>
          </div>
          <div class="hero-summary-item">
            <span class="hero-summary-item__icon"><?= svg_icon('calendar') ?></span>
            <div>
              <span class="hero-summary-item__label">Jadwal &amp; Rute Ibadah</span>
              <strong class="hero-summary-item__val">Nov - Des 2027 · Makkah 4H, Madinah 3H</strong>
            </div>
          </div>
          <div class="hero-summary-item hero-summary-item--price">
            <span class="hero-summary-item__icon"><?= svg_icon('award') ?></span>
            <div>
              <span class="hero-summary-item__label">Biaya Paket ALL IN</span>
              <strong class="hero-summary-item__val">Start From Rp 29,9 Juta</strong>
            </div>
          </div>
          <a class="btn btn-primary hero-summary-cta" href="#program">Lihat Pricelist</a>
        </div>
      </div>

      <!-- Partner Airlines Logo Strip directly below Booking Dock -->
      <section class="container airline-strip" aria-labelledby="maskapai-heading">
        <div class="airline-strip__head">
          <div>
            <h2 id="maskapai-heading" class="airline-strip__title">Pilihan Maskapai Resmi Cordova Group 2027</h2>
            <p class="airline-strip__sub">4 maskapai internasional &amp; nasional terbaik yang digunakan pada paket Umroh Akhir Tahun 2027 (9 Hari ALL IN)</p>
          </div>
          <span class="airline-strip__hint">
            <?= svg_icon('plane') ?>
            <span>Klik maskapai untuk pilih preferensi di pricelist</span>
          </span>
        </div>

        <div class="airline-grid airline-grid--four" role="group" aria-label="Pilih preferensi maskapai penerbangan Cordova Group">
          <?php foreach ($airlines as $al): ?>
            <button
              type="button"
              class="airline-card"
              data-airline-card="<?= h($al['filter']) ?>"
              aria-pressed="false"
              aria-label="Pilih preferensi maskapai <?= h($al['name']) ?> pada paket Cordova Group 2027"
            >
              <span class="airline-card__logo-box airline-card__logo-box--<?= h($al['shape']) ?>">
                <img
                  src="assets/img/<?= h($al['logo']) ?>"
                  alt="Logo resmi <?= h($al['name']) ?>"
                  <?= img_dims($al['logo'], $imgManifest) ?>
                  loading="lazy"
                >
              </span>
              <span class="airline-card__name"><?= h($al['name']) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </section>
    </div>

    <!-- 2. About Section (Silky Ivory Cream + Double-Offset Tilted Portrait) -->
    <section class="section surface-ivory" id="tentang" aria-labelledby="tentang-heading">
      <div class="container about-grid">
        <div class="about-visual reveal">
          <div class="about-visual__backplate-2" aria-hidden="true"></div>
          <div class="about-visual__backplate" aria-hidden="true"></div>
          <div class="about-visual__frame">
            <img
              src="assets/img/hero/about-kaabah.webp"
              alt="Jamaah Umroh Cordova Group usai melaksanakan Umroh Pertama di depan Ka'bah pada malam hari"
              <?= img_dims('hero/about-kaabah.webp', $imgManifest) ?>
              loading="lazy"
            >
          </div>
          <div class="cred-float cred-float--top">
            <span class="cred-float__icon"><?= svg_icon('badge-verified') ?></span>
            <div>
              <span class="cred-float__label">Izin Resmi PPIU</span>
              <span class="cred-float__value"><?= h($site['ppiu']) ?></span>
            </div>
          </div>
          <div class="cred-float cred-float--bottom">
            <span class="cred-float__icon"><?= svg_icon('badge-verified') ?></span>
            <div>
              <span class="cred-float__label">Izin Resmi PIHK</span>
              <span class="cred-float__value"><?= h($site['pihk']) ?></span>
            </div>
          </div>
        </div>

        <div class="about-copy reveal" data-delay="1">
          <h2 id="tentang-heading" class="section-title">
            Dari Dedikasi Pendidikan Menuju Khidmat Baitullah
          </h2>

          <blockquote class="about-lead-quote">
            "Assalamu'alaikum Warahmatullahi Wabarakatuh, berangkat dari dedikasi di dunia pendidikan, pada tahun 2026 ini Yayasan Cordova memulai perjalanan perdananya untuk memperluas khidmat dengan melayani dan menjembatani para Tamu Allah menuju Tanah Suci melalui bimbingan yang amanah serta sepenuh hati."
            <cite>Yayasan Cordova, Cordova Group</cite>
          </blockquote>

          <div class="cordova-values" aria-label="Nilai utama Cordova Group: Khidmah, Amanah, dan Barakah">
            <div class="cordova-value-card">
              <span class="cordova-value-card__num" aria-hidden="true">01</span>
              <strong class="cordova-value-card__title">Khidmah</strong>
              <p class="cordova-value-card__desc">Melayani jamaah dengan sepenuh hati.</p>
            </div>
            <div class="cordova-value-card">
              <span class="cordova-value-card__num" aria-hidden="true">02</span>
              <strong class="cordova-value-card__title">Amanah</strong>
              <p class="cordova-value-card__desc">Menjaga kepercayaan dan tanggung jawab.</p>
            </div>
            <div class="cordova-value-card">
              <span class="cordova-value-card__num" aria-hidden="true">03</span>
              <strong class="cordova-value-card__title">Barakah</strong>
              <p class="cordova-value-card__desc">Menghadirkan keberkahan dalam setiap perjalanan.</p>
            </div>
          </div>

          <ul class="check-list">
            <li>
              <span class="check-list__icon"><?= svg_icon('check') ?></span>
              <span><strong>Berakar dari lembaga pendidikan:</strong> Membawa nilai amanah, ketertiban, dan kehangatan kekeluargaan yang dibangun oleh Yayasan Cordova dan Cordova Islamic School Indonesia.</span>
            </li>
            <li>
              <span class="check-list__icon"><?= svg_icon('check') ?></span>
              <span><strong>Payung legalitas dan pengalaman lapangan:</strong> Bekerja sama erat dengan PT. Adam Indonesia Bahagia yang memberangkatkan jamaah sejak 2016 (berdiri administratif 2023) dengan izin PPIU dan PIHK resmi.</span>
            </li>
            <li>
              <span class="check-list__icon"><?= svg_icon('check') ?></span>
              <span><strong>Prinsip muamalah yang bersih:</strong> Berpegang teguh pada nilai <em><?= h($site['principles']) ?></em> serta moto <em>"<?= h($site['motto_adam']) ?>"</em>.</span>
            </li>
            <li>
              <span class="check-list__icon"><?= svg_icon('check') ?></span>
              <span><strong>Pendampingan penuh sejak tanah air:</strong> Pengurusan dokumen, manasik, muthowif, tim handling di Jeddah, hingga tim dokumenter khusus sepanjang perjalanan.</span>
            </li>
          </ul>

          <div class="partner-strip">
            <img class="partner-strip__logo" src="assets/img/brand/cordova-logo.png?v=2" alt="Logo resmi Cordova Group" <?= img_dims('brand/cordova-logo.png', $imgManifest) ?> loading="lazy">
            <img class="partner-strip__logo" src="assets/img/brand/adam-logo.png" alt="Logo resmi PT. Adam Indonesia Bahagia" <?= img_dims('brand/adam-logo.png', $imgManifest) ?> loading="lazy">
            <div class="partner-strip__info">
              <strong>Sinergi Cordova Group &amp; PT. Adam Indonesia Bahagia</strong>
              <?= h($adamProfile['vision']) ?>
            </div>
          </div>

          <div class="about-actions">
            <a class="btn btn-kaaba" href="#kontak">Lihat Alamat Dua Kantor</a>
            <a class="btn btn-ghost-dark" href="#program">Lihat Pricelist Cordova 2027</a>
          </div>
        </div>
      </div>

      <!-- Official Partner Dossier synced directly from Presentasi adam.pptx -->
      <div class="container adam-dossier reveal">
        <div class="adam-dossier__head">
          <div class="adam-dossier__brand">
            <img src="assets/img/brand/adam-logo.png" alt="Logo PT. Adam Indonesia Bahagia" <?= img_dims('brand/adam-logo.png', $imgManifest) ?> loading="lazy">
            <div>
              <span class="adam-dossier__kicker">Profil Mitra Penyelenggara Resmi (PPIU &amp; PIHK)</span>
              <h3 class="adam-dossier__title">PT. Adam Indonesia Bahagia</h3>
              <p class="adam-dossier__motto"><?= h($site['principles']) ?> · "<?= h($site['motto_adam']) ?>"</p>
            </div>
          </div>

          <div class="adam-tabs" role="tablist" aria-label="Rincian profil PT. Adam Indonesia Bahagia">
            <button type="button" class="adam-tab" id="adam-tab-profil" role="tab" aria-selected="true" aria-controls="adam-panel-profil">
              <?= svg_icon('compass') ?>
              <span>Visi, Misi &amp; Sejarah</span>
            </button>
            <button type="button" class="adam-tab" id="adam-tab-sambutan" role="tab" aria-selected="false" aria-controls="adam-panel-sambutan">
              <?= svg_icon('award') ?>
              <span>Sambutan Direktur</span>
            </button>
            <button type="button" class="adam-tab" id="adam-tab-struktur" role="tab" aria-selected="false" aria-controls="adam-panel-struktur">
              <?= svg_icon('users') ?>
              <span>Struktur Perusahaan</span>
            </button>
          </div>
        </div>

        <div id="adam-panel-profil" class="adam-panel" role="tabpanel" aria-labelledby="adam-tab-profil">
          <div class="adam-panel__grid">
            <div class="adam-vm">
              <div class="adam-vm__block">
                <span class="adam-vm__label">Visi Perusahaan</span>
                <p class="adam-vm__vision">"<?= h($adamProfile['vision']) ?>"</p>
              </div>
              <div class="adam-vm__block">
                <span class="adam-vm__label">Misi Perusahaan</span>
                <ul class="adam-vm__list">
                  <?php foreach ($adamProfile['missions'] as $m): ?>
                    <li><?= svg_icon('check') ?><span><?= h($m) ?></span></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div class="adam-vm__block">
                <span class="adam-vm__label">Sejarah Singkat &amp; Lingkup Layanan</span>
                <?php foreach ($adamProfile['history'] as $hp): ?>
                  <p class="adam-vm__text"><?= h($hp) ?></p>
                <?php endforeach; ?>
              </div>
              <div class="adam-facts">
                <div class="adam-fact">
                  <span>Izin Resmi PPIU</span>
                  <strong><?= h($site['ppiu']) ?></strong>
                </div>
                <div class="adam-fact">
                  <span>Izin Resmi PIHK</span>
                  <strong><?= h($site['pihk']) ?></strong>
                </div>
                <div class="adam-fact">
                  <span>Pengalaman Lapangan</span>
                  <strong>Sejak 2016 (Resmi 2023)</strong>
                </div>
                <div class="adam-fact">
                  <span>Kantor Pusat</span>
                  <strong>Kepanjen, Malang</strong>
                </div>
              </div>
            </div>

            <div class="adam-archives">
              <span class="adam-vm__label">Arsip Keberangkatan PT. Adam Indonesia Bahagia</span>
              <div class="adam-archives__grid">
                <?php foreach ($adamProfile['archives'] as $arc): ?>
                  <figure class="adam-archive-card">
                    <img
                      src="assets/img/<?= h($arc['image']) ?>"
                      alt="<?= h($arc['caption']) ?>"
                      <?= img_dims($arc['image'], $imgManifest) ?>
                      loading="lazy"
                    >
                    <figcaption>
                      <strong><?= h($arc['label']) ?></strong>
                      <span><?= h($arc['caption']) ?></span>
                    </figcaption>
                  </figure>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div id="adam-panel-sambutan" class="adam-panel" role="tabpanel" aria-labelledby="adam-tab-sambutan" hidden>
          <div class="adam-greeting">
            <p class="adam-greeting__salam"><?= h($adamProfile['greeting']['opening']) ?></p>
            <blockquote class="adam-greeting__body"><?= h($adamProfile['greeting']['body']) ?></blockquote>
            <p class="adam-greeting__salam"><?= h($adamProfile['greeting']['closing']) ?></p>
            <div class="adam-greeting__sign">
              <strong><?= h($adamProfile['greeting']['author']) ?></strong>
              <span><?= h($adamProfile['greeting']['role']) ?> · "<?= h($site['motto_adam_alt']) ?>"</span>
            </div>
          </div>
        </div>

        <div id="adam-panel-struktur" class="adam-panel" role="tabpanel" aria-labelledby="adam-tab-struktur" hidden>
          <div class="adam-org-grid">
            <?php foreach ($adamProfile['organization'] as $oIdx => $org): ?>
              <div class="adam-org-card">
                <span class="adam-org-card__num" aria-hidden="true">0<?= $oIdx + 1 ?></span>
                <div>
                  <span class="adam-org-card__role"><?= h($org['role']) ?></span>
                  <strong class="adam-org-card__name"><?= h($org['name']) ?></strong>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <p class="adam-org-note">
            Kantor Pusat: <?= h($site['office_adam']['address']) ?> · Didukung kantor perwakilan di Cepu (Blora), Pasuruan, dan Jember.
          </p>
        </div>
      </div>
    </section>

    <!-- 3. Services Section (Asymmetric Editorial: 1 Flagship Panel + 2 Flat Hairline Rows) -->
    <section class="section surface-white" id="layanan" aria-labelledby="layanan-heading">
      <div class="container">
        <div class="section-header-split">
          <div>
            <h2 id="layanan-heading" class="section-title">Layanan Perjalanan Cordova Group</h2>
            <p class="section-lead">
              Setiap program disusun agar jamaah berfokus pada kekhusyukan ibadah sementara urusan akomodasi, dokumen, dan ziarah tertangani secara tertib.
            </p>
          </div>
          <a class="btn btn-kaaba btn-sm" href="#program">Lihat Pricelist 2027</a>
        </div>

        <div class="services-editorial">
          <?php $flagshipSvc = $services[0]; ?>
          <article class="service-card service-card--featured reveal">
            <div class="service-card__top">
              <span class="service-card__icon service-card__icon--layered"><?= layered_icon($flagshipSvc['layered_icon']) ?></span>
              <div class="service-card__head-right">
                <span class="service-card__num" aria-hidden="true">01</span>
                <span class="service-card__tag"><?= h($flagshipSvc['tag']) ?></span>
              </div>
            </div>
            <h3 class="service-card__title"><?= h($flagshipSvc['title']) ?></h3>
            <p class="service-card__desc"><?= h($flagshipSvc['description']) ?></p>
            <div class="service-card__meta">
              <?php foreach ($flagshipSvc['meta'] as $m): ?>
                <span><?= h($m) ?></span>
              <?php endforeach; ?>
            </div>
            <a class="btn btn-primary btn-sm service-card__cta" href="<?= h($flagshipSvc['cta_href']) ?>">
              <?= h($flagshipSvc['cta_label']) ?>
            </a>
          </article>

          <div class="services-stack">
            <?php foreach (array_slice($services, 1) as $idxOffset => $svc): $num = $idxOffset + 2; ?>
              <article class="service-row reveal" data-delay="<?= $idxOffset + 1 ?>">
                <div class="service-row__head">
                  <span class="service-row__num" aria-hidden="true">0<?= $num ?></span>
                  <span class="service-row__tag"><?= h($svc['tag']) ?></span>
                </div>
                <h3 class="service-row__title"><?= h($svc['title']) ?></h3>
                <p class="service-row__desc"><?= h($svc['description']) ?></p>
                <div class="service-row__foot">
                  <div class="service-row__meta">
                    <?php foreach ($svc['meta'] as $m): ?>
                      <span><?= h($m) ?></span>
                    <?php endforeach; ?>
                  </div>
                  <a class="service-row__link" href="<?= h($svc['cta_href']) ?>">
                    <?= h($svc['cta_label']) ?> &rarr;
                  </a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. Warm Sand Editorial Credential Band -->
    <section class="credential-band" aria-labelledby="rekam-jejak-heading">
      <div class="container credential-band__inner">
        <div class="reveal">
          <h2 id="rekam-jejak-heading" class="section-title">
            Rekam Jejak &amp; Legalitas <span class="tone-gold">Terverifikasi</span>
          </h2>
          <p class="section-lead">
            Dioperasikan bersama PT. Adam Indonesia Bahagia dengan izin resmi pemerintah serta jaringan kantor aktif di Tangerang, Malang, Cepu, Pasuruan, dan Jember.
          </p>
        </div>

        <div class="credential-band__cards">
          <?php foreach ($credentials as $cIdx => $cred): ?>
            <article class="cred-tile reveal" data-delay="<?= $cIdx ?>">
              <span class="cred-tile__icon cred-tile__icon--layered"><?= layered_icon($cred['layered_icon']) ?></span>
              <div class="cred-tile__val"><?= h($cred['value']) ?></div>
              <h3 class="cred-tile__label"><?= h($cred['label']) ?></h3>
              <p class="cred-tile__detail"><?= h($cred['detail']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 4b. Verified Legalitas & Regulatory Emblem Ribbon (Crisp White Band) -->
    <div class="legal-ribbon surface-white" aria-label="Legalitas resmi dan lembaga penyelenggara">
      <div class="container legal-ribbon__inner">
        <div class="legal-ribbon__label">
          <strong>Terdaftar &amp; Diawasi Resmi</strong>
          <span>Legalitas pemerintah dan entitas penyelenggara aktif</span>
        </div>
        <div class="legal-ribbon__grid">
          <?php foreach ($legalEndorsements as $item): ?>
            <div class="legal-badge">
              <span class="legal-badge__mark">
                <?php if ($item['type'] === 'image'): ?>
                  <img
                    src="assets/img/<?= h($item['logo']) ?>?v=2"
                    alt="Logo <?= h($item['title']) ?>"
                    <?= img_dims($item['logo'], $imgManifest) ?>
                    loading="lazy"
                  >
                <?php else: ?>
                  <span class="legal-badge__seal"><?= svg_icon($item['icon']) ?></span>
                <?php endif; ?>
              </span>
              <span class="legal-badge__text">
                <strong><?= h($item['title']) ?></strong>
                <span><?= h($item['sub']) ?></span>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- 5. Official Cordova Group 2027 Pricelist Showcase (100% Focused on Cordova Group) -->
    <section class="section surface-ivory" id="program" aria-labelledby="program-heading">
      <div class="container">
        <div class="section-header-center">
          <h2 id="program-heading" class="section-title">
            Pricelist Resmi <span class="tone-warm">Cordova Group 2027</span>
          </h2>
          <p class="section-lead">
            Paket unggulan <strong>Umroh Akhir Tahun 2027 (9 Hari ALL IN)</strong> persembahan Cordova Group bersama mitra penyelenggara berizin resmi PT. Adam Indonesia Bahagia, lengkap dengan akomodasi dekat Masjidil Haram dan Masjid Nabawi serta bonus eksklusif Jeddah.
          </p>
        </div>

        <article class="pricelist-showcase reveal">
          <!-- Left: Official Updated Brochure Poster & PDF Access -->
          <div class="pricelist-visual">
            <button
              type="button"
              class="pricelist-brochure-btn"
              data-open-program="<?= h($cordovaPricelist['id']) ?>"
              aria-label="Perbesar brosur resmi Umroh Akhir Tahun 2027 Cordova Group"
            >
              <img
                src="assets/img/<?= h($cordovaPricelist['brochure']) ?>?v=<?= h($cordovaPricelist['brochure_ver']) ?>"
                alt="Brosur resmi Umroh Akhir Tahun 2027 Cordova Group Start From Rp 29,9 Juta"
                width="<?= (int) $cordovaPricelist['brochure_w'] ?>"
                height="<?= (int) $cordovaPricelist['brochure_h'] ?>"
                loading="lazy"
              >
              <span class="pricelist-brochure-zoom">
                <?= svg_icon('zoom') ?>
                <span>Perbesar</span>
              </span>
            </button>

            <div class="pricelist-visual__actions">
              <button
                type="button"
                class="btn btn-kaaba btn-sm"
                data-open-program="<?= h($cordovaPricelist['id']) ?>"
              >
                <?= svg_icon('zoom') ?>
                <span>Rincian &amp; Syarat</span>
              </button>
              <a
                class="btn btn-ghost-dark btn-sm"
                href="<?= h($cordovaPricelist['pdf_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
              >
                <?= svg_icon('award') ?>
                <span>Buka PDF Resmi 2027</span>
              </a>
            </div>
          </div>

          <!-- Right: Structured Cordova Group 2027 Pricing & Facilities Dossier -->
          <div class="pricelist-dossier">
            <div class="pricelist-price-band">
              <div class="pricelist-price-band__copy">
                <span class="pricelist-price-band__kicker">November - Desember 2027 · <?= h($site['tagline']) ?></span>
                <h3 class="pricelist-price-band__title"><?= h($cordovaPricelist['title']) ?></h3>
                <div class="pricelist-price-band__pills">
                  <span><?= svg_icon('calendar') ?> <?= h($cordovaPricelist['duration']) ?></span>
                  <span><?= svg_icon('kaaba') ?> <?= h($cordovaPricelist['route']) ?></span>
                </div>
              </div>
              <div class="pricelist-price-badge">
                <span class="pricelist-price-badge__label"><?= h($cordovaPricelist['price_prefix']) ?></span>
                <strong class="pricelist-price-badge__val"><?= h($cordovaPricelist['price_amount']) ?></strong>
                <span class="pricelist-price-badge__note">Include ALL IN · 9 Hari</span>
              </div>
            </div>

            <!-- Hotels -->
            <div class="pricelist-hotels">
              <div class="pricelist-hotel-card">
                <span class="pricelist-hotel-card__icon"><?= svg_icon('building-office') ?></span>
                <div>
                  <span class="pricelist-hotel-card__city">Hotel Madinah</span>
                  <strong class="pricelist-hotel-card__name"><?= h($cordovaPricelist['hotel_madinah_name']) ?></strong>
                  <span class="pricelist-hotel-card__meta"><?= h($cordovaPricelist['hotel_madinah_meta']) ?></span>
                </div>
              </div>
              <div class="pricelist-hotel-card">
                <span class="pricelist-hotel-card__icon"><?= svg_icon('kaaba') ?></span>
                <div>
                  <span class="pricelist-hotel-card__city">Hotel Makkah</span>
                  <strong class="pricelist-hotel-card__name"><?= h($cordovaPricelist['hotel_makkah_name']) ?></strong>
                  <span class="pricelist-hotel-card__meta"><?= h($cordovaPricelist['hotel_makkah_meta']) ?></span>
                </div>
              </div>
            </div>

            <!-- 12 Include Facilities -->
            <div class="pricelist-block">
              <div class="pricelist-block__head">
                <h4>12 Fasilitas Termasuk (Include)</h4>
                <span class="pricelist-block__tag">Lengkap Tanpa Biaya Tersembunyi</span>
              </div>
              <ul class="pricelist-include-grid">
                <?php
                  $fasilitasDims = [
                    [390, 320], [238, 390], [326, 382], [362, 356],
                    [282, 390], [306, 362], [464, 274], [394, 302],
                    [224, 388], [304, 388], [392, 388], [362, 388],
                  ];
                ?>
                <?php foreach ($cordovaPricelist['include'] as $iIdx => $inc):
                  $iconNum = sprintf('%02d', $iIdx + 1);
                  $dims = $fasilitasDims[$iIdx] ?? [360, 360];
                ?>
                  <li>
                    <span class="pricelist-include-icon" aria-hidden="true">
                      <img
                        src="assets/img/ebook/fasilitas12/icon-<?= $iconNum ?>.png"
                        alt=""
                        width="<?= $dims[0] ?>"
                        height="<?= $dims[1] ?>"
                        loading="lazy"
                      >
                    </span>
                    <span><?= h($inc) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>

            <!-- 4 Official Airlines Interactive Selector -->
            <div class="pricelist-block">
              <div class="pricelist-block__head">
                <h4>Pilihan Maskapai Resmi</h4>
                <span class="pricelist-block__tag" id="selected-airline-note">Semua 4 maskapai tersedia</span>
              </div>
              <div class="pricelist-airline-row" role="group" aria-label="Pilih preferensi maskapai untuk konsultasi">
                <?php foreach ($airlines as $al): ?>
                  <button
                    type="button"
                    class="pricelist-airline-pill"
                    data-pricelist-airline="<?= h($al['filter']) ?>"
                    aria-pressed="false"
                  >
                    <img
                      src="assets/img/<?= h($al['logo']) ?>"
                      alt="<?= h($al['name']) ?>"
                      <?= img_dims($al['logo'], $imgManifest) ?>
                      loading="lazy"
                    >
                    <span><?= h($al['name']) ?></span>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Exclusive Bonus Strip (from PDF + Brochure) -->
            <div class="pricelist-bonuses">
              <span class="pricelist-bonuses__title">Bonus &amp; Pengalaman Eksklusif Cordova Group:</span>
              <div class="pricelist-bonuses__grid">
                <?php foreach ($cordovaPricelist['bonuses'] as $bonus): ?>
                  <div class="pricelist-bonus-item">
                    <span class="pricelist-bonus-item__icon" aria-hidden="true">
                      <img src="<?= h($bonus['icon_img']) ?>" alt="" width="256" height="256" loading="lazy">
                    </span>
                    <div>
                      <strong><?= h($bonus['title']) ?></strong>
                      <span><?= h($bonus['desc']) ?></span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Action Row -->
            <div class="pricelist-actions">
              <a
                class="btn btn-primary"
                id="pricelist-wa-cta"
                href="<?= h($waCordovaHref) ?>"
                target="_blank"
                rel="noopener noreferrer"
              >
                <?= svg_icon('phone') ?>
                <span>Daftar &amp; Konsultasi via WhatsApp</span>
              </a>
              <a class="btn btn-forest" href="#kontak" data-prefill-program="Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Jt)">
                Isi Formulir Pendaftaran
              </a>
            </div>
          </div>
        </article>

        <!-- Companion Cordova Group Services (Flat Editorial Rows) -->
        <div class="pricelist-companion">
          <?php foreach ($cordovaCompanionPrograms as $cIdx => $comp): ?>
            <article class="companion-card reveal" data-delay="<?= $cIdx ?>">
              <span class="companion-card__badge"><?= h($comp['badge']) ?></span>
              <h3 class="companion-card__title"><?= h($comp['title']) ?></h3>
              <p class="companion-card__desc"><?= h($comp['desc']) ?></p>
              <a
                class="service-row__link"
                href="#kontak"
                data-prefill-program="<?= h($comp['select_value']) ?>"
              >
                <?= h($comp['cta_label']) ?> &rarr;
              </a>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 6. Chronological 9-Day Itinerary & Full 124-Photo Narrative Gallery (White Surface) -->
    <section class="section surface-white" id="perjalanan" aria-labelledby="perjalanan-heading">
      <div class="container">
        <div class="section-header-center">
          <h2 id="perjalanan-heading" class="section-title">
            Jejak Momen <span class="tone-warm">Perjalanan 9 Hari</span>
          </h2>
          <p class="section-lead">
            Seluruh <?= $totalGalleryPhotos ?> foto dokumentasi asli perjalanan jamaah Cordova Group disusun berurutan mengikuti itinerary resmi dari Bandara Soekarno-Hatta hingga Madinah, Makkah, Kapal Pesiar Jeddah, dan Sarmad Restaurant.
          </p>
          <span class="gallery-count-pill">
            <?= svg_icon('camera-retro') ?>
            <span><?= $totalGalleryPhotos ?> Dokumentasi Asli · 8 Hari · 23 Momen</span>
          </span>
        </div>

        <div class="day-stepper" role="tablist" aria-label="Pilih hari perjalanan sesuai itinerary">
          <?php foreach ($journeyDays as $dIdx => $day): ?>
            <button
              type="button"
              class="day-tab"
              role="tab"
              aria-selected="<?= $dIdx === 0 ? 'true' : 'false' ?>"
              data-day-idx="<?= $dIdx ?>"
            >
              <span class="day-tab__num"><?= h($day['day']) ?></span>
              <span class="day-tab__date"><?= h($day['date_ref']) ?> (<?= (int) $day['photo_count'] ?>)</span>
            </button>
          <?php endforeach; ?>
        </div>

        <?php if ($firstDay && $firstPhoto): ?>
        <div class="journey-stage">
          <div class="journey-viewer">
            <div class="journey-featured-wrap">
              <button type="button" class="circle-btn journey-arrow journey-arrow--prev" id="journey-prev-photo" aria-label="Foto sebelumnya">
                <?= svg_icon('chev-left') ?>
              </button>

              <button type="button" class="journey-featured-btn" id="journey-featured-btn" aria-label="Perbesar foto momen perjalanan">
                <span class="journey-ambient-bg" id="journey-ambient-bg" style="background-image:url('<?= h($firstPhoto['thumb']) ?>');" aria-hidden="true"></span>
                <img
                  id="journey-featured-img"
                  class="<?= $firstIsPortrait ? 'is-portrait' : '' ?>"
                  src="<?= h($firstPhoto['full']) ?>"
                  alt="<?= h($firstPhoto['title']) ?>"
                  width="<?= (int) $firstPhoto['w'] ?>"
                  height="<?= (int) $firstPhoto['h'] ?>"
                  loading="lazy"
                >
                <span class="journey-photo-badge" id="journey-photo-badge">
                  <?= h($firstPhoto['moment_label']) ?> · Foto 1/<?= (int) $firstPhoto['total_in_moment'] ?>
                </span>
                <span class="journey-zoom-hint">
                  <?= svg_icon('zoom') ?>
                  <span>Perbesar</span>
                </span>
              </button>

              <button type="button" class="circle-btn journey-arrow journey-arrow--next" id="journey-next-photo" aria-label="Foto berikutnya">
                <?= svg_icon('chev-right') ?>
              </button>
            </div>

            <div class="journey-slide-bar">
              <div class="journey-slide-info">
                <span class="journey-photo-meta" id="journey-photo-meta">Foto 1 dari <?= (int) $firstDay['photo_count'] ?> pada pilihan ini</span>
                <div class="journey-progress" aria-hidden="true">
                  <span class="journey-progress__fill" id="journey-progress-fill" style="width: 10%;"></span>
                </div>
              </div>
              <a class="btn btn-kaaba btn-sm journey-docs-cta" href="dokumentasi.php">
                <?= svg_icon('camera-retro') ?>
                <span>Lihat Semua Dokumentasi (<?= $totalGalleryPhotos ?> Foto)</span>
              </a>
            </div>
          </div>

          <article class="journey-story" aria-live="polite">
            <div class="journey-story__loc">
              <?= svg_icon('pin') ?>
              <span id="journey-story-loc"><?= h($firstDay['day']) ?> · <?= h($firstPhoto['location']) ?></span>
            </div>
            <h3 class="journey-story__title" id="journey-story-title"><?= h($firstPhoto['title']) ?></h3>
            <p class="journey-story__caption" id="journey-story-caption"><?= h($firstPhoto['caption']) ?></p>

            <div class="journey-schedule">
              <div class="journey-schedule__head">
                <h4 id="journey-sched-heading">Rencana <?= h($firstDay['day']) ?>: <?= h($firstDay['title']) ?></h4>
                <span class="journey-schedule__date" id="journey-sched-date"><?= h($firstDay['date_ref']) ?></span>
              </div>
              <ul id="journey-sched-list">
                <?php foreach ($firstDay['schedule'] as $sch): ?>
                  <li><?= h($sch) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div class="journey-nav-row">
              <button type="button" class="btn btn-ghost-dark btn-sm" id="journey-prev-day" disabled>Hari Sebelumnya</button>
              <button type="button" class="btn btn-forest btn-sm" id="journey-next-day">Hari Berikutnya</button>
            </div>
          </article>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- 7. Team & Field Operations (Silky Ivory Cream, Real Personnel Only) -->
    <section class="section surface-ivory" id="tim" aria-labelledby="tim-heading">
      <div class="container">
        <div class="section-header-center">
          <h2 id="tim-heading" class="section-title">
            Tim Penyelenggara &amp; <span class="tone-green">Pendamping Lapangan</span>
          </h2>
          <p class="section-lead">
            Rombongan didampingi langsung oleh Owner Cordova Group, mitra resmi PT. Adam Indonesia Bahagia, Tour Leader &amp; Dokumenter, Muthowif, Tim Based on Saudi, serta Tim Handling.
          </p>
        </div>

        <div class="team-grid">
          <?php foreach ($teamMembers as $tIdx => $member): ?>
            <article class="team-card reveal" data-delay="<?= $tIdx ?>">
              <div class="team-card__photo">
                <img
                  src="assets/img/<?= h($member['image']) ?>"
                  alt="Foto <?= h($member['name']) ?> - <?= h($member['role']) ?>"
                  <?= img_dims($member['image'], $imgManifest) ?>
                  loading="lazy"
                >
              </div>
              <div class="team-card__body">
                <span class="team-card__org"><?= h($member['role']) ?></span>
                <h3 class="team-card__name"><?= h($member['name']) ?></h3>
                <span class="team-card__subrole"><?= h($member['org']) ?></span>
                <p class="team-card__desc"><?= h($member['summary']) ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <article class="handling-banner reveal">
          <div class="handling-banner__media">
            <img
              src="assets/img/<?= h($handlingTeam['image']) ?>"
              alt="Foto bersama <?= h($handlingTeam['role']) ?> di Bandara Jeddah"
              <?= img_dims($handlingTeam['image'], $imgManifest) ?>
              loading="lazy"
            >
          </div>
          <div class="handling-banner__body">
            <span class="team-card__org"><?= h($handlingTeam['org']) ?></span>
            <h3 class="section-title" style="font-size:1.85rem; margin-bottom:10px;"><?= h($handlingTeam['role']) ?></h3>
            <p class="team-card__desc" style="font-size:0.95rem; margin-bottom:20px;"><?= h($handlingTeam['summary']) ?></p>
            <div>
              <a class="btn btn-kaaba btn-sm" href="#kontak">Hubungi Tim Kami</a>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- 8. Official Master E-Book Preview & PDF Download -->
    <?php if (!empty($masterEbook)):
      $ebookShortLabels = [
        '00' => 'Sampul',
        '02' => 'Profil',
        '05' => 'Legalitas',
        '08' => 'Pricelist',
        '10' => '12 Fasilitas',
        '14' => 'Alur 9 Hari',
      ];
    ?>
    <section class="ebook-band" id="ebook" aria-labelledby="ebook-heading">
      <div class="container ebook-band__inner">
        <div class="ebook-showcase reveal">
          <div class="ebook-stage-wrap">
            <?php if ($ebookSecond): ?>
              <img
                class="ebook-stage__back"
                src="<?= h($ebookSecond['thumb'] ?? $ebookSecond['image']) ?>"
                alt=""
                aria-hidden="true"
                width="<?= (int) $ebookSecond['w'] ?>"
                height="<?= (int) $ebookSecond['h'] ?>"
                loading="lazy"
              >
            <?php endif; ?>
            <button
              type="button"
              class="ebook-stage__btn"
              id="ebook-stage-open"
              data-open-ebook-page="0"
              aria-label="Buka preview penuh Master E-Book Cordova Group, saat ini menampilkan Cover Depan"
            >
              <?php if ($ebookCover): ?>
                <img
                  id="ebook-stage-img"
                  src="<?= h($ebookCover['image']) ?>"
                  alt="Cover depan Master E-Book Lengkap Cordova Group 45 halaman A4"
                  width="<?= (int) $ebookCover['w'] ?>"
                  height="<?= (int) $ebookCover['h'] ?>"
                  loading="lazy"
                >
              <?php endif; ?>
              <span class="ebook-stage__hint">
                <?= svg_icon('zoom') ?>
                <span>Buka Preview</span>
              </span>
            </button>
          </div>

          <div class="ebook-thumbs" role="group" aria-label="Pilih cuplikan halaman e-book">
            <?php foreach ($ebookQuickSlots as $slotPos => $slot):
              $sp = $ebookPages[$slot['idx']] ?? null;
              if (!$sp) continue;
            ?>
              <button
                type="button"
                class="ebook-thumb"
                data-ebook-peek="<?= (int) $slot['idx'] ?>"
                aria-pressed="<?= $slotPos === 0 ? 'true' : 'false' ?>"
                aria-label="Tampilkan cuplikan halaman <?= h($sp['number']) ?>: <?= h($slot['label']) ?>"
              >
                <span class="ebook-thumb__frame">
                  <img
                    src="<?= h($sp['thumb'] ?? $sp['image']) ?>"
                    alt="Cuplikan <?= h($sp['title']) ?>"
                    width="320"
                    height="453"
                    loading="lazy"
                  >
                </span>
                <span class="ebook-thumb__label"><?= h($slot['label']) ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="ebook-dossier reveal" data-delay="1">
          <p class="ebook-eyebrow">Publikasi Resmi · <?= h($masterEbook['edition']) ?></p>
          <h2 id="ebook-heading" class="section-title">
            Master E-Book <span class="tone-warm">Cordova Group</span>
          </h2>
          <p class="section-lead">
            Lihat <?= $ebookPreviewCount ?> halaman inti dari Master E-Book Cordova Group langsung di sini: sampul, profil, legalitas, pricelist 2027, 12 fasilitas ALL IN, dan alur perjalanan 9 hari. Unduh file PDF lengkap untuk membaca seluruh <?= $ebookTotalPages ?> halaman beserta dokumentasi 20 momen jamaah.
          </p>

          <div class="ebook-gold-rule" aria-hidden="true"></div>

          <dl class="ebook-facts">
            <div class="ebook-fact">
              <dt>Total Isi</dt>
              <dd><?= $ebookTotalPages ?> Halaman · <?= h($masterEbook['format']) ?></dd>
            </div>
            <div class="ebook-fact">
              <dt>Preview Online</dt>
              <dd><?= $ebookPreviewCount ?> Halaman Pilihan</dd>
            </div>
            <div class="ebook-fact">
              <dt>PDF Lengkap</dt>
              <dd><?= h($masterEbook['pdf_size_label']) ?> · Semua <?= $ebookTotalPages ?> Hal.</dd>
            </div>
          </dl>

          <div class="ebook-chapters">
            <h3 class="ebook-chapters__title">Susunan isi buku</h3>
            <ul class="ebook-chapters__list">
              <?php foreach ($ebookChapters as $ch):
                $isLocked = !empty($ch['locked']) || $ch['preview_index'] === null;
                $gateNote = 'Bagian ' . $ch['code'] . ' (' . $ch['title'] . ', ' . $ch['range'] . ') tersedia di PDF lengkap ' . $ebookTotalPages . ' halaman.';
              ?>
                <li>
                  <button
                    type="button"
                    class="ebook-chapter-btn<?= $isLocked ? ' ebook-chapter-btn--locked' : '' ?>"
                    <?php if ($isLocked): ?>
                      data-open-ebook-gate="<?= h($gateNote) ?>"
                    <?php else: ?>
                      data-open-ebook-page="<?= (int) $ch['preview_index'] ?>"
                    <?php endif; ?>
                  >
                    <span class="ebook-chapter-btn__num"><?= h($ch['code']) ?></span>
                    <span class="ebook-chapter-btn__name"><?= h($ch['title']) ?></span>
                    <span class="ebook-chapter-btn__range">
                      <?php if ($isLocked): ?>
                        <?= svg_icon('lock', 'ebook-lock-ico') ?>
                        <span>PDF · <?= h($ch['range']) ?></span>
                      <?php else: ?>
                        <span class="ebook-chapter-btn__tag">Preview</span>
                        <span><?= h($ch['range']) ?></span>
                      <?php endif; ?>
                    </span>
                  </button>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="ebook-actions">
            <button
              type="button"
              class="btn ebook-btn-forest"
              id="ebook-open-btn"
              data-open-ebook-page="0"
            >
              <?= svg_icon('book-open') ?>
              <span>Baca Preview (<?= $ebookPreviewCount ?> Halaman)</span>
            </button>
            <a
              class="btn ebook-btn-paper"
              href="<?= h($masterEbook['pdf_url']) ?>"
              download="<?= h($masterEbook['pdf_filename']) ?>"
            >
              <?= svg_icon('download') ?>
              <span>Unduh PDF Lengkap (<?= h($masterEbook['pdf_size_label']) ?>)</span>
            </a>
            <?php if (!empty($feedSlides)): ?>
            <a class="btn ebook-btn-paper" href="#feed-ig">
              <?= svg_icon('instagram') ?>
              <span>Preview Feed IG (<?= $feedTotal ?> Slide)</span>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- 8b. Instagram Feed 3x3 Continuation Preview -->
    <?php if (!empty($feedIg)): ?>
    <section class="section surface-dark feed-band" id="feed-ig" aria-labelledby="feed-ig-heading">
      <div class="container feed-band__inner">
        <div class="feed-dossier reveal">
          <p class="feed-eyebrow">Pratinjau Lanjutan · <?= h($feedIg['handle'] ?? $site['instagram_handle']) ?></p>
          <h2 id="feed-ig-heading" class="section-title">
            Seri Feed Instagram <span class="feed-title-accent">3x3 Bersambung</span>
          </h2>
          <p class="section-lead">
            Karena pratinjau e-book hanya menampilkan satu halaman per layar, sembilan slide rasio 4:5 (1080 x 1350 px) ini merangkum isi inti Master E-Book dalam grid terang-gelap dengan pita sutra emas bersambung.
          </p>

          <div class="feed-filters" role="group" aria-label="Saring topik slide Feed Instagram">
            <button type="button" class="feed-filter-btn" data-feed-filter="all" aria-pressed="true">Semua (<?= $feedTotal ?>)</button>
            <button type="button" class="feed-filter-btn" data-feed-filter="profil" aria-pressed="false">Profil &amp; Lokasi</button>
            <button type="button" class="feed-filter-btn" data-feed-filter="program" aria-pressed="false">Program &amp; Layanan</button>
            <button type="button" class="feed-filter-btn" data-feed-filter="spiritual" aria-pressed="false">Jeda Spiritual</button>
          </div>

          <ul class="feed-index" id="feed-index-list">
            <?php foreach ($feedSlides as $sl): ?>
              <li data-feed-group="<?= h($sl['group']) ?>">
                <button
                  type="button"
                  class="feed-index-btn"
                  data-open-feed-slide="<?= (int) $sl['index'] ?>"
                >
                  <span class="feed-index-btn__num"><?= h($sl['number']) ?></span>
                  <span class="feed-index-btn__title"><?= h($sl['title']) ?></span>
                  <span class="feed-index-btn__ref"><?= h($sl['ebook_ref']) ?></span>
                </button>
              </li>
            <?php endforeach; ?>
          </ul>

          <p class="feed-filter-empty" id="feed-filter-empty" hidden>
            Tidak ada slide pada kategori ini. Pilih tombol Semua untuk menampilkan kembali seluruh <?= $feedTotal ?> slide.
          </p>

          <div class="feed-actions">
            <?php if ($feedFirst): ?>
            <button type="button" class="btn btn-primary" data-open-feed-slide="0">
              <?= svg_icon('zoom') ?>
              <span>Buka Preview Slide</span>
            </button>
            <?php endif; ?>
            <?php if (!empty($feedIg['grid_image'])): ?>
            <a
              class="btn btn-ghost-light"
              href="<?= h($feedIg['grid_image']) ?>"
              download="<?= h($feedIg['grid_filename'] ?? 'Cordova-Group-Feed-IG-Grid-3x3.jpg') ?>"
            >
              <?= svg_icon('download') ?>
              <span>Unduh Grid 3x3</span>
            </a>
            <?php endif; ?>
            <a
              class="btn btn-ghost-light"
              href="<?= h($site['instagram_url']) ?>"
              target="_blank"
              rel="noopener noreferrer"
            >
              <?= svg_icon('instagram') ?>
              <span>Buka Instagram</span>
            </a>
          </div>
        </div>

        <div class="feed-stage reveal" data-delay="1">
          <div class="feed-frame">
            <div class="feed-frame__bar">
              <div class="feed-frame__profile">
                <img
                  src="assets/img/brand/cordova-emblem.png?v=2"
                  alt="Logo Cordova Group"
                  width="36"
                  height="36"
                  loading="lazy"
                >
                <div>
                  <strong><?= h(ltrim((string) ($feedIg['handle'] ?? $site['instagram_handle']), '@')) ?></strong>
                  <span><?= $feedTotal ?> Postingan · <?= h($feedIg['ratio'] ?? '4:5 Portrait') ?></span>
                </div>
              </div>
              <div class="feed-frame__mode" role="group" aria-label="Mode tampilan jarak grid">
                <button type="button" class="feed-mode-btn" id="feed-mode-seamless" aria-pressed="true">Sambung</button>
                <button type="button" class="feed-mode-btn" id="feed-mode-seam" aria-pressed="false">Celah IG</button>
              </div>
            </div>

            <?php if (!empty($feedSlides)): ?>
            <div class="feed-puzzle" id="feed-puzzle-grid">
              <?php foreach ($feedSlides as $sl): ?>
                <button
                  type="button"
                  class="feed-tile"
                  data-open-feed-slide="<?= (int) $sl['index'] ?>"
                  data-feed-group="<?= h($sl['group']) ?>"
                  aria-label="Buka preview Slide <?= h($sl['number']) ?>: <?= h($sl['title']) ?>"
                >
                  <img
                    src="<?= h($sl['thumb']) ?>"
                    alt="Slide <?= h($sl['number']) ?> Feed IG Cordova Group: <?= h($sl['title']) ?>"
                    width="540"
                    height="675"
                    loading="lazy"
                  >
                  <span class="feed-tile__badge" aria-hidden="true"><?= h($sl['number']) ?></span>
                </button>
              <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="feed-empty-card">
              <p>Pratinjau slide Feed Instagram belum tersedia saat ini. Kunjungi akun resmi kami untuk melihat unggahan terbaru.</p>
              <a class="btn btn-primary btn-sm" href="<?= h($site['instagram_url']) ?>" target="_blank" rel="noopener noreferrer">Kunjungi <?= h($site['instagram_handle']) ?></a>
            </div>
            <?php endif; ?>

            <p class="feed-frame__foot">
              Urutan unggah Instagram: mulai dari slide 09 menuju 01 agar pita emas tersusun rapi. Pilih slide mana pun untuk memperbesar dan menyalin caption.
            </p>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- 9. Offices & Consultation Form (White Canvas) -->
    <section class="section surface-white" id="kontak" aria-labelledby="kontak-heading">
      <div class="container">
        <div class="section-header-split">
          <div>
            <h2 id="kontak-heading" class="section-title">Kantor Resmi &amp; Konsultasi Jamaah</h2>
            <p class="section-lead">
              Kunjungi langsung Kantor Cordova Group di Kabupaten Tangerang, Kantor Pusat PT. Adam Indonesia Bahagia di Malang, atau hubungi kami lewat WhatsApp resmi.
            </p>
          </div>
        </div>

        <div class="contact-grid">
          <div class="office-stack">
            <article class="office-card reveal">
              <div class="office-card__head">
                <span class="office-card__icon office-card__icon--layered"><?= layered_icon('pin-green') ?></span>
                <div>
                  <span class="office-card__badge">Kantor Cordova Group</span>
                  <h3><?= h($site['office_cordova']['label']) ?></h3>
                </div>
              </div>
              <p><?= h($site['office_cordova']['address']) ?></p>
              <a class="office-card__link" href="<?= h($site['office_cordova']['maps_query']) ?>" target="_blank" rel="noopener noreferrer">
                <?= svg_icon('map') ?>
                <span>Buka Petunjuk Arah Google Maps</span>
              </a>
            </article>

            <article class="office-card reveal" data-delay="1">
              <div class="office-card__head">
                <span class="office-card__icon office-card__icon--layered"><?= layered_icon('pin-green') ?></span>
                <div>
                  <span class="office-card__badge">Kantor Pusat Mitra Penyelenggara</span>
                  <h3><?= h($site['office_adam']['label']) ?></h3>
                </div>
              </div>
              <p><?= h($site['office_adam']['address']) ?></p>
              <a class="office-card__link" href="<?= h($site['office_adam']['maps_query']) ?>" target="_blank" rel="noopener noreferrer">
                <?= svg_icon('map') ?>
                <span>Buka Lokasi Kantor Malang</span>
              </a>

              <div class="rep-list">
                <div class="rep-item"><strong>Jaringan Kantor Perwakilan PT. Adam Indonesia Bahagia:</strong></div>
                <?php foreach ($site['representatives'] as $rep): ?>
                  <div class="rep-item">
                    <strong><?= h($rep['city']) ?>:</strong> <?= h($rep['address']) ?> (<?= h($rep['pic']) ?>)
                  </div>
                <?php endforeach; ?>
              </div>
            </article>
          </div>

          <div class="consult-card reveal" data-delay="1">
            <h3>Formulir Konsultasi Program</h3>
            <p>Isi data singkat di bawah ini untuk langsung terhubung ke WhatsApp resmi Cordova Group (<?= h($site['whatsapp_display']) ?>) dengan rincian kebutuhan Anda.</p>

            <form id="main-consult-form" class="consult-form" novalidate>
              <div class="consult-row-2">
                <div class="field">
                  <label for="cf-nama">Nama Lengkap</label>
                  <input type="text" id="cf-nama" name="nama" placeholder="Nama calon jamaah / perwakilan" autocomplete="name" required>
                </div>
                <div class="field">
                  <label for="cf-wa">Nomor WhatsApp Aktif</label>
                  <input type="tel" id="cf-wa" name="wa" placeholder="Contoh: 0812-3456-7890" autocomplete="tel" required>
                </div>
              </div>

              <div class="field">
                <label for="cf-program">Program yang Ditanyakan</label>
                <select id="cf-program" name="program">
                  <option value="Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Jt)">Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Jt)</option>
                  <option value="Umroh Rombongan Sekolah / Yayasan / Instansi (Cordova Group)">Umroh Rombongan Sekolah / Yayasan / Instansi (Cordova Group)</option>
                  <option value="Konsultasi Program Khusus / Haji (Bersama Mitra Resmi PIHK)">Konsultasi Program Khusus / Haji (Bersama Mitra Resmi PIHK)</option>
                </select>
              </div>

              <div class="field">
                <label for="cf-kantor">Domisili / Kantor Terdekat</label>
                <select id="cf-kantor" name="kantor">
                  <option value="Tangerang / Jabodetabek (Cordova Group)">Tangerang / Jabodetabek (Cordova Group)</option>
                  <option value="Malang / Jawa Timur (PT. Adam Indonesia)">Malang / Jawa Timur (PT. Adam Indonesia)</option>
                  <option value="Cepu / Jawa Tengah">Cepu / Jawa Tengah</option>
                  <option value="Pasuruan / Jember">Pasuruan / Jember</option>
                  <option value="Luar Wilayah (Konsultasi Online)">Luar Wilayah (Konsultasi Online)</option>
                </select>
              </div>

              <div class="field">
                <label for="cf-catatan">Pertanyaan atau Rencana Jumlah Jamaah (Opsional)</label>
                <textarea id="cf-catatan" name="catatan" placeholder="Tuliskan perkiraan jumlah anggota keluarga, bulan keberangkatan, atau pertanyaan fasilitas..."></textarea>
              </div>

              <button type="submit" class="btn btn-primary">
                <?= svg_icon('phone') ?>
                <span>Kirim Permintaan Konsultasi via WhatsApp</span>
              </button>

              <div id="main-consult-status" class="form-status" role="status" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Grounded Corporate Footer (Charcoal Black + Gold Mustard Top Border) -->
  <footer class="site-footer surface-dark">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a class="brand-lockup" href="#beranda">
            <img class="brand-lockup__emblem" src="assets/img/brand/cordova-emblem.png" alt="Logo Cordova Group" <?= img_dims('brand/cordova-emblem.png', $imgManifest) ?> loading="lazy">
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
            <li><a href="#tentang">Tentang Yayasan &amp; Legalitas</a></li>
            <li><a href="#layanan">Layanan Perjalanan</a></li>
            <li><a href="#program">Pricelist Umroh 2027</a></li>
            <li><a href="#perjalanan">Perjalanan 9 Hari</a></li>
            <li><a href="dokumentasi.php">Dokumentasi (<?= $totalGalleryPhotos ?> Foto)</a></li>
            <li><a href="#ebook">Master E-Book (<?= (int) ($masterEbook['total_pages'] ?? 0) ?> Halaman)</a></li>
            <?php if (!empty($feedSlides)): ?>
            <li><a href="#feed-ig">Feed Instagram (<?= $feedTotal ?> Slide)</a></li>
            <?php endif; ?>
            <li><a href="#tim">Tim Pendamping</a></li>
            <li><a href="#kontak">Alamat Kantor &amp; Konsultasi</a></li>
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

  <!-- Program Detail Modal -->
  <div class="modal-backdrop" id="program-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="program-modal-title">
    <div class="modal-dialog">
      <div class="modal-header">
        <span class="modal-header__label">Rincian Resmi Program</span>
        <button type="button" class="modal-close" id="program-modal-close" aria-label="Tutup rincian program">
          <?= svg_icon('close') ?>
        </button>
      </div>
      <div id="program-modal-content"></div>
    </div>
  </div>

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
      <div class="lightbox-caption">
        <h3 id="lightbox-title">Dokumentasi Perjalanan</h3>
        <p id="lightbox-text"></p>
      </div>
      <div class="lightbox-controls">
        <button type="button" class="btn btn-ghost-light btn-sm" id="lightbox-prev">Foto Sebelumnya</button>
        <button type="button" class="btn btn-primary btn-sm" id="lightbox-next">Foto Berikutnya</button>
      </div>
    </div>
  </div>

  <!-- Editorial Master E-Book Preview Modal (6 Key Pages + PDF Download Gate) -->
  <?php if (!empty($masterEbook)): ?>
  <div class="modal-backdrop ebook-modal" id="ebook-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="ebook-modal-title">
    <div class="ebook-reader">
      <div class="ebook-reader__top">
        <div class="ebook-reader__brand">
          <img
            class="ebook-reader__emblem"
            src="assets/img/brand/cordova-emblem.png?v=2"
            alt=""
            aria-hidden="true"
            width="28"
            height="28"
          >
          <div class="ebook-reader__heading">
            <div class="ebook-reader__meta">
              <span class="ebook-reader__counter" id="ebook-counter">Preview 1 / <?= $ebookPreviewCount ?></span>
              <span class="ebook-reader__dot" aria-hidden="true">·</span>
              <span class="ebook-reader__section" id="ebook-section-label"><?= $ebookCover ? 'Hal. Buku ' . h($ebookCover['number']) : '' ?></span>
            </div>
            <h3 class="ebook-reader__title" id="ebook-modal-title"><?= $ebookCover ? h($ebookCover['title']) : h($masterEbook['title']) ?></h3>
          </div>
        </div>

        <div class="ebook-reader__tools">
          <button
            type="button"
            class="ebook-reader__zoom-btn"
            id="ebook-zoom-toggle"
            aria-pressed="false"
            aria-label="Perbesar halaman e-book"
          >
            <?= svg_icon('zoom') ?>
            <span id="ebook-zoom-label">Perbesar</span>
          </button>
          <a
            class="btn ebook-btn-forest ebook-reader__dl-btn"
            href="<?= h($masterEbook['pdf_url']) ?>"
            download="<?= h($masterEbook['pdf_filename']) ?>"
            aria-label="Unduh Master E-Book PDF Lengkap (<?= h($masterEbook['pdf_size_label']) ?>)"
          >
            <?= svg_icon('download') ?>
            <span class="ebook-reader__dl-full">Unduh PDF</span>
            <span class="ebook-reader__dl-short" aria-hidden="true">Unduh</span>
          </a>
          <button
            type="button"
            class="ebook-reader__close"
            id="ebook-modal-close"
            aria-label="Tutup preview e-book"
          >
            <?= svg_icon('close') ?>
          </button>
        </div>
      </div>

      <div class="ebook-reader__body">
        <button
          type="button"
          class="ebook-reader__side-btn ebook-reader__side-btn--prev"
          id="ebook-prev-side"
          aria-label="Halaman preview sebelumnya"
          disabled
        >
          <?= svg_icon('chev-left') ?>
        </button>

        <div class="ebook-reader__stage" id="ebook-stage">
          <div class="ebook-reader__state ebook-reader__state--loading" id="ebook-loading" role="status" aria-live="polite" hidden>
            <span class="ebook-reader__spinner" aria-hidden="true"></span>
            <span id="ebook-loading-text">Memuat halaman preview...</span>
          </div>

          <div class="ebook-reader__state ebook-reader__state--error" id="ebook-error" role="alert" hidden>
            <div class="ebook-reader__state-card">
              <p id="ebook-error-text">Halaman preview gagal dimuat. Periksa koneksi internet Anda lalu coba lagi.</p>
              <div class="ebook-reader__state-actions">
                <button type="button" class="btn ebook-btn-forest btn-sm" id="ebook-retry-btn">Muat Ulang Halaman</button>
                <a class="btn ebook-btn-paper btn-sm" href="<?= h($masterEbook['pdf_url']) ?>" download="<?= h($masterEbook['pdf_filename']) ?>">Unduh PDF Lengkap</a>
              </div>
            </div>
          </div>

          <div class="ebook-reader__state ebook-reader__state--empty" id="ebook-empty" <?= empty($ebookPages) ? '' : 'hidden' ?>>
            <div class="ebook-reader__state-card">
              <p>Pratinjau halaman belum tersedia. Anda tetap dapat mengunduh dokumen PDF lengkap.</p>
              <a class="btn ebook-btn-forest btn-sm" href="<?= h($masterEbook['pdf_url']) ?>" download="<?= h($masterEbook['pdf_filename']) ?>">Unduh PDF (<?= h($masterEbook['pdf_size_label']) ?>)</a>
            </div>
          </div>

          <div class="ebook-reader__gate" id="ebook-gate" hidden>
            <div class="ebook-reader__gate-card">
              <p class="ebook-eyebrow">Edisi Lengkap · <?= $ebookTotalPages ?> Halaman A4</p>
              <h4 class="ebook-reader__gate-title">Unduh PDF untuk membaca <span><?= $ebookLockedCount ?> halaman lainnya</span></h4>
              <p class="ebook-reader__gate-note" id="ebook-gate-note">Anda telah mencapai akhir <?= $ebookPreviewCount ?> halaman preview pilihan.</p>
              <div class="ebook-gold-rule" aria-hidden="true"></div>
              <ul class="ebook-reader__gate-list">
                <?php foreach ($ebookLockedHighlights as $hl): ?>
                  <li><?= h($hl) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="ebook-reader__gate-actions">
                <a class="btn ebook-btn-forest" href="<?= h($masterEbook['pdf_url']) ?>" download="<?= h($masterEbook['pdf_filename']) ?>">
                  <?= svg_icon('download') ?>
                  <span>Unduh PDF Lengkap (<?= h($masterEbook['pdf_size_label']) ?>)</span>
                </a>
                <?php if (!empty($feedSlides)): ?>
                <button type="button" class="btn ebook-btn-paper" data-open-feed-from-ebook="0">
                  <?= svg_icon('instagram') ?>
                  <span>Lanjut ke Feed IG (<?= $feedTotal ?> Slide)</span>
                </button>
                <?php endif; ?>
                <button type="button" class="ebook-reader__gate-back" id="ebook-gate-back">
                  Kembali ke preview
                </button>
              </div>
            </div>
          </div>

          <div class="ebook-reader__canvas" id="ebook-canvas">
            <img
              id="ebook-reader-img"
              src="<?= $ebookCover ? h($ebookCover['image']) : '' ?>"
              alt="<?= $ebookCover ? h($ebookCover['title']) : h($masterEbook['title']) ?>"
              width="<?= (int) ($masterEbook['page_w'] ?? 960) ?>"
              height="<?= (int) ($masterEbook['page_h'] ?? 1358) ?>"
            >
          </div>
        </div>

        <button
          type="button"
          class="ebook-reader__side-btn ebook-reader__side-btn--next"
          id="ebook-next-side"
          aria-label="Halaman preview berikutnya"
        >
          <?= svg_icon('chev-right') ?>
        </button>
      </div>

      <div class="ebook-reader__controls">
        <nav class="ebook-rail" id="ebook-toc-list" aria-label="Pilih halaman preview">
          <?php foreach ($ebookPages as $ep):
            $shortLbl = $ebookShortLabels[$ep['number']] ?? ('Hal. ' . $ep['number']);
          ?>
            <button
              type="button"
              class="ebook-rail__item"
              data-ebook-go="<?= (int) $ep['index'] ?>"
              <?= $ep['index'] === 0 ? 'aria-current="page"' : '' ?>
            >
              <span class="ebook-rail__num"><?= h($ep['number']) ?></span>
              <span><?= h($shortLbl) ?></span>
            </button>
          <?php endforeach; ?>
          <button
            type="button"
            class="ebook-rail__item ebook-rail__item--gate"
            id="ebook-toc-gate-btn"
          >
            <?= svg_icon('lock', 'ebook-lock-ico') ?>
            <span>+<?= $ebookLockedCount ?> Hal. PDF</span>
          </button>
        </nav>

        <span class="ebook-reader__folio"><?= $ebookPreviewCount ?> dari <?= $ebookTotalPages ?> hal.</span>

        <div class="ebook-reader__mobile-nav">
          <button type="button" class="ebook-reader__circle-nav" id="ebook-prev" aria-label="Halaman preview sebelumnya" disabled>
            <?= svg_icon('chev-left') ?>
          </button>
          <div class="ebook-reader__jump">
            <label class="sr-only" for="ebook-page-select">Pilih halaman preview e-book</label>
            <select class="ebook-page-select" id="ebook-page-select">
              <?php foreach ($ebookPages as $ep):
                $shortLbl = $ebookShortLabels[$ep['number']] ?? $ep['title'];
              ?>
                <option value="<?= (int) $ep['index'] ?>">
                  <?= (int) ($ep['index'] + 1) ?>/<?= $ebookPreviewCount ?> · Hal. <?= h($ep['number']) ?>: <?= h($shortLbl) ?>
                </option>
              <?php endforeach; ?>
              <option value="gate">+<?= $ebookLockedCount ?> halaman lainnya (Unduh PDF)</option>
            </select>
          </div>
          <button type="button" class="ebook-reader__circle-nav" id="ebook-next" aria-label="Halaman preview berikutnya">
            <?= svg_icon('chev-right') ?>
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Interactive Instagram Feed 3x3 Lightbox Modal -->
  <?php if (!empty($feedSlides)): ?>
  <div class="modal-backdrop feed-modal" id="feed-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="feed-modal-title">
    <div class="feed-reader">
      <div class="feed-reader__top">
        <div class="feed-reader__heading">
          <div class="feed-reader__meta">
            <span class="feed-reader__counter" id="feed-counter">Slide 1 / <?= $feedTotal ?></span>
            <span class="feed-reader__section" id="feed-section-label"><?= $feedFirst ? h($feedFirst['tone'] . ' · ' . $feedFirst['ebook_ref']) : '' ?></span>
          </div>
          <h3 class="feed-reader__title" id="feed-modal-title"><?= $feedFirst ? h($feedFirst['title']) : h($feedIg['title']) ?></h3>
        </div>
        <div class="feed-reader__tools">
          <button
            type="button"
            class="btn btn-ghost-light btn-sm feed-reader__zoom-btn"
            id="feed-zoom-toggle"
            aria-pressed="false"
            aria-label="Perbesar slide Feed Instagram"
          >
            <?= svg_icon('zoom') ?>
            <span id="feed-zoom-label">Perbesar</span>
          </button>
          <a
            class="btn btn-primary btn-sm feed-reader__dl-btn"
            id="feed-download-btn"
            href="<?= $feedFirst ? h($feedFirst['image']) : '#' ?>"
            download="<?= $feedFirst ? h($feedFirst['filename']) : 'Cordova-Feed-IG-01.jpg' ?>"
          >
            <?= svg_icon('download') ?>
            <span class="feed-reader__dl-full">Unduh Slide</span>
            <span class="feed-reader__dl-short" aria-hidden="true">Unduh</span>
          </a>
          <button
            type="button"
            class="mobile-drawer__close"
            id="feed-modal-close"
            aria-label="Tutup preview Feed Instagram"
          >
            <?= svg_icon('close') ?>
          </button>
        </div>
      </div>

      <div class="feed-reader__body">
        <div class="feed-reader__stage" id="feed-stage">
          <div class="feed-reader__state" id="feed-loading" role="status" aria-live="polite" hidden>
            <span class="feed-reader__spinner" aria-hidden="true"></span>
            <span id="feed-loading-text">Memuat slide Feed Instagram...</span>
          </div>

          <div class="feed-reader__state" id="feed-error" role="alert" hidden>
            <p id="feed-error-text">Slide gagal dimuat. Periksa koneksi Anda lalu coba muat ulang.</p>
            <div class="feed-reader__state-actions">
              <button type="button" class="btn btn-primary btn-sm" id="feed-retry-btn">Muat Ulang Slide</button>
              <a class="btn btn-ghost-light btn-sm" id="feed-error-dl" href="<?= $feedFirst ? h($feedFirst['image']) : '#' ?>" download>Unduh File Gambar</a>
            </div>
          </div>

          <div class="feed-reader__state" id="feed-empty" hidden>
            <p>Belum ada slide Feed Instagram yang tersedia untuk ditampilkan.</p>
          </div>

          <div class="feed-reader__canvas" id="feed-canvas">
            <img
              id="feed-reader-img"
              src="<?= $feedFirst ? h($feedFirst['image']) : '' ?>"
              alt="<?= $feedFirst ? h($feedFirst['title']) : '' ?>"
              width="1080"
              height="1350"
            >
          </div>
        </div>

        <aside class="feed-reader__info" aria-label="Detail dan caption slide Feed Instagram">
          <p class="feed-reader__tag" id="feed-info-group"><?= $feedFirst ? h($feedFirst['group_label']) : '' ?></p>
          <p class="feed-reader__summary" id="feed-info-summary"><?= $feedFirst ? h($feedFirst['summary']) : '' ?></p>

          <div class="feed-caption-box">
            <div class="feed-caption-box__head">
              <span>Caption Siap Unggah</span>
              <button type="button" class="feed-copy-btn" id="feed-copy-caption">
                <?= svg_icon('check') ?>
                <span>Salin Caption</span>
              </button>
            </div>
            <p class="feed-caption-box__text" id="feed-info-caption"><?= $feedFirst ? h($feedFirst['caption']) : '' ?></p>
            <p class="feed-copy-status" id="feed-copy-status" role="status" aria-live="polite"></p>
          </div>

          <div class="feed-minimap">
            <span class="feed-minimap__label">Posisi pada Grid 3x3</span>
            <div class="feed-mini-grid" id="feed-mini-grid">
              <?php foreach ($feedSlides as $sl): ?>
                <button
                  type="button"
                  class="feed-mini-tile"
                  data-feed-go="<?= (int) $sl['index'] ?>"
                  aria-label="Lompat ke Slide <?= h($sl['number']) ?>: <?= h($sl['title']) ?>"
                  <?= $sl['index'] === 0 ? 'aria-current="true"' : '' ?>
                >
                  <img src="<?= h($sl['thumb']) ?>" alt="" width="540" height="675" loading="lazy">
                  <span aria-hidden="true"><?= h($sl['number']) ?></span>
                </button>
              <?php endforeach; ?>
            </div>
          </div>

          <?php if (!empty($masterEbook)): ?>
          <button type="button" class="btn btn-ghost-light btn-sm feed-back-ebook" data-open-ebook-from-feed="0">
            <?= svg_icon('book-open') ?>
            <span>Kembali ke Preview E-Book</span>
          </button>
          <?php endif; ?>
        </aside>
      </div>

      <div class="feed-reader__controls">
        <button type="button" class="btn btn-ghost-light btn-sm" id="feed-prev" aria-label="Slide sebelumnya" disabled>
          <?= svg_icon('chev-left') ?>
          <span class="feed-reader__nav-label" aria-hidden="true">Sebelumnya</span>
        </button>

        <div class="feed-reader__jump">
          <label class="sr-only" for="feed-slide-select">Pilih slide Feed Instagram</label>
          <select class="ebook-page-select" id="feed-slide-select">
            <?php foreach ($feedSlides as $sl): ?>
              <option value="<?= (int) $sl['index'] ?>">
                Slide <?= h($sl['number']) ?> / <?= $feedTotal ?>: <?= h($sl['title']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="button" class="btn btn-primary btn-sm" id="feed-next" aria-label="Slide berikutnya">
          <span class="feed-reader__nav-label" aria-hidden="true">Berikutnya</span>
          <?= svg_icon('chev-right') ?>
        </button>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <script id="cordova-data" type="application/json"><?= $clientJson ?></script>
  <script src="assets/js/app.js?v=<?= $jsVer ?>" defer></script>
  <script src="assets/js/icon-motion.js?v=<?= $iconJsVer ?>" defer></script>
</body>
</html>
