const header = document.querySelector('.site-header');
const navShell = document.querySelector('.nav-shell');

function updateStickyHeader() {
  navShell.classList.toggle('is-scrolled', window.scrollY > 16);
}

window.addEventListener('scroll', updateStickyHeader, { passive: true });
updateStickyHeader();

document.querySelectorAll('.hero-media').forEach((heroSlider) => {
  if (heroSlider.dataset.sliderInitialized) return;
  heroSlider.dataset.sliderInitialized = 'true';
  const slides = [...heroSlider.querySelectorAll('.hero-slide')];
  const syncSlides = heroSlider.dataset.slideSync
    ? [...document.querySelectorAll(`${heroSlider.dataset.slideSync} .hero-slide`)]
    : [];
  const captionTitle = heroSlider.querySelector('.hero-media-caption strong');
  const captionDescription = heroSlider.querySelector('.hero-media-caption span');
  let activeSlide = slides.findIndex((slide) => slide.classList.contains('is-active'));
  let transitionTimeout;

  function showSlide(index, direction = 1) {
    const previousSlide = slides[activeSlide];
    const previousSync = syncSlides[activeSlide];
    activeSlide = (index + slides.length) % slides.length;
    const nextSlide = slides[activeSlide];
    const nextSync = syncSlides[activeSlide];

    window.clearTimeout(transitionTimeout);
    slides.forEach((slide) => {
      slide.classList.remove('is-active', 'is-entering-from-right', 'is-entering-from-left', 'is-leaving-to-left', 'is-leaving-to-right');
    });
    previousSlide.classList.add(direction > 0 ? 'is-leaving-to-left' : 'is-leaving-to-right');
    nextSlide.classList.add('is-active', direction > 0 ? 'is-entering-from-right' : 'is-entering-from-left');
    if (nextSync) {
      syncSlides.forEach((slide) => {
        slide.classList.remove('is-active', 'is-entering-from-top', 'is-entering-from-bottom', 'is-leaving-to-top', 'is-leaving-to-bottom');
      });
      previousSync.classList.add(direction > 0 ? 'is-leaving-to-bottom' : 'is-leaving-to-top');
      nextSync.classList.add('is-active', direction > 0 ? 'is-entering-from-top' : 'is-entering-from-bottom');
    }
    if (captionTitle && captionDescription) {
      captionTitle.textContent = nextSlide.dataset.title || '';
      captionDescription.textContent = nextSlide.dataset.description || '';
    }

    transitionTimeout = window.setTimeout(() => {
      previousSlide.classList.remove('is-leaving-to-left', 'is-leaving-to-right');
      nextSlide.classList.remove('is-entering-from-right', 'is-entering-from-left');
      if (nextSync) {
        previousSync.classList.remove('is-leaving-to-top', 'is-leaving-to-bottom');
        nextSync.classList.remove('is-entering-from-top', 'is-entering-from-bottom');
      }
    }, 200);
  }

  heroSlider.querySelectorAll('[data-slide-direction]').forEach((button) => {
    button.addEventListener('click', () => {
      const direction = button.dataset.slideDirection === 'next' ? 1 : -1;
      showSlide(activeSlide + direction);
    });
  });

  const autoplayInterval = 4000;
  if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    let autoplayId = null;

    function startAutoplay() {
      if (autoplayId) return;
      autoplayId = window.setInterval(() => showSlide(activeSlide + 1, 1), autoplayInterval);
    }

    function stopAutoplay() {
      window.clearInterval(autoplayId);
      autoplayId = null;
    }

    heroSlider.addEventListener('mouseenter', stopAutoplay);
    heroSlider.addEventListener('mouseleave', startAutoplay);
    heroSlider.addEventListener('focusin', stopAutoplay);
    heroSlider.addEventListener('focusout', startAutoplay);
    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        stopAutoplay();
      } else {
        startAutoplay();
      }
    });

    startAutoplay();
  }
});

const catalogToggle = document.querySelector('.catalog-toggle');
const catalogPanel = document.querySelector('#catalog-panel');
const menuToggle = document.querySelector('.menu-toggle');
const mobileSearchToggle = document.querySelector('.mobile-search-toggle');
const mainNav = document.querySelector('.main-nav');
let searchCloseTimer;
const navSearchToggle = document.querySelector('.nav-search-toggle');
const navSearchInput = document.querySelector('.nav-search input');
const navReturnToggle = document.querySelector('.nav-return-toggle');
const searchResults = document.querySelector('#search-results');

document.querySelectorAll('.series-grid[id]').forEach((seriesGrid) => {
  const seriesCards = [...seriesGrid.querySelectorAll('.product-card')];
  const seriesButtons = [...document.querySelectorAll(`[data-series-direction][aria-controls="${seriesGrid.id}"]`)];
  let seriesScrollFrame = 0;

  function updateSeriesControls() {
    const maxScroll = seriesGrid.scrollWidth - seriesGrid.clientWidth;
    seriesButtons.forEach((button) => {
      const isPrevious = button.dataset.seriesDirection === 'previous';
      button.disabled = isPrevious ? seriesGrid.scrollLeft <= 1 : seriesGrid.scrollLeft >= maxScroll - 1;
    });
  }

  seriesButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const card = seriesCards[0];
      const gap = Number.parseFloat(getComputedStyle(seriesGrid).columnGap) || 0;
      const direction = button.dataset.seriesDirection === 'next' ? 1 : -1;
      seriesGrid.scrollBy({ left: direction * (card.getBoundingClientRect().width + gap), behavior: 'smooth' });
    });
  });

  seriesGrid.addEventListener('scroll', () => {
    window.cancelAnimationFrame(seriesScrollFrame);
    seriesScrollFrame = window.requestAnimationFrame(updateSeriesControls);
  }, { passive: true });
  window.addEventListener('resize', updateSeriesControls);
  updateSeriesControls();
});

function positionCatalogPanel() {
  const gap = Number.parseFloat(getComputedStyle(catalogPanel).getPropertyValue('--catalog-gap')) || 0;
  const top = navShell.getBoundingClientRect().bottom + gap;
  catalogPanel.style.setProperty('--catalog-panel-top', `${Math.ceil(top)}px`);
}

let catalogCloseTimer;

function setCatalog(open) {
  window.clearTimeout(catalogCloseTimer);
  if (open) {
    positionCatalogPanel();
    catalogPanel.hidden = false;
    catalogPanel.getBoundingClientRect();
    catalogPanel.classList.add('is-open');
  } else {
    catalogPanel.classList.remove('is-open');
    catalogCloseTimer = window.setTimeout(() => {
      catalogPanel.hidden = true;
    }, 240);
  }
  navShell.classList.toggle('is-catalog-open', open);
  catalogToggle.setAttribute('aria-expanded', String(open));
  catalogToggle.setAttribute('aria-label', open ? 'Закрыть каталог' : 'Открыть каталог');
  catalogToggle.classList.add('has-toggled');
  catalogToggle.querySelector('.catalog-close-icon').hidden = false;
  catalogToggle.querySelector('.catalog-label').textContent = open ? 'Закрыть' : 'Каталог';
}

window.addEventListener('scroll', () => {
  if (!catalogPanel.hidden) positionCatalogPanel();
}, { passive: true });

window.addEventListener('resize', () => {
  if (!catalogPanel.hidden) positionCatalogPanel();
});

function setMenu(open) {
  header.classList.toggle('nav-open', open);
  menuToggle.setAttribute('aria-expanded', String(open));
  menuToggle.setAttribute('aria-label', open ? 'Закрыть меню' : 'Открыть меню');
}

function setSearch(open) {
  window.clearTimeout(searchCloseTimer);
  const desktopSearch = window.innerWidth > 1400;
  if (open && desktopSearch) {
    mainNav.style.width = `${mainNav.offsetWidth}px`;
    // Commit the starting width before the search-open styles begin transitioning.
    mainNav.getBoundingClientRect();
  }
  header.classList.toggle('search-open', open);
  navSearchToggle.setAttribute('aria-expanded', String(open));
  mobileSearchToggle.setAttribute('aria-expanded', String(open));
  navSearchInput.tabIndex = open ? 0 : -1;
  if (!open) {
    searchResults.hidden = true;
    searchCloseTimer = window.setTimeout(() => {
      mainNav.style.width = '';
    }, 360);
  }
}

navSearchInput.closest('.nav-search').addEventListener('transitionend', (event) => {
  if (event.propertyName === 'width' && !header.classList.contains('search-open')) {
    window.clearTimeout(searchCloseTimer);
    mainNav.style.width = '';
  }
});

function bindSearchResults(input, results) {
  const form = input.closest('form');
  const clearButton = form.querySelector('.search-clear');

  function updateSearchValue() {
    const hasValue = input.value.trim().length > 0;
    results.hidden = !hasValue;
    form.classList.toggle('has-value', hasValue);
  }

  let suggestionTimer;
  let suggestionRequest = 0;
  input.addEventListener('input', () => {
    updateSearchValue();
    window.clearTimeout(suggestionTimer);
    const query = input.value.trim();
    if (query.length < 2) return;
    const requestId = ++suggestionRequest;
    suggestionTimer = window.setTimeout(async () => {
      try {
        const response = await fetch(window.location.pathname, {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({ ajax_call: 'y', INPUT_ID: input.id, q: query, l: '2' })
        });
        if (!response.ok || requestId !== suggestionRequest) return;
        const html = await response.text();
        if (requestId !== suggestionRequest) return;
        results.innerHTML = html;
        results.hidden = false;
      } catch {}
    }, 250);
  });

  clearButton.addEventListener('click', () => {
    input.value = '';
    updateSearchValue();
    input.focus();
  });

  results.addEventListener('click', (event) => {
    const term = event.target.closest('.search-result-terms span');
    if (term) {
      input.value = term.textContent;
      updateSearchValue();
      input.focus();
      return;
    }
    const result = event.target.closest('.search-result-items button');
    if (result) {
      input.value = result.textContent.trim();
      results.hidden = true;
      form.classList.toggle('has-value', input.value.length > 0);
      input.focus();
      return;
    }
    const category = event.target.closest('a');
    if (category) {
      results.hidden = true;
      if (input === navSearchInput) setSearch(false);
    }
  });
}

bindSearchResults(navSearchInput, searchResults);

catalogToggle.addEventListener('click', () => {
  const open = !catalogPanel.classList.contains('is-open');
  setCatalog(open);
  if (open) {
    setMenu(false);
    setSearch(false);
  }
});

menuToggle.addEventListener('click', () => {
  const open = !header.classList.contains('nav-open');
  setMenu(open);
  setSearch(open && window.innerWidth <= 455);
  if (open) {
    setCatalog(false);
  }
});

navSearchToggle.addEventListener('click', () => {
  setCatalog(false);
  setSearch(true);
  navSearchInput.focus();
});

mobileSearchToggle.addEventListener('click', () => {
  setCatalog(false);
  setMenu(true);
  setSearch(true);
  navSearchInput.focus();
});

navReturnToggle.addEventListener('click', () => {
  setSearch(false);
  navSearchToggle.focus();
});

catalogPanel.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => setCatalog(false));
});

document.querySelectorAll('.main-nav a').forEach((link) => {
  link.addEventListener('click', () => setMenu(false));
});

document.addEventListener('click', (event) => {
  if (header.contains(event.target)) return;
  if (!catalogPanel.hidden) setCatalog(false);
  if (header.classList.contains('nav-open')) {
    setMenu(false);
    if (window.innerWidth <= 1400) setSearch(false);
  }
  if (!searchResults.hidden) searchResults.hidden = true;
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  if (header.classList.contains('search-open')) {
    setSearch(false);
    navSearchToggle.focus();
  }
  if (!catalogPanel.hidden) {
    setCatalog(false);
    catalogToggle.focus();
  }
  if (header.classList.contains('nav-open')) {
    setMenu(false);
    menuToggle.focus();
  }
});

window.addEventListener('resize', () => {
  setSearch(false);
  mainNav.style.width = '';
  if (window.innerWidth > 1400) setMenu(false);
});

document.querySelectorAll('form.request-form[action="/local/ajax/request.php"]').forEach((requestForm) => {
  const uploadZone = requestForm.querySelector('.upload-zone');
  const fileInput = uploadZone ? uploadZone.querySelector('input[type="file"]') : null;
  const uploadTitle = uploadZone ? uploadZone.querySelector('strong') : null;
  const fileName = uploadTitle ? uploadTitle.nextElementSibling : null;
  const feedback = requestForm.querySelector('.form-feedback');

  function showFile(file) {
    if (!file) return;
    const accepted = (fileInput.getAttribute('accept') || '')
      .split(',')
      .map((extension) => extension.trim())
      .filter(Boolean);
    const isAccepted = accepted.length === 0
      || accepted.some((extension) => file.name.toLowerCase().endsWith(extension.toLowerCase()));
    if (!isAccepted) {
      fileInput.value = '';
      uploadTitle.textContent = 'Перетащите файл или выберите на компьютере';
      fileName.textContent = `Нужен файл ${accepted.join(' / ')}`;
      return;
    }
    uploadTitle.textContent = file.name;
    fileName.textContent = `${(file.size / 1024 / 1024).toFixed(2)} МБ · файл выбран`;
  }

  if (uploadZone && fileInput && uploadTitle && fileName) {
    fileInput.addEventListener('change', () => showFile(fileInput.files[0]));

    ['dragenter', 'dragover'].forEach((type) => {
      uploadZone.addEventListener(type, (event) => {
        event.preventDefault();
        uploadZone.classList.add('is-dragging');
      });
    });

    ['dragleave', 'drop'].forEach((type) => {
      uploadZone.addEventListener(type, (event) => {
        event.preventDefault();
        uploadZone.classList.remove('is-dragging');
      });
    });

    uploadZone.addEventListener('drop', (event) => {
      fileInput.files = event.dataTransfer.files;
      showFile(fileInput.files[0]);
    });
  }

  requestForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!requestForm.checkValidity()) {
      requestForm.reportValidity();
      return;
    }
    const submitButton = requestForm.querySelector('[type="submit"]');
    submitButton.disabled = true;
    feedback.classList.remove('is-visible');
    try {
      const body = new FormData(requestForm);
      body.set('sessid', window.lbtechSessid);
      const response = await fetch(requestForm.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body
      });
      const result = await response.json();
      if (!response.ok || !result.success) {
        throw new Error(result.error || 'Не удалось сохранить заявку');
      }
      requestForm.reset();
      if (uploadTitle && fileName) {
        uploadTitle.textContent = 'Перетащите файл или выберите на компьютере';
        fileName.textContent = '.xls / .xlsx / .pdf';
      }
      feedback.textContent = `Заявка №${result.id} сохранена. Менеджер свяжется с вами по указанному контакту.`;
    } catch (error) {
      feedback.textContent = error.message || 'Не удалось сохранить заявку. Попробуйте позже.';
    } finally {
      feedback.classList.add('is-visible');
      submitButton.disabled = false;
    }
  });
});
