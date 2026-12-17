/* Cordova Group x PT. Adam Indonesia Bahagia - Interactive UI Logic */
(function () {
  'use strict';

  const dataEl = document.getElementById('cordova-data');
  if (!dataEl) return;
  const APP_DATA = JSON.parse(dataEl.textContent || '{}');
  const WA_NUMBER = APP_DATA.waRaw || '6282111131334';

  let lastTriggerEl = null;

  /* ------------------------------------------------------------------------
     0. Smooth Header Scroll Morph (Translucent over Hero -> Solid on Scroll)
     ------------------------------------------------------------------------ */
  const siteHeader = document.getElementById('site-header');
  if (siteHeader) {
    const syncHeader = () => {
      siteHeader.classList.toggle('is-scrolled', window.scrollY > 48);
    };
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();
  }

  /* ------------------------------------------------------------------------
     1. Mobile Navigation Drawer (Accessible open/close + Escape + focus return)
     ------------------------------------------------------------------------ */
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
    drawer.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener('click', closeDrawer);
    });
  }

  /* ------------------------------------------------------------------------
     2. Hero Overlapping Folder-Tab Widget (Tabs + Live Filter + Quick WA Form)
     ------------------------------------------------------------------------ */
  const dockTabs = Array.from(document.querySelectorAll('.dock-tab'));
  const dockPanels = Array.from(document.querySelectorAll('.dock-panel'));

  function activateDockTab(tab) {
    const targetId = tab.getAttribute('aria-controls');
    dockTabs.forEach((t) => t.setAttribute('aria-selected', String(t === tab)));
    dockPanels.forEach((p) => {
      p.hidden = p.id !== targetId;
    });
  }

  dockTabs.forEach((tab, idx) => {
    tab.addEventListener('click', () => activateDockTab(tab));
    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        const nextIdx = e.key === 'ArrowRight'
          ? (idx + 1) % dockTabs.length
          : (idx - 1 + dockTabs.length) % dockTabs.length;
        activateDockTab(dockTabs[nextIdx]);
        dockTabs[nextIdx].focus();
      }
    });
  });

  // PT. Adam Indonesia Bahagia Dossier Tabs (Visi/Misi, Sambutan, Struktur Perusahaan)
  const adamTabs = Array.from(document.querySelectorAll('.adam-tab'));
  const adamPanels = Array.from(document.querySelectorAll('.adam-panel'));

  function activateAdamTab(tab) {
    const targetId = tab.getAttribute('aria-controls');
    adamTabs.forEach((t) => t.setAttribute('aria-selected', String(t === tab)));
    adamPanels.forEach((p) => {
      p.hidden = p.id !== targetId;
    });
  }

  adamTabs.forEach((tab, idx) => {
    tab.addEventListener('click', () => activateAdamTab(tab));
    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        const nextIdx = e.key === 'ArrowRight'
          ? (idx + 1) % adamTabs.length
          : (idx - 1 + adamTabs.length) % adamTabs.length;
        activateAdamTab(adamTabs[nextIdx]);
        adamTabs[nextIdx].focus();
      }
    });
  });

  /* ------------------------------------------------------------------------
     3. Cordova Group 2027 Pricelist Interaction (Airline Preference, Dock & Prefill)
     ------------------------------------------------------------------------ */
  const airlineCards = Array.from(document.querySelectorAll('[data-airline-card]'));
  const pricelistAirlineBtns = Array.from(document.querySelectorAll('[data-pricelist-airline]'));
  const selectedAirlineNote = document.getElementById('selected-airline-note');
  const pricelistWaCta = document.getElementById('pricelist-wa-cta');
  const dockAirlineSel = document.getElementById('dock-airline');
  const dockPaxInput = document.getElementById('dock-pax');

  let activeAirline = 'all';

  function syncCordovaWaCta() {
    if (!pricelistWaCta) return;
    const paxVal = dockPaxInput && Number(dockPaxInput.value) >= 1 ? Number(dockPaxInput.value) : null;
    const airlinePart = activeAirline !== 'all' ? ` dengan preferensi maskapai ${activeAirline}` : '';
    const paxPart = paxVal ? ` untuk perkiraan ${paxVal} jamaah` : '';
    const msg = `Assalamu'alaikum Cordova Group, saya ingin mendaftar / konsultasi paket Umroh Akhir Tahun 2027 (9 Hari ALL IN - Start From Rp 29,9 Juta)${airlinePart}${paxPart}. Mohon info ketersediaan kursi dan rincian pendaftarannya.`;
    pricelistWaCta.href = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`;
  }

  function setPreferredAirline(airlineVal) {
    activeAirline = airlineVal || 'all';
    const norm = activeAirline.toLowerCase();

    airlineCards.forEach((card) => {
      const val = (card.getAttribute('data-airline-card') || '').toLowerCase();
      card.setAttribute('aria-pressed', String(activeAirline !== 'all' && val === norm));
    });

    pricelistAirlineBtns.forEach((btn) => {
      const val = (btn.getAttribute('data-pricelist-airline') || '').toLowerCase();
      btn.setAttribute('aria-pressed', String(activeAirline !== 'all' && val === norm));
    });

    if (dockAirlineSel) {
      dockAirlineSel.value = activeAirline;
    }

    if (selectedAirlineNote) {
      selectedAirlineNote.textContent = activeAirline === 'all'
        ? 'Semua 4 maskapai tersedia'
        : `Preferensi dipilih: ${activeAirline}`;
    }

    syncCordovaWaCta();
  }

  // Partner Airline Logo Cards: click to set preference & scroll smoothly to Cordova Pricelist
  airlineCards.forEach((card) => {
    card.addEventListener('click', () => {
      const val = card.getAttribute('data-airline-card') || 'all';
      const isSame = activeAirline.toLowerCase() === val.toLowerCase();
      setPreferredAirline(isSame ? 'all' : val);
      if (!isSame) {
        const target = document.getElementById('program');
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Airline pills inside Cordova Pricelist card
  pricelistAirlineBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const val = btn.getAttribute('data-pricelist-airline') || 'all';
      const isSame = activeAirline.toLowerCase() === val.toLowerCase();
      setPreferredAirline(isSame ? 'all' : val);
    });
  });

  if (dockPaxInput) {
    dockPaxInput.addEventListener('input', syncCordovaWaCta);
  }

  // Hero Tab 1: Cordova 2027 Quick Selector -> Pricelist or Consultation
  const dockFilterForm = document.getElementById('dock-filter-form');
  if (dockFilterForm) {
    dockFilterForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const progType = (document.getElementById('dock-program-type')?.value || 'umroh-2027');
      const chosenAirline = (dockAirlineSel?.value || 'all');
      const paxVal = (dockPaxInput?.value || '2');
      setPreferredAirline(chosenAirline);

      if (progType === 'umroh-2027') {
        const target = document.getElementById('program');
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      } else {
        const cfProg = document.getElementById('cf-program');
        const cfNote = document.getElementById('cf-catatan');
        if (cfProg) {
          cfProg.value = progType === 'rombongan'
            ? 'Umroh Rombongan Sekolah / Yayasan / Instansi (Cordova Group)'
            : 'Konsultasi Program Khusus / Haji (Bersama Mitra Resmi PIHK)';
        }
        if (cfNote && !cfNote.value.trim()) {
          const alText = chosenAirline !== 'all' ? `, preferensi maskapai ${chosenAirline}` : '';
          cfNote.value = `Perkiraan ${paxVal} calon jamaah${alText}.`;
        }
        const target = document.getElementById('kontak');
        if (target) target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  }

  // Prefill consultation form from Pricelist or Companion cards
  document.querySelectorAll('[data-prefill-program]').forEach((link) => {
    link.addEventListener('click', () => {
      const val = link.getAttribute('data-prefill-program');
      const cfProg = document.getElementById('cf-program');
      const cfNote = document.getElementById('cf-catatan');
      if (cfProg && val) {
        cfProg.value = val;
      }
      if (cfNote && activeAirline !== 'all' && !cfNote.value.includes(activeAirline)) {
        const prefix = cfNote.value.trim() ? `${cfNote.value.trim()} ` : '';
        cfNote.value = `${prefix}Preferensi maskapai: ${activeAirline}.`;
      }
    });
  });

  /* ------------------------------------------------------------------------
     4. Program Detail Modal (Full Include/Exclude, Brochure Toggle, WA Action)
     ------------------------------------------------------------------------ */
  const programModal = document.getElementById('program-modal');
  const programModalClose = document.getElementById('program-modal-close');
  const modalBodyEl = document.getElementById('program-modal-content');

  function openProgramModal(programId, triggerEl) {
    const programs = APP_DATA.programs || [];
    const item = programs.find((p) => p.id === programId);
    if (!item || !programModal || !modalBodyEl) return;

    lastTriggerEl = triggerEl || document.activeElement;
    const waText = encodeURIComponent(
      `Assalamu'alaikum Cordova Group, saya ingin konsultasi mengenai program ${item.title} (${item.duration} - ${item.subtitle}). Mohon informasi ketersediaan kursi dan rincian pendaftarannya.`
    );
    const waHref = `https://wa.me/${WA_NUMBER}?text=${waText}`;

    const includeHtml = item.include.map((i) => `<li>${escapeHtml(i)}</li>`).join('');
    const excludeHtml = item.exclude.map((i) => `<li>${escapeHtml(i)}</li>`).join('');
    const brochureW = item.brochure_w || 819;
    const brochureH = item.brochure_h || 1024;
    const brochureVer = item.brochure_ver ? `?v=${encodeURIComponent(item.brochure_ver)}` : '';
    const brochureHtml = item.brochure
      ? `
        <div class="modal-brochure">
          <img src="assets/img/${escapeHtml(item.brochure)}${brochureVer}" alt="Brosur resmi ${escapeHtml(item.title)}" width="${brochureW}" height="${brochureH}" loading="lazy">
        </div>
      `
      : '';
    const pdfBtnHtml = item.pdf_url
      ? `<a class="btn btn-kaaba" href="${escapeHtml(item.pdf_url)}" target="_blank" rel="noopener noreferrer">Buka PDF Resmi 2027</a>`
      : '';

    modalBodyEl.innerHTML = `
      <span class="modal-header__label" style="display:block; margin-bottom:4px;">${escapeHtml(item.category_label)}</span>
      <h3 id="program-modal-title" class="section-title" style="font-size:1.9rem;">${escapeHtml(item.title)}</h3>
      <p class="section-lead" style="margin-top:6px;">${escapeHtml(item.subtitle)} | ${escapeHtml(item.duration)} | ${escapeHtml(item.route)}</p>

      <div class="modal-cols">
        <div class="modal-box">
          <h4>Akomodasi &amp; Maskapai</h4>
          <ul>
            <li><strong>Hotel Madinah:</strong> ${escapeHtml(item.hotel_madinah)}</li>
            <li><strong>Hotel Mekkah:</strong> ${escapeHtml(item.hotel_makkah)}</li>
            <li><strong>Pilihan Maskapai:</strong> ${escapeHtml(item.airlines.join(', '))}</li>
            <li><strong>Biaya / Keterangan:</strong> ${escapeHtml(item.price_display)} (${escapeHtml(item.price_note)})</li>
          </ul>
        </div>
        <div class="modal-box">
          <h4>Belum Termasuk (Exclude)</h4>
          <ul>${excludeHtml}</ul>
        </div>
      </div>

      <div class="modal-box">
        <h4>Fasilitas Termasuk (Include)</h4>
        <ul>${includeHtml}</ul>
      </div>

      ${brochureHtml}

      <div class="modal-actions">
        <a class="btn btn-primary" href="${waHref}" target="_blank" rel="noopener noreferrer">
          Daftar &amp; Konsultasi via WhatsApp
        </a>
        ${pdfBtnHtml}
        <button type="button" class="btn btn-ghost-dark" data-close-modal="program-modal">
          Tutup Rincian
        </button>
      </div>
    `;

    modalBodyEl.querySelectorAll('[data-close-modal="program-modal"]').forEach((b) => {
      b.addEventListener('click', closeProgramModal);
    });

    programModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (programModalClose) programModalClose.focus();
  }

  function closeProgramModal() {
    if (!programModal) return;
    programModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastTriggerEl) lastTriggerEl.focus();
  }

  document.querySelectorAll('[data-open-program]').forEach((btn) => {
    btn.addEventListener('click', () => {
      openProgramModal(btn.getAttribute('data-open-program'), btn);
    });
  });

  if (programModal) {
    if (programModalClose) programModalClose.addEventListener('click', closeProgramModal);
    programModal.addEventListener('click', (e) => {
      if (e.target === programModal) closeProgramModal();
    });
  }

  /* ------------------------------------------------------------------------
     5. Chronological 9-Day Itinerary & Full 124-Photo Moment Gallery + Lightbox
     ------------------------------------------------------------------------ */
  const days = APP_DATA.journeyDays || [];
  const allPhotosFlat = [];
  days.forEach((d, dayIdx) => {
    (d.moments || []).forEach((m) => {
      (m.photos || []).forEach((p) => {
        allPhotosFlat.push({
          ...p,
          dayLabel: `${d.day} (${d.date_ref})`,
          dayIdx,
        });
      });
    });
  });

  let currentDayIdx = 0;
  let currentMomentId = 'all';
  let currentPhotoIdx = 0;
  let lightboxFlatIdx = 0;

  const dayTabs = Array.from(document.querySelectorAll('.day-tab'));
  const momentBar = document.getElementById('journey-moment-bar');
  const ambientBg = document.getElementById('journey-ambient-bg');
  const featuredImg = document.getElementById('journey-featured-img');
  const featuredBtn = document.getElementById('journey-featured-btn');
  const photoBadge = document.getElementById('journey-photo-badge');
  const photoMeta = document.getElementById('journey-photo-meta');
  const progressFill = document.getElementById('journey-progress-fill');
  const prevPhotoBtn = document.getElementById('journey-prev-photo');
  const nextPhotoBtn = document.getElementById('journey-next-photo');
  const storyLoc = document.getElementById('journey-story-loc');
  const storyTitle = document.getElementById('journey-story-title');
  const storyCaption = document.getElementById('journey-story-caption');
  const schedHeading = document.getElementById('journey-sched-heading');
  const schedDate = document.getElementById('journey-sched-date');
  const schedList = document.getElementById('journey-sched-list');
  const prevDayBtn = document.getElementById('journey-prev-day');
  const nextDayBtn = document.getElementById('journey-next-day');

  function getActiveDayPhotos(dayObj, momentId) {
    const out = [];
    (dayObj.moments || []).forEach((m) => {
      if (momentId === 'all' || m.id === momentId) {
        (m.photos || []).forEach((p) => out.push(p));
      }
    });
    return out;
  }

  function renderJourney(dayIdx, momentId, photoIdx) {
    const dayObj = days[dayIdx];
    if (!dayObj) return;
    currentDayIdx = dayIdx;
    currentMomentId = momentId || 'all';

    const visiblePhotos = getActiveDayPhotos(dayObj, currentMomentId);
    if (!visiblePhotos.length) return;
    currentPhotoIdx = Math.max(0, Math.min(photoIdx, visiblePhotos.length - 1));
    const activePhoto = visiblePhotos[currentPhotoIdx];

    dayTabs.forEach((tab, idx) => {
      tab.setAttribute('aria-selected', String(idx === currentDayIdx));
    });

    // Render Moment sub-filter chips for active day
    if (momentBar) {
      const chips = [
        `<button type="button" class="moment-chip" data-moment-id="all" aria-pressed="${currentMomentId === 'all'}">Semua Momen ${escapeHtml(dayObj.day)} (${dayObj.photo_count})</button>`,
      ];
      (dayObj.moments || []).forEach((m) => {
        chips.push(
          `<button type="button" class="moment-chip" data-moment-id="${escapeHtml(m.id)}" aria-pressed="${currentMomentId === m.id}">${escapeHtml(m.label)} (${m.count})</button>`
        );
      });
      momentBar.innerHTML = chips.join('');
      momentBar.querySelectorAll('[data-moment-id]').forEach((chip) => {
        chip.addEventListener('click', () => {
          renderJourney(currentDayIdx, chip.getAttribute('data-moment-id'), 0);
        });
      });
    }

    if (ambientBg) {
      ambientBg.style.backgroundImage = `url('${activePhoto.thumb}')`;
    }

    if (featuredImg) {
      const isPortrait = (activePhoto.h || 0) > (activePhoto.w || 0);
      const nextSrc = activePhoto.full;
      const shouldFade = !prefersReduced && featuredImg.getAttribute('src') !== nextSrc;
      if (shouldFade) {
        featuredImg.classList.add('is-swapping');
      }
      featuredImg.classList.toggle('is-portrait', isPortrait);
      featuredImg.src = nextSrc;
      featuredImg.width = activePhoto.w || 1280;
      featuredImg.height = activePhoto.h || 853;
      featuredImg.alt = `${activePhoto.title} - ${activePhoto.location} (Foto ${activePhoto.index_in_moment} dari ${activePhoto.total_in_moment})`;
      if (shouldFade) {
        requestAnimationFrame(() => {
          featuredImg.classList.remove('is-swapping');
        });
      }
    }

    if (photoBadge) {
      photoBadge.textContent = `${activePhoto.moment_label} · Foto ${activePhoto.index_in_moment}/${activePhoto.total_in_moment}`;
    }

    if (photoMeta) {
      photoMeta.textContent = `Slide ${currentPhotoIdx + 1} dari ${visiblePhotos.length} pada pilihan ini · Gunakan panah untuk geser foto`;
    }

    if (progressFill) {
      const pct = visiblePhotos.length > 0 ? ((currentPhotoIdx + 1) / visiblePhotos.length) * 100 : 100;
      progressFill.style.width = `${pct.toFixed(1)}%`;
    }

    if (prevPhotoBtn) prevPhotoBtn.disabled = visiblePhotos.length <= 1;
    if (nextPhotoBtn) nextPhotoBtn.disabled = visiblePhotos.length <= 1;

    if (storyLoc) storyLoc.textContent = `${dayObj.day} · ${activePhoto.location}`;
    if (storyTitle) storyTitle.textContent = activePhoto.title;
    if (storyCaption) storyCaption.textContent = activePhoto.caption;
    if (schedHeading) schedHeading.textContent = `Rencana Perjalanan ${dayObj.day}: ${dayObj.title}`;
    if (schedDate) schedDate.textContent = `Ref. Jadwal: ${dayObj.date_ref}`;

    if (schedList) {
      schedList.innerHTML = dayObj.schedule.map((item) => `<li>${escapeHtml(item)}</li>`).join('');
    }

    if (prevDayBtn) prevDayBtn.disabled = currentDayIdx === 0;
    if (nextDayBtn) nextDayBtn.disabled = currentDayIdx === days.length - 1;
  }

  function findFlatIndex(photoId) {
    const idx = allPhotosFlat.findIndex((x) => x.id === photoId);
    return idx >= 0 ? idx : 0;
  }

  dayTabs.forEach((tab, idx) => {
    tab.addEventListener('click', () => renderJourney(idx, 'all', 0));
    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        const next = e.key === 'ArrowRight'
          ? (idx + 1) % dayTabs.length
          : (idx - 1 + dayTabs.length) % dayTabs.length;
        renderJourney(next, 'all', 0);
        dayTabs[next].focus();
      }
    });
  });

  if (prevPhotoBtn) {
    prevPhotoBtn.addEventListener('click', () => {
      const list = getActiveDayPhotos(days[currentDayIdx], currentMomentId);
      renderJourney(currentDayIdx, currentMomentId, (currentPhotoIdx - 1 + list.length) % list.length);
    });
  }
  if (nextPhotoBtn) {
    nextPhotoBtn.addEventListener('click', () => {
      const list = getActiveDayPhotos(days[currentDayIdx], currentMomentId);
      renderJourney(currentDayIdx, currentMomentId, (currentPhotoIdx + 1) % list.length);
    });
  }

  if (prevDayBtn) {
    prevDayBtn.addEventListener('click', () => {
      if (currentDayIdx > 0) renderJourney(currentDayIdx - 1, 'all', 0);
    });
  }
  if (nextDayBtn) {
    nextDayBtn.addEventListener('click', () => {
      if (currentDayIdx < days.length - 1) renderJourney(currentDayIdx + 1, 'all', 0);
    });
  }

  if (featuredBtn) {
    featuredBtn.addEventListener('click', () => {
      const list = getActiveDayPhotos(days[currentDayIdx], currentMomentId);
      const active = list[currentPhotoIdx];
      if (active) openLightbox(findFlatIndex(active.id), featuredBtn);
    });
  }

  // Lightbox Modal
  const lightbox = document.getElementById('photo-lightbox');
  const lightboxClose = document.getElementById('lightbox-close');
  const lightboxImg = document.getElementById('lightbox-img');
  const lightboxCounter = document.getElementById('lightbox-counter');
  const lightboxTitle = document.getElementById('lightbox-title');
  const lightboxText = document.getElementById('lightbox-text');
  const lightboxPrev = document.getElementById('lightbox-prev');
  const lightboxNext = document.getElementById('lightbox-next');

  function updateLightbox(index) {
    if (!allPhotosFlat.length) return;
    lightboxFlatIdx = (index + allPhotosFlat.length) % allPhotosFlat.length;
    const item = allPhotosFlat[lightboxFlatIdx];
    if (lightboxImg) {
      lightboxImg.src = item.full;
      lightboxImg.width = item.w || 1280;
      lightboxImg.height = item.h || 853;
      lightboxImg.alt = `${item.title} - ${item.location} (Foto ${item.index_in_moment} dari ${item.total_in_moment})`;
    }
    if (lightboxCounter) {
      lightboxCounter.textContent = `${lightboxFlatIdx + 1} / ${allPhotosFlat.length} · ${item.dayLabel} · ${item.moment_label} (${item.index_in_moment}/${item.total_in_moment})`;
    }
    if (lightboxTitle) lightboxTitle.textContent = item.title;
    if (lightboxText) lightboxText.textContent = item.caption;
  }

  function openLightbox(index, triggerEl) {
    if (!lightbox) return;
    lastTriggerEl = triggerEl || document.activeElement;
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

  if (lightbox) {
    if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
    if (lightboxPrev) lightboxPrev.addEventListener('click', () => updateLightbox(lightboxFlatIdx - 1));
    if (lightboxNext) lightboxNext.addEventListener('click', () => updateLightbox(lightboxFlatIdx + 1));
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }

  /* ------------------------------------------------------------------------
     6. Forms with Real Validation, Loading, Error & Success States (R-26, R-27)
     ------------------------------------------------------------------------ */
  function showStatus(el, type, message) {
    if (!el) return;
    el.className = `form-status is-visible is-${type}`;
    el.textContent = message;
  }

  function wireWhatsAppForm(formId, statusId, buildMessage) {
    const form = document.getElementById(formId);
    const statusEl = document.getElementById(statusId);
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const result = buildMessage(form);
      if (result.error) {
        showStatus(statusEl, 'error', result.error);
        if (result.focusEl) result.focusEl.focus();
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;
      showStatus(statusEl, 'loading', 'Menyiapkan pesan konsultasi WhatsApp resmi Cordova Group...');

      setTimeout(() => {
        const waUrl = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(result.message)}`;
        if (submitBtn) submitBtn.disabled = false;
        showStatus(
          statusEl,
          'success',
          'Pesan siap dikirim. Tab WhatsApp resmi Cordova Group (0821-1113-1334) dibuka sekarang.'
        );
        window.open(waUrl, '_blank', 'noopener,noreferrer');
      }, 280);
    });
  }

  // Hero Tab 2 Quick Consultation Form
  wireWhatsAppForm('dock-wa-form', 'dock-wa-status', (form) => {
    const nama = form.querySelector('#quick-nama');
    const prog = form.querySelector('#quick-program');
    const jml = form.querySelector('#quick-jumlah');
    const namaVal = (nama.value || '').trim();
    if (namaVal.length < 2) {
      return { error: 'Mohon isi nama lengkap Anda (minimal 2 huruf) sebelum mengirim konsultasi.', focusEl: nama };
    }
    const jmlVal = Number(jml.value || 1);
    if (!Number.isFinite(jmlVal) || jmlVal < 1) {
      return { error: 'Jumlah calon jamaah minimal 1 orang.', focusEl: jml };
    }
    return {
      message: `Assalamu'alaikum Cordova Group, saya ${namaVal}. Saya ingin konsultasi program ${prog.value} untuk ${jmlVal} calon jamaah. Mohon info rincian jadwal dan biayanya.`,
    };
  });

  // Main Footer/Contact Consultation Form
  wireWhatsAppForm('main-consult-form', 'main-consult-status', (form) => {
    const nama = form.querySelector('#cf-nama');
    const telp = form.querySelector('#cf-wa');
    const prog = form.querySelector('#cf-program');
    const kantor = form.querySelector('#cf-kantor');
    const catatan = form.querySelector('#cf-catatan');

    const namaVal = (nama.value || '').trim();
    const telpVal = (telp.value || '').trim();

    if (namaVal.length < 2) {
      return { error: 'Nama lengkap belum diisi dengan benar (minimal 2 huruf).', focusEl: nama };
    }
    if (!/^[0-9+\-\s]{9,18}$/.test(telpVal)) {
      return { error: 'Nomor WhatsApp yang dimasukkan belum valid (contoh: 0812-3456-7890).', focusEl: telp };
    }
    const noteText = (catatan.value || '').trim();
    const notePart = noteText ? `\nCatatan: ${noteText}` : '';
    return {
      message: `Assalamu'alaikum Cordova Group,\nNama: ${namaVal}\nNo. WhatsApp: ${telpVal}\nProgram Diminati: ${prog.value}\nKantor Terdekat: ${kantor.value}${notePart}\n\nMohon informasi lengkap dan jadwal konsultasinya.`,
    };
  });

  // 6b. Master E-Book inline preview and reader modal (key pages + PDF download gate)
  const ebookData = APP_DATA.ebook || {};
  const ebookPages = Array.isArray(ebookData.pages) ? ebookData.pages : [];
  const ebookTotalPages = Number(ebookData.total_pages) || 45;
  const ebookLockedCount = Number(ebookData.locked_count) || Math.max(0, ebookTotalPages - ebookPages.length);
  const ebookDefaultGateNote = `Anda telah mencapai akhir ${ebookPages.length} halaman preview pilihan.`;
  const ebookModal = document.getElementById('ebook-modal');
  const ebookCloseBtn = document.getElementById('ebook-modal-close');
  const ebookStageOpen = document.getElementById('ebook-stage-open');
  const ebookStageImg = document.getElementById('ebook-stage-img');
  const ebookOpenBtn = document.getElementById('ebook-open-btn');
  const ebookPeekBtns = Array.from(document.querySelectorAll('[data-ebook-peek]'));
  const ebookCounter = document.getElementById('ebook-counter');
  const ebookSectionLabel = document.getElementById('ebook-section-label');
  const ebookModalTitle = document.getElementById('ebook-modal-title');
  const ebookStage = document.getElementById('ebook-stage');
  const ebookCanvas = document.getElementById('ebook-canvas');
  const ebookReaderImg = document.getElementById('ebook-reader-img');
  const ebookLoading = document.getElementById('ebook-loading');
  const ebookLoadingText = document.getElementById('ebook-loading-text');
  const ebookError = document.getElementById('ebook-error');
  const ebookErrorText = document.getElementById('ebook-error-text');
  const ebookEmpty = document.getElementById('ebook-empty');
  const ebookGate = document.getElementById('ebook-gate');
  const ebookGateNote = document.getElementById('ebook-gate-note');
  const ebookGateBack = document.getElementById('ebook-gate-back');
  const ebookRetryBtn = document.getElementById('ebook-retry-btn');
  const ebookPrevBtn = document.getElementById('ebook-prev');
  const ebookNextBtn = document.getElementById('ebook-next');
  const ebookPrevSide = document.getElementById('ebook-prev-side');
  const ebookNextSide = document.getElementById('ebook-next-side');
  const ebookSelect = document.getElementById('ebook-page-select');
  const ebookZoomBtn = document.getElementById('ebook-zoom-toggle');
  const ebookZoomLabel = document.getElementById('ebook-zoom-label');
  const ebookTocGateBtn = document.getElementById('ebook-toc-gate-btn');
  const ebookTocItems = Array.from(document.querySelectorAll('#ebook-toc-list [data-ebook-go]'));

  let ebookIdx = 0;
  let ebookLastPreviewIdx = 0;
  let ebookOnGate = false;
  let ebookZoomed = false;
  let ebookLoadSeq = 0;
  const ebookPreloaded = new Set();

  const feedModal = document.getElementById('feed-modal');

  function hasAnyOverlayOpen() {
    return [ebookModal, feedModal, lightbox, programModal, drawer].some(
      (el) => el && el.getAttribute('aria-hidden') === 'false'
    );
  }

  function syncEbookNavButtons(prevDisabled, nextDisabled, nextAriaLabel) {
    [ebookPrevBtn, ebookPrevSide].forEach((btn) => {
      if (btn) btn.disabled = prevDisabled;
    });
    [ebookNextBtn, ebookNextSide].forEach((btn) => {
      if (!btn) return;
      btn.disabled = nextDisabled;
      if (nextAriaLabel) btn.setAttribute('aria-label', nextAriaLabel);
    });
  }

  function setEbookZoom(nextZoom) {
    ebookZoomed = Boolean(nextZoom);
    if (ebookStage) {
      ebookStage.classList.toggle('is-zoomed', ebookZoomed);
      ebookStage.scrollTop = 0;
      ebookStage.scrollLeft = 0;
    }
    if (ebookZoomBtn) {
      ebookZoomBtn.setAttribute('aria-pressed', String(ebookZoomed));
      ebookZoomBtn.setAttribute(
        'aria-label',
        ebookZoomed ? 'Kembalikan ukuran normal halaman e-book' : 'Perbesar halaman e-book'
      );
    }
    if (ebookZoomLabel) {
      ebookZoomLabel.textContent = ebookZoomed ? 'Normal' : 'Perbesar';
    }
  }

  function preloadEbookPage(idx) {
    const page = ebookPages[idx];
    if (!page || !page.image || ebookPreloaded.has(page.image)) return;
    ebookPreloaded.add(page.image);
    const img = new Image();
    img.src = page.image;
  }

  function renderEbookGate(customNote) {
    ebookLoadSeq += 1;
    ebookOnGate = true;
    setEbookZoom(false);
    if (ebookZoomBtn) ebookZoomBtn.disabled = true;
    if (ebookStage) {
      ebookStage.classList.remove('is-loading');
      ebookStage.classList.add('is-gate');
      ebookStage.scrollTop = 0;
      ebookStage.scrollLeft = 0;
    }
    if (ebookLoading) ebookLoading.hidden = true;
    if (ebookError) ebookError.hidden = true;
    if (ebookEmpty) ebookEmpty.hidden = true;
    if (ebookCanvas) ebookCanvas.hidden = true;
    if (ebookGateNote) ebookGateNote.textContent = customNote || ebookDefaultGateNote;
    if (ebookGate) ebookGate.hidden = false;
    if (ebookCounter) ebookCounter.textContent = `Batas Preview (${ebookPages.length} / ${ebookTotalPages})`;
    if (ebookSectionLabel) ebookSectionLabel.textContent = 'Unduh PDF Lengkap';
    if (ebookModalTitle) ebookModalTitle.textContent = `${ebookLockedCount} Halaman Lainnya di PDF`;
    if (ebookSelect) ebookSelect.value = 'gate';
    syncEbookNavButtons(ebookPages.length === 0, true, 'Akhir preview');
    ebookTocItems.forEach((btn) => btn.removeAttribute('aria-current'));
    if (ebookTocGateBtn) {
      ebookTocGateBtn.setAttribute('aria-current', 'page');
      ebookTocGateBtn.scrollIntoView({ block: 'nearest', inline: 'nearest' });
    }
  }

  function renderEbookPage(index, isRetry) {
    if (!ebookPages.length) {
      ebookOnGate = false;
      if (ebookGate) ebookGate.hidden = true;
      if (ebookStage) ebookStage.classList.remove('is-gate');
      if (ebookEmpty) ebookEmpty.hidden = false;
      if (ebookLoading) ebookLoading.hidden = true;
      if (ebookError) ebookError.hidden = true;
      if (ebookCanvas) ebookCanvas.hidden = true;
      syncEbookNavButtons(true, true, 'Akhir preview');
      if (ebookZoomBtn) ebookZoomBtn.disabled = true;
      return;
    }

    ebookOnGate = false;
    ebookIdx = Math.max(0, Math.min(ebookPages.length - 1, Number(index) || 0));
    ebookLastPreviewIdx = ebookIdx;
    const page = ebookPages[ebookIdx];
    const pageNum = ebookIdx + 1;
    const total = ebookPages.length;
    const isLastPreview = ebookIdx === total - 1;
    const bookNum = page.number || String(pageNum).padStart(2, '0');

    if (ebookGate) ebookGate.hidden = true;
    if (ebookStage) ebookStage.classList.remove('is-gate');
    if (ebookEmpty) ebookEmpty.hidden = true;
    if (ebookCanvas) ebookCanvas.hidden = false;
    if (ebookZoomBtn) ebookZoomBtn.disabled = false;
    if (ebookCounter) ebookCounter.textContent = `Preview ${pageNum} / ${total}`;
    if (ebookSectionLabel) ebookSectionLabel.textContent = `Hal. Buku ${bookNum}`;
    if (ebookModalTitle) ebookModalTitle.textContent = page.title || `Halaman ${bookNum}`;
    if (ebookSelect) ebookSelect.value = String(ebookIdx);
    syncEbookNavButtons(
      ebookIdx === 0,
      false,
      isLastPreview ? `Lihat ${ebookLockedCount} halaman lainnya di PDF lengkap` : 'Halaman preview berikutnya'
    );

    if (ebookTocGateBtn) ebookTocGateBtn.removeAttribute('aria-current');
    ebookTocItems.forEach((btn) => {
      const active = Number(btn.getAttribute('data-ebook-go')) === ebookIdx;
      if (active) {
        btn.setAttribute('aria-current', 'page');
        btn.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      } else {
        btn.removeAttribute('aria-current');
      }
    });

    if (!ebookReaderImg) return;
    const targetSrc = isRetry
      ? `${page.image}${page.image.includes('?') ? '&' : '?'}retry=${Date.now()}`
      : page.image;
    const seq = ++ebookLoadSeq;

    ebookReaderImg.width = page.w || 960;
    ebookReaderImg.height = page.h || 1358;
    ebookReaderImg.alt = `Preview ${pageNum} dari ${total} (Halaman buku ${bookNum}): ${page.title || ''}`;

    const finishLoad = () => {
      if (seq !== ebookLoadSeq) return;
      if (ebookStage) {
        ebookStage.classList.remove('is-loading');
        ebookStage.scrollTop = 0;
        ebookStage.scrollLeft = 0;
      }
      if (ebookLoading) ebookLoading.hidden = true;
      if (ebookError) ebookError.hidden = true;
      ebookPreloaded.add(page.image);
      preloadEbookPage(ebookIdx + 1);
      preloadEbookPage(ebookIdx - 1);
    };

    const failLoad = () => {
      if (seq !== ebookLoadSeq) return;
      if (ebookStage) ebookStage.classList.remove('is-loading');
      if (ebookLoading) ebookLoading.hidden = true;
      if (ebookErrorText) {
        ebookErrorText.textContent = `Preview halaman ${bookNum} (${page.title || 'e-book'}) gagal dimuat. Periksa koneksi internet Anda lalu coba lagi.`;
      }
      if (ebookError) ebookError.hidden = false;
    };

    const currentAttr = ebookReaderImg.getAttribute('src') || '';
    if (!isRetry && currentAttr === targetSrc && ebookReaderImg.complete && ebookReaderImg.naturalWidth > 0) {
      finishLoad();
      return;
    }

    if (ebookError) ebookError.hidden = true;
    if (ebookLoadingText) ebookLoadingText.textContent = `Memuat preview ${pageNum} dari ${total}...`;
    if (ebookLoading) ebookLoading.hidden = false;
    if (ebookStage) ebookStage.classList.add('is-loading');

    ebookReaderImg.onload = finishLoad;
    ebookReaderImg.onerror = failLoad;
    ebookReaderImg.setAttribute('src', targetSrc);

    if (ebookReaderImg.complete && ebookReaderImg.naturalWidth > 0) {
      finishLoad();
    }
  }

  function stepEbookPrev() {
    if (ebookOnGate) {
      renderEbookPage(ebookLastPreviewIdx, false);
    } else if (ebookIdx > 0) {
      renderEbookPage(ebookIdx - 1, false);
    }
  }

  function stepEbookNext() {
    if (ebookOnGate) return;
    if (ebookIdx < ebookPages.length - 1) {
      renderEbookPage(ebookIdx + 1, false);
    } else {
      renderEbookGate();
    }
  }

  function openEbookModal(pageIndex, triggerEl) {
    if (!ebookModal) return;
    lastTriggerEl = triggerEl || document.activeElement;
    setEbookZoom(false);
    ebookModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    renderEbookPage(pageIndex, false);
    if (ebookCloseBtn) ebookCloseBtn.focus();
  }

  function openEbookGate(customNote, triggerEl) {
    if (!ebookModal) return;
    lastTriggerEl = triggerEl || document.activeElement;
    setEbookZoom(false);
    ebookModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    renderEbookGate(customNote);
    if (ebookCloseBtn) ebookCloseBtn.focus();
  }

  function closeEbookModal(restoreFocus = true) {
    if (!ebookModal) return;
    setEbookZoom(false);
    ebookModal.setAttribute('aria-hidden', 'true');
    if (!hasAnyOverlayOpen()) document.body.style.overflow = '';
    if (restoreFocus && lastTriggerEl && typeof lastTriggerEl.focus === 'function') lastTriggerEl.focus();
  }

  function selectEbookPeek(idx) {
    const page = ebookPages[idx];
    if (!page || !ebookStageImg) return;
    ebookPeekBtns.forEach((btn) => {
      btn.setAttribute('aria-pressed', String(Number(btn.getAttribute('data-ebook-peek')) === idx));
    });
    if (ebookStageOpen) {
      ebookStageOpen.setAttribute('data-open-ebook-page', String(idx));
      ebookStageOpen.setAttribute(
        'aria-label',
        `Buka preview penuh Master E-Book Cordova Group, saat ini menampilkan ${page.title}`
      );
    }
    if (ebookOpenBtn) ebookOpenBtn.setAttribute('data-open-ebook-page', String(idx));

    const currentSrc = ebookStageImg.getAttribute('src') || '';
    if (currentSrc !== page.image) {
      ebookStageImg.classList.add('is-switching');
      const clearSwitch = () => ebookStageImg.classList.remove('is-switching');
      ebookStageImg.onload = clearSwitch;
      ebookStageImg.onerror = clearSwitch;
      ebookStageImg.alt = `Cuplikan halaman ${page.number}: ${page.title}`;
      ebookStageImg.setAttribute('src', page.image);
      if (ebookStageImg.complete) clearSwitch();
    }
  }

  ebookPeekBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      selectEbookPeek(Number(btn.getAttribute('data-ebook-peek') || 0));
    });
  });

  document.querySelectorAll('[data-open-ebook-page]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      openEbookModal(Number(trigger.getAttribute('data-open-ebook-page') || 0), trigger);
    });
  });

  document.querySelectorAll('[data-open-ebook-gate]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      openEbookGate(trigger.getAttribute('data-open-ebook-gate') || '', trigger);
    });
  });

  if (ebookModal) {
    if (ebookCloseBtn) ebookCloseBtn.addEventListener('click', closeEbookModal);
    ebookModal.addEventListener('click', (e) => {
      if (e.target === ebookModal) closeEbookModal();
    });
    if (ebookPrevBtn) ebookPrevBtn.addEventListener('click', stepEbookPrev);
    if (ebookNextBtn) ebookNextBtn.addEventListener('click', stepEbookNext);
    if (ebookPrevSide) ebookPrevSide.addEventListener('click', stepEbookPrev);
    if (ebookNextSide) ebookNextSide.addEventListener('click', stepEbookNext);
    if (ebookRetryBtn) ebookRetryBtn.addEventListener('click', () => renderEbookPage(ebookIdx, true));
    if (ebookGateBack) ebookGateBack.addEventListener('click', () => renderEbookPage(ebookLastPreviewIdx, false));
    if (ebookTocGateBtn) ebookTocGateBtn.addEventListener('click', () => renderEbookGate());
    if (ebookSelect) {
      ebookSelect.addEventListener('change', () => {
        if (ebookSelect.value === 'gate') renderEbookGate();
        else renderEbookPage(Number(ebookSelect.value), false);
      });
    }
    if (ebookZoomBtn) ebookZoomBtn.addEventListener('click', () => setEbookZoom(!ebookZoomed));
    ebookTocItems.forEach((btn) => {
      btn.addEventListener('click', () => {
        renderEbookPage(Number(btn.getAttribute('data-ebook-go') || 0), false);
      });
    });

    if (ebookStage) {
      let touchStartX = 0;
      let touchStartY = 0;
      ebookStage.addEventListener(
        'touchstart',
        (e) => {
          if (ebookZoomed || e.touches.length !== 1) return;
          touchStartX = e.touches[0].clientX;
          touchStartY = e.touches[0].clientY;
        },
        { passive: true }
      );
      ebookStage.addEventListener(
        'touchend',
        (e) => {
          if (ebookZoomed || !touchStartX || e.changedTouches.length !== 1) return;
          const dx = e.changedTouches[0].clientX - touchStartX;
          const dy = e.changedTouches[0].clientY - touchStartY;
          touchStartX = 0;
          touchStartY = 0;
          if (Math.abs(dx) >= 48 && Math.abs(dx) > Math.abs(dy) * 1.4) {
            if (dx < 0) stepEbookNext();
            if (dx > 0) stepEbookPrev();
          }
        },
        { passive: true }
      );
    }
  }

  /* ------------------------------------------------------------------------
     6c. Instagram Feed 3x3 Continuation Preview & Lightbox Modal
     ------------------------------------------------------------------------ */
  const feedData = APP_DATA.feedIg || {};
  const feedSlides = Array.isArray(feedData.slides) ? feedData.slides : [];
  const feedFilterBtns = Array.from(document.querySelectorAll('[data-feed-filter]'));
  const feedIndexItems = Array.from(document.querySelectorAll('#feed-index-list li[data-feed-group]'));
  const feedFilterEmpty = document.getElementById('feed-filter-empty');
  const feedPuzzleGrid = document.getElementById('feed-puzzle-grid');
  const feedGridTiles = Array.from(document.querySelectorAll('#feed-puzzle-grid .feed-tile'));
  const feedModeSeamless = document.getElementById('feed-mode-seamless');
  const feedModeSeam = document.getElementById('feed-mode-seam');

  const feedCloseBtn = document.getElementById('feed-modal-close');
  const feedCounter = document.getElementById('feed-counter');
  const feedSectionLabel = document.getElementById('feed-section-label');
  const feedModalTitle = document.getElementById('feed-modal-title');
  const feedStage = document.getElementById('feed-stage');
  const feedCanvas = document.getElementById('feed-canvas');
  const feedReaderImg = document.getElementById('feed-reader-img');
  const feedLoading = document.getElementById('feed-loading');
  const feedLoadingText = document.getElementById('feed-loading-text');
  const feedError = document.getElementById('feed-error');
  const feedErrorText = document.getElementById('feed-error-text');
  const feedErrorDl = document.getElementById('feed-error-dl');
  const feedEmpty = document.getElementById('feed-empty');
  const feedRetryBtn = document.getElementById('feed-retry-btn');
  const feedZoomBtn = document.getElementById('feed-zoom-toggle');
  const feedZoomLabel = document.getElementById('feed-zoom-label');
  const feedDownloadBtn = document.getElementById('feed-download-btn');
  const feedInfoGroup = document.getElementById('feed-info-group');
  const feedInfoSummary = document.getElementById('feed-info-summary');
  const feedInfoCaption = document.getElementById('feed-info-caption');
  const feedCopyBtn = document.getElementById('feed-copy-caption');
  const feedCopyStatus = document.getElementById('feed-copy-status');
  const feedMiniTiles = Array.from(document.querySelectorAll('#feed-mini-grid [data-feed-go]'));
  const feedPrevBtn = document.getElementById('feed-prev');
  const feedNextBtn = document.getElementById('feed-next');
  const feedSelect = document.getElementById('feed-slide-select');

  let feedIdx = 0;
  let feedZoomed = false;
  let feedLoadSeq = 0;
  let feedLastTrigger = null;

  function applyFeedFilter(group) {
    feedFilterBtns.forEach((btn) => {
      btn.setAttribute('aria-pressed', String(btn.getAttribute('data-feed-filter') === group));
    });
    let visibleCount = 0;
    feedIndexItems.forEach((li) => {
      const match = group === 'all' || li.getAttribute('data-feed-group') === group;
      li.hidden = !match;
      if (match) visibleCount += 1;
    });
    if (feedFilterEmpty) feedFilterEmpty.hidden = visibleCount > 0;
    feedGridTiles.forEach((tile) => {
      const match = group === 'all' || tile.getAttribute('data-feed-group') === group;
      tile.classList.toggle('is-dimmed', !match);
    });
  }

  feedFilterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      applyFeedFilter(btn.getAttribute('data-feed-filter') || 'all');
    });
  });

  if (feedModeSeamless && feedModeSeam && feedPuzzleGrid) {
    feedModeSeamless.addEventListener('click', () => {
      feedPuzzleGrid.classList.remove('has-seam');
      feedModeSeamless.setAttribute('aria-pressed', 'true');
      feedModeSeam.setAttribute('aria-pressed', 'false');
    });
    feedModeSeam.addEventListener('click', () => {
      feedPuzzleGrid.classList.add('has-seam');
      feedModeSeamless.setAttribute('aria-pressed', 'false');
      feedModeSeam.setAttribute('aria-pressed', 'true');
    });
  }

  function setFeedZoom(nextZoom) {
    feedZoomed = Boolean(nextZoom);
    if (feedStage) {
      feedStage.classList.toggle('is-zoomed', feedZoomed);
      feedStage.scrollTop = 0;
      feedStage.scrollLeft = 0;
    }
    if (feedZoomBtn) {
      feedZoomBtn.setAttribute('aria-pressed', String(feedZoomed));
      feedZoomBtn.setAttribute(
        'aria-label',
        feedZoomed ? 'Kembalikan ukuran normal slide Feed Instagram' : 'Perbesar slide Feed Instagram'
      );
    }
    if (feedZoomLabel) feedZoomLabel.textContent = feedZoomed ? 'Normal' : 'Perbesar';
  }

  function renderFeedSlide(index, isRetry) {
    if (!feedSlides.length) {
      if (feedEmpty) feedEmpty.hidden = false;
      if (feedLoading) feedLoading.hidden = true;
      if (feedError) feedError.hidden = true;
      if (feedCanvas) feedCanvas.hidden = true;
      return;
    }

    feedIdx = Math.max(0, Math.min(feedSlides.length - 1, Number(index) || 0));
    const slide = feedSlides[feedIdx];
    const total = feedSlides.length;

    if (feedEmpty) feedEmpty.hidden = true;
    if (feedCanvas) feedCanvas.hidden = false;
    if (feedCounter) feedCounter.textContent = `Slide ${feedIdx + 1} / ${total}`;
    if (feedSectionLabel) feedSectionLabel.textContent = `${slide.tone || ''} · ${slide.ebook_ref || ''}`;
    if (feedModalTitle) feedModalTitle.textContent = slide.title || `Slide ${slide.number}`;
    if (feedInfoGroup) feedInfoGroup.textContent = slide.group_label || '';
    if (feedInfoSummary) feedInfoSummary.textContent = slide.summary || '';
    if (feedInfoCaption) feedInfoCaption.textContent = slide.caption || '';
    if (feedCopyStatus) feedCopyStatus.textContent = '';
    if (feedSelect) feedSelect.value = String(feedIdx);
    if (feedPrevBtn) feedPrevBtn.disabled = feedIdx === 0;
    if (feedNextBtn) feedNextBtn.disabled = feedIdx === total - 1;
    if (feedDownloadBtn) {
      feedDownloadBtn.setAttribute('href', slide.image);
      feedDownloadBtn.setAttribute('download', slide.filename || `Cordova-Feed-IG-${slide.number}.jpg`);
    }
    if (feedErrorDl) {
      feedErrorDl.setAttribute('href', slide.image);
      feedErrorDl.setAttribute('download', slide.filename || `Cordova-Feed-IG-${slide.number}.jpg`);
    }

    feedMiniTiles.forEach((btn) => {
      if (Number(btn.getAttribute('data-feed-go')) === feedIdx) {
        btn.setAttribute('aria-current', 'true');
      } else {
        btn.removeAttribute('aria-current');
      }
    });

    if (!feedReaderImg) return;
    const targetSrc = isRetry
      ? `${slide.image}${slide.image.includes('?') ? '&' : '?'}retry=${Date.now()}`
      : slide.image;
    const seq = ++feedLoadSeq;

    feedReaderImg.alt = `Slide ${slide.number} Feed IG Cordova Group: ${slide.title || ''}`;

    const finishLoad = () => {
      if (seq !== feedLoadSeq) return;
      if (feedStage) {
        feedStage.classList.remove('is-loading');
        feedStage.scrollTop = 0;
        feedStage.scrollLeft = 0;
      }
      if (feedLoading) feedLoading.hidden = true;
      if (feedError) feedError.hidden = true;
    };

    const failLoad = () => {
      if (seq !== feedLoadSeq) return;
      if (feedStage) feedStage.classList.remove('is-loading');
      if (feedLoading) feedLoading.hidden = true;
      if (feedErrorText) {
        feedErrorText.textContent = `Slide ${slide.number} (${slide.title || 'Feed IG'}) gagal dimuat. Periksa koneksi Anda lalu coba lagi.`;
      }
      if (feedError) feedError.hidden = false;
    };

    const currentAttr = feedReaderImg.getAttribute('src') || '';
    if (!isRetry && currentAttr === targetSrc && feedReaderImg.complete && feedReaderImg.naturalWidth > 0) {
      finishLoad();
      return;
    }

    if (feedError) feedError.hidden = true;
    if (feedLoadingText) feedLoadingText.textContent = `Memuat slide ${feedIdx + 1} dari ${total}...`;
    if (feedLoading) feedLoading.hidden = false;
    if (feedStage) feedStage.classList.add('is-loading');

    feedReaderImg.onload = finishLoad;
    feedReaderImg.onerror = failLoad;
    feedReaderImg.setAttribute('src', targetSrc);

    if (feedReaderImg.complete && feedReaderImg.naturalWidth > 0) finishLoad();
  }

  function openFeedModal(slideIndex, triggerEl) {
    if (!feedModal) return;
    feedLastTrigger = triggerEl || document.activeElement;
    setFeedZoom(false);
    feedModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    renderFeedSlide(slideIndex, false);
    if (feedCloseBtn) feedCloseBtn.focus();
  }

  function closeFeedModal(restoreFocus = true) {
    if (!feedModal) return;
    setFeedZoom(false);
    feedModal.setAttribute('aria-hidden', 'true');
    if (!hasAnyOverlayOpen()) document.body.style.overflow = '';
    if (restoreFocus && feedLastTrigger && typeof feedLastTrigger.focus === 'function') {
      feedLastTrigger.focus();
    }
  }

  document.querySelectorAll('[data-open-feed-slide]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      openFeedModal(Number(trigger.getAttribute('data-open-feed-slide') || 0), trigger);
    });
  });

  document.querySelectorAll('[data-open-feed-from-ebook]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const idx = Number(trigger.getAttribute('data-open-feed-from-ebook') || 0);
      const returnTarget = document.querySelector('#feed-ig [data-open-feed-slide="0"]') || lastTriggerEl;
      closeEbookModal(false);
      openFeedModal(idx, returnTarget);
    });
  });

  document.querySelectorAll('[data-open-ebook-from-feed]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const idx = Number(trigger.getAttribute('data-open-ebook-from-feed') || 0);
      closeFeedModal(false);
      openEbookModal(idx, ebookOpenBtn || feedLastTrigger);
    });
  });

  if (feedModal) {
    if (feedCloseBtn) feedCloseBtn.addEventListener('click', () => closeFeedModal(true));
    feedModal.addEventListener('click', (e) => {
      if (e.target === feedModal) closeFeedModal(true);
    });
    if (feedPrevBtn) feedPrevBtn.addEventListener('click', () => renderFeedSlide(feedIdx - 1, false));
    if (feedNextBtn) feedNextBtn.addEventListener('click', () => renderFeedSlide(feedIdx + 1, false));
    if (feedRetryBtn) feedRetryBtn.addEventListener('click', () => renderFeedSlide(feedIdx, true));
    if (feedZoomBtn) feedZoomBtn.addEventListener('click', () => setFeedZoom(!feedZoomed));
    if (feedSelect) {
      feedSelect.addEventListener('change', () => renderFeedSlide(Number(feedSelect.value), false));
    }
    feedMiniTiles.forEach((btn) => {
      btn.addEventListener('click', () => renderFeedSlide(Number(btn.getAttribute('data-feed-go') || 0), false));
    });

    if (feedCopyBtn) {
      feedCopyBtn.addEventListener('click', async () => {
        const slide = feedSlides[feedIdx];
        if (!slide || !slide.caption) return;
        try {
          if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(slide.caption);
          } else {
            const ta = document.createElement('textarea');
            ta.value = slide.caption;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
          }
          if (feedCopyStatus) feedCopyStatus.textContent = `Caption slide ${slide.number} berhasil disalin.`;
        } catch (err) {
          if (feedCopyStatus) feedCopyStatus.textContent = 'Salin otomatis tidak diizinkan browser. Silakan blok teks caption lalu salin manual.';
        }
      });
    }

    if (feedStage) {
      let fx = 0;
      let fy = 0;
      feedStage.addEventListener('touchstart', (e) => {
        if (feedZoomed || e.touches.length !== 1) return;
        fx = e.touches[0].clientX;
        fy = e.touches[0].clientY;
      }, { passive: true });
      feedStage.addEventListener('touchend', (e) => {
        if (feedZoomed || !fx || e.changedTouches.length !== 1) return;
        const dx = e.changedTouches[0].clientX - fx;
        const dy = e.changedTouches[0].clientY - fy;
        fx = 0;
        fy = 0;
        if (Math.abs(dx) >= 48 && Math.abs(dx) > Math.abs(dy) * 1.4) {
          if (dx < 0) renderFeedSlide(feedIdx + 1, false);
          if (dx > 0) renderFeedSlide(feedIdx - 1, false);
        }
      }, { passive: true });
    }
  }

  function trapFocus(container, e) {
    const focusables = Array.from(
      container.querySelectorAll('a[href], button:not(:disabled), select:not(:disabled), input:not(:disabled), [tabindex]:not([tabindex="-1"])')
    ).filter((el) => el.offsetParent !== null && window.getComputedStyle(el).visibility !== 'hidden');
    if (!focusables.length) return;
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  }

  /* ------------------------------------------------------------------------
     7. Global Keyboard Handling (Escape closes Drawer, Program Modal, Lightbox)
     ------------------------------------------------------------------------ */
  document.addEventListener('keydown', (e) => {
    const ebookOpen = ebookModal && ebookModal.getAttribute('aria-hidden') === 'false';
    const feedOpen = feedModal && feedModal.getAttribute('aria-hidden') === 'false';

    if (e.key === 'Escape') {
      if (feedOpen) {
        closeFeedModal(true);
      } else if (ebookOpen) {
        closeEbookModal(true);
      } else if (lightbox && lightbox.getAttribute('aria-hidden') === 'false') {
        closeLightbox();
      } else if (programModal && programModal.getAttribute('aria-hidden') === 'false') {
        closeProgramModal();
      } else if (drawer && drawer.getAttribute('aria-hidden') === 'false') {
        closeDrawer();
      }
      return;
    }

    if (feedOpen) {
      if (e.key === 'Tab') {
        trapFocus(feedModal, e);
        return;
      }
      const tag = document.activeElement ? document.activeElement.tagName : '';
      if (!feedZoomed && tag !== 'SELECT' && tag !== 'INPUT' && tag !== 'TEXTAREA') {
        if (e.key === 'ArrowRight') {
          e.preventDefault();
          renderFeedSlide(feedIdx + 1, false);
        } else if (e.key === 'ArrowLeft') {
          e.preventDefault();
          renderFeedSlide(feedIdx - 1, false);
        } else if (e.key === 'Home') {
          e.preventDefault();
          renderFeedSlide(0, false);
        } else if (e.key === 'End') {
          e.preventDefault();
          renderFeedSlide(feedSlides.length - 1, false);
        }
      }
      return;
    }

    if (ebookOpen) {
      if (e.key === 'Tab') {
        const focusables = Array.from(
          ebookModal.querySelectorAll('a[href], button:not(:disabled), select:not(:disabled), input:not(:disabled), [tabindex]:not([tabindex="-1"])')
        ).filter((el) => {
          if (el.offsetParent === null) return false;
          return window.getComputedStyle(el).visibility !== 'hidden';
        });
        if (focusables.length) {
          const first = focusables[0];
          const last = focusables[focusables.length - 1];
          if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
          } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
          }
        }
        return;
      }

      const tag = document.activeElement ? document.activeElement.tagName : '';
      if (!ebookZoomed && tag !== 'SELECT' && tag !== 'INPUT' && tag !== 'TEXTAREA') {
        if (e.key === 'ArrowRight') {
          e.preventDefault();
          stepEbookNext();
        } else if (e.key === 'ArrowLeft') {
          e.preventDefault();
          stepEbookPrev();
        } else if (e.key === 'Home') {
          e.preventDefault();
          renderEbookPage(0, false);
        } else if (e.key === 'End') {
          e.preventDefault();
          renderEbookGate();
        }
      }
      return;
    }

    if (lightbox && lightbox.getAttribute('aria-hidden') === 'false') {
      if (e.key === 'ArrowRight') updateLightbox(lightboxFlatIdx + 1);
      if (e.key === 'ArrowLeft') updateLightbox(lightboxFlatIdx - 1);
    }
  });

  /* ------------------------------------------------------------------------
     8. Gentle Scroll Reveal (MOTION 2, respects prefers-reduced-motion)
     ------------------------------------------------------------------------ */
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const reveals = document.querySelectorAll('.reveal');
  if (!prefersReduced && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-inview');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12 }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add('is-inview'));
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // Initialize default views
  setPreferredAirline('all');
  if (days.length) renderJourney(0, 'all', 0);
})();
