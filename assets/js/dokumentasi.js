/* Cordova Group - Dedicated 124-Photo Documentation Page Logic */
(function () {
  'use strict';

  const dataEl = document.getElementById('cordova-docs-data');
  const DATA = dataEl ? JSON.parse(dataEl.textContent || '{}') : { photos: [] };
  const PHOTOS = DATA.photos || [];
  let lastTriggerEl = null;

  // Mobile Drawer
  const menuBtn = document.getElementById('menu-toggle');
  const drawer = document.getElementById('mobile-drawer');
  const drawerClose = document.getElementById('drawer-close');
  const drawerBackdrop = drawer ? drawer.querySelector('.mobile-drawer__backdrop') : null;

  function openDrawer() {
    if (!drawer || !menuBtn) return;
    lastTriggerEl = menuBtn;
    drawer.setAttribute('aria-hidden', 'false');
    menuBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    if (drawerClose) drawerClose.focus();
  }

  function closeDrawer() {
    if (!drawer || !menuBtn) return;
    drawer.setAttribute('aria-hidden', 'true');
    menuBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    if (lastTriggerEl === menuBtn) menuBtn.focus();
  }

  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', openDrawer);
    if (drawerClose) drawerClose.addEventListener('click', closeDrawer);
    if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);
  }

  // Day Filter Chips (filters photo tiles directly on the visual gallery wall)
  const dayChips = Array.from(document.querySelectorAll('[data-docs-day]'));
  const photoTiles = Array.from(document.querySelectorAll('[data-day-idx]'));
  const statusBar = document.getElementById('docs-status-bar');

  function applyDayFilter(dayVal) {
    let shownPhotos = 0;
    photoTiles.forEach((tile) => {
      const match = dayVal === 'all' || tile.getAttribute('data-day-idx') === String(dayVal);
      tile.hidden = !match;
      if (match) shownPhotos += 1;
    });
    dayChips.forEach((chip) => {
      chip.setAttribute('aria-pressed', String(chip.getAttribute('data-docs-day') === String(dayVal)));
    });
    if (statusBar) {
      statusBar.textContent = dayVal === 'all'
        ? `Menampilkan seluruh ${photoTiles.length} foto dokumentasi asli.`
        : `Menampilkan ${shownPhotos} foto pada hari terpilih (dari total ${photoTiles.length} foto).`;
    }
  }

  dayChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      applyDayFilter(chip.getAttribute('data-docs-day') || 'all');
    });
  });

  // Support ?hari=1..8 query param if linked from a specific day
  const params = new URLSearchParams(window.location.search);
  const hariParam = params.get('hari');
  if (hariParam && /^[1-8]$/.test(hariParam)) {
    applyDayFilter(String(Number(hariParam) - 1));
  }

  // Full 124-Photo Lightbox
  const lightbox = document.getElementById('photo-lightbox');
  const lightboxClose = document.getElementById('lightbox-close');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxCounter = document.getElementById('lightbox-counter');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxText = document.getElementById('lightbox-text');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');
  let activeIdx = 0;

  function updateLightbox(index) {
    if (!PHOTOS.length) return;
    activeIdx = (index + PHOTOS.length) % PHOTOS.length;
    const item = PHOTOS[activeIdx];
    if (lightboxImg) {
      lightboxImg.src = item.full;
      lightboxImg.width = item.w || 1280;
      lightboxImg.height = item.h || 853;
      lightboxImg.alt = `${item.title} - ${item.location} (Foto ${item.index_in_moment} dari ${item.total_in_moment})`;
    }
    if (lightboxCounter) {
      lightboxCounter.textContent = `${activeIdx + 1} / ${PHOTOS.length} · ${item.day_label} · ${item.moment_label} (${item.index_in_moment}/${item.total_in_moment})`;
    }
    if (lightboxTitle) lightboxTitle.textContent = `${item.moment_label} · ${item.location}`;
    if (lightboxText) lightboxText.textContent = '';
  }

  function openLightbox(index, trigger) {
    if (!lightbox) return;
    lastTriggerEl = trigger || document.activeElement;
    updateLightbox(index);
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (lightboxClose) lightboxClose.focus();
  }

  function closeLightbox() {
    if (!lightbox) return;
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastTriggerEl) lastTriggerEl.focus();
  }

  document.querySelectorAll('[data-open-lightbox]').forEach((btn) => {
    btn.addEventListener('click', () => {
      openLightbox(Number(btn.getAttribute('data-open-lightbox') || 0), btn);
    });
  });

  if (lightbox) {
    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightboxPrev) lightboxPrev.addEventListener('click', () => updateLightbox(activeIdx - 1));
    if (lightboxNext) lightboxNext.addEventListener('click', () => updateLightbox(activeIdx + 1));
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      if (lightbox && lightbox.getAttribute('aria-hidden') === 'false') {
        closeLightbox();
      } else if (drawer && drawer.getAttribute('aria-hidden') === 'false') {
        closeDrawer();
      }
    }
    if (lightbox && lightbox.getAttribute('aria-hidden') === 'false') {
      if (e.key === 'ArrowRight') updateLightbox(activeIdx + 1);
      if (e.key === 'ArrowLeft') updateLightbox(activeIdx - 1);
    }
  });
})();
