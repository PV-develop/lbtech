const cartFeedback = document.querySelector('#cart-feedback');
const copyFeedback = document.querySelector('#copy-feedback');

function setCartCount(quantity) {
  const cart = document.querySelector('.cart-link');
  const cartCount = document.querySelector('.cart-count');
  if (!cart || !cartCount) return;
  cartCount.textContent = quantity;
  cart.setAttribute('aria-label', `Корзина, товаров: ${quantity}`);
}

function addToCart(quantity) {
  const cartCount = document.querySelector('.cart-count');
  const nextCount = (Number.parseInt(cartCount.textContent, 10) || 0) + quantity;
  setCartCount(nextCount);
}

async function basketRequest(action, productId = 0, quantity = 1, components = []) {
  const body = new URLSearchParams({ action, productId, quantity, sessid: window.lbtechSessid });
  if (components.length) body.set('components', JSON.stringify(components));
  const response = await fetch('/local/ajax/basket.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body,
  });
  const result = await response.json();
  if (!response.ok || !result.success) throw new Error(result.error || 'Не удалось обновить корзину.');
  return result;
}

function setModelQuantity(buy, quantity) {
  const added = quantity > 0;
  const button = buy.querySelector('.model-add');
  const stepper = buy.querySelector('.qty-stepper');
  buy.classList.toggle('is-added', added);
  stepper.hidden = !added;
  buy.querySelector('.model-quantity').value = quantity || 1;
  button.setAttribute('aria-pressed', String(added));
  button.textContent = added ? 'В корзине' : 'В корзину';
}

async function copyArticle(button) {
  const article = button.dataset.copy;
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(article);
    } else {
      const textarea = document.createElement('textarea');
      textarea.value = article;
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.append(textarea);
      textarea.select();
      document.execCommand('copy');
      textarea.remove();
    }
    copyFeedback.textContent = `Артикул ${article} скопирован.`;
  } catch {
    copyFeedback.textContent = `Артикул для копирования: ${article}`;
  }
}

document.querySelectorAll('[data-copy]').forEach((button) => {
  button.addEventListener('click', () => copyArticle(button));
});

document.querySelectorAll('.models-table tbody tr').forEach((row) => {
  const link = row.querySelector('a.analog-series');
  if (!link) return;
  row.addEventListener('click', (event) => {
    if (event.target.closest('a, button, input')) return;
    link.click();
  });
});

document.querySelectorAll('.model-buy').forEach((buy) => {
  const button = buy.querySelector('.model-add');
  const stepper = buy.querySelector('.qty-stepper');
  const input = stepper.querySelector('.model-quantity');
  const offerId = Number(button.dataset.offerId);
  let addedQuantity = 0;

  if (offerId > 0) {
    let pending = false;

    async function updateServerBasket(action, quantity = 1) {
      if (pending) return;
      pending = true;
      button.disabled = true;
      stepper.querySelectorAll('button, input').forEach((control) => { control.disabled = true; });
      try {
        const result = await basketRequest(action, offerId, quantity);
        addedQuantity = result.productQuantity;
        setModelQuantity(buy, addedQuantity);
        setCartCount(result.quantity);
        cartFeedback.textContent = '';
      } catch (error) {
        cartFeedback.textContent = error.message;
      } finally {
        pending = false;
        button.disabled = false;
        stepper.querySelectorAll('button, input').forEach((control) => { control.disabled = false; });
      }
    }

    button.addEventListener('click', () => {
      const added = buy.classList.contains('is-added');
      updateServerBasket(added ? 'remove' : 'add', Number.parseInt(input.value, 10) || 1);
    });
    stepper.querySelector('[data-step="-1"]').addEventListener('click', () => {
      const quantity = Number.parseInt(input.value, 10) || 1;
      updateServerBasket(quantity > 1 ? 'set' : 'remove', Math.max(1, quantity - 1));
    });
    stepper.querySelector('[data-step="1"]').addEventListener('click', () => {
      updateServerBasket('set', Math.min(99, (Number.parseInt(input.value, 10) || 1) + 1));
    });
    input.addEventListener('change', () => {
      const next = Math.min(99, Math.max(1, Number.parseInt(input.value, 10) || 1));
      input.value = next;
      if (buy.classList.contains('is-added') && next !== addedQuantity) updateServerBasket('set', next);
    });
    return;
  }

  button.addEventListener('click', () => {
    const added = !buy.classList.contains('is-added');
    if (added) {
      addedQuantity = Number.parseInt(input.value, 10) || 1;
      setModelQuantity(buy, addedQuantity);
      addToCart(addedQuantity);
    } else {
      setModelQuantity(buy, 0);
      addToCart(-addedQuantity);
      addedQuantity = 0;
    }
  });

  stepper.querySelector('[data-step="-1"]').addEventListener('click', () => {
    if (!buy.classList.contains('is-added')) return;
    if ((Number.parseInt(input.value, 10) || 1) > 1) return;
    setModelQuantity(buy, 0);
    addToCart(-addedQuantity);
    addedQuantity = 0;
  });

  input.addEventListener('change', () => {
    const next = Math.min(99, Math.max(1, Number.parseInt(input.value, 10) || 1));
    input.value = next;
    if (!buy.classList.contains('is-added') || next === addedQuantity) return;
    addToCart(next - addedQuantity);
    addedQuantity = next;
  });
});

if (document.querySelector('.model-add[data-offer-id]')) {
  basketRequest('read').then((result) => {
    setCartCount(result.quantity);
    document.querySelectorAll('.model-buy').forEach((buy) => {
      const offerId = buy.querySelector('.model-add').dataset.offerId;
      if (offerId) setModelQuantity(buy, Number(result.items[offerId]) || 0);
    });
    const kitButton = document.querySelector('[data-kit-add][data-offer-id]');
    if (kitButton) {
      kitButton.dispatchEvent(new CustomEvent('basket:sync', {
        detail: { quantity: Number(result.items[kitButton.dataset.offerId]) || 0 },
      }));
    }
  }).catch((error) => {
    cartFeedback.textContent = error.message;
  });
}

document.querySelectorAll('[data-article-add]').forEach((button) => {
  let added = false;
  button.addEventListener('click', () => {
    added = !added;
    button.classList.toggle('is-added', added);
    button.setAttribute('aria-pressed', String(added));
    button.textContent = added ? 'В корзине' : 'В корзину';
    addToCart(added ? 1 : -1);
  });
});

const productPage = document.querySelector('.page-product');

document.querySelectorAll('[data-tabs]').forEach((tabsRoot) => {
  const tabs = [...tabsRoot.querySelectorAll('[role="tab"][data-tab]')];
  const panels = [...tabsRoot.querySelectorAll('[data-tab-panel]')];

  function activateTab(name, focus = false) {
    tabs.forEach((tab) => {
      const selected = tab.dataset.tab === name;
      tab.setAttribute('aria-selected', String(selected));
      tab.tabIndex = selected ? 0 : -1;
      if (selected && focus) tab.focus();
    });
    panels.forEach((panel) => { panel.hidden = panel.dataset.tabPanel !== name; });
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab.dataset.tab));
    tab.addEventListener('keydown', (event) => {
      let next;
      if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      if (next === undefined) return;
      event.preventDefault();
      activateTab(tabs[next].dataset.tab, true);
    });
  });

  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', () => {
      const panel = document.getElementById(link.hash.slice(1));
      if (panel && panels.includes(panel)) activateTab(panel.dataset.tabPanel);
    });
  });

  function activateFromHash() {
    const panel = document.getElementById(location.hash.slice(1));
    if (panel && panels.includes(panel)) activateTab(panel.dataset.tabPanel);
  }

  window.addEventListener('hashchange', activateFromHash);
  activateFromHash();
});

if (productPage) {
  const mainImage = document.querySelector('.product-gallery-main img');
  const thumbnails = [...document.querySelectorAll('.product-thumbnail')];

  thumbnails.forEach((button) => {
    button.addEventListener('click', () => {
      mainImage.src = button.dataset.full;
      mainImage.alt = button.dataset.alt;
      thumbnails.forEach((thumbnail) => thumbnail.setAttribute('aria-pressed', String(thumbnail === button)));
    });
  });

  const kitItems = [...document.querySelectorAll('[data-kit-item]')];
  const kitAdd = document.querySelector('[data-kit-add]');
  if (kitAdd) {
  let kitAddedCount = 0;

  function updateKitButton() {
    const allChecked = kitItems.every((input) => input.checked);
    const added = kitAddedCount > 0;
    kitAdd.classList.toggle('is-added', added);
    kitAdd.setAttribute('aria-pressed', String(added));
    if (added) {
      kitAdd.textContent = allChecked ? 'Комплект в корзине' : 'Позиции в корзине';
    } else {
      kitAdd.textContent = allChecked ? 'Комплект в корзину' : 'Отмеченное в корзину';
    }
  }

  const kitId = Number(kitAdd.dataset.offerId);
  if (kitId > 0) {
    let pending = false;
    async function updateServerKit(remove = false) {
      if (pending) return;
      const components = kitItems.filter((input) => input.checked).map((input) => input.dataset.kitItem);
      if (!remove && !components.length) {
        cartFeedback.textContent = 'Отметьте хотя бы одну позицию комплекта.';
        return;
      }
      pending = true;
      kitAdd.disabled = true;
      kitItems.forEach((input) => { input.disabled = true; });
      try {
        const result = await basketRequest(remove ? 'remove' : 'add', kitId, 1, components);
        kitAddedCount = result.productQuantity;
        setCartCount(result.quantity);
        cartFeedback.textContent = '';
        updateKitButton();
      } catch (error) {
        cartFeedback.textContent = error.message;
      } finally {
        pending = false;
        kitAdd.disabled = false;
        kitItems.forEach((input) => { input.disabled = false; });
      }
    }
    kitAdd.addEventListener('click', () => updateServerKit(kitAddedCount > 0));
    kitAdd.addEventListener('basket:sync', (event) => {
      kitAddedCount = Number(event.detail.quantity) || 0;
      updateKitButton();
    });
    kitItems.forEach((input) => input.addEventListener('change', () => {
      if (kitAddedCount > 0) updateServerKit(true);
      updateKitButton();
    }));
  } else {
    kitItems.forEach((input) => input.addEventListener('change', () => {
      if (kitAddedCount > 0) {
        addToCart(-kitAddedCount);
        kitAddedCount = 0;
      }
      cartFeedback.textContent = '';
      updateKitButton();
    }));

    kitAdd.addEventListener('click', () => {
      if (kitAddedCount > 0) {
        addToCart(-kitAddedCount);
        kitAddedCount = 0;
        updateKitButton();
        return;
      }
      const count = kitItems.filter((input) => input.checked).length;
      if (!count) {
        cartFeedback.textContent = 'Отметьте хотя бы одну позицию комплекта.';
        return;
      }
      cartFeedback.textContent = '';
      kitAddedCount = count;
      addToCart(count);
      updateKitButton();
    });
  }
  }
}

const categoryPage = document.querySelector('.page-category');

if (categoryPage) {
  const filterChips = [...document.querySelectorAll('[data-filter-chip]')];
  const seriesItems = [...document.querySelectorAll('[data-series-item]')];
  const resultMeta = document.querySelector('#series-filter-meta');
  const emptyState = document.querySelector('#series-filter-empty');
  const filterState = { material: new Set() };
  const filterNouns = { material: ['материал', 'материала', 'материалов'] };

  function applySeriesFilters() {
    let visibleCount = 0;
    seriesItems.forEach((item) => {
      const visible = filterState.material.size === 0 || filterState.material.has(item.dataset.material);
      item.hidden = !visible;
      if (visible) visibleCount += 1;
    });
    resultMeta.textContent = `Показано серий: ${visibleCount}`;
    emptyState.hidden = visibleCount !== 0;
  }

  initFilterChips(filterChips, filterState, filterNouns, applySeriesFilters);
}

function pluralForm(count, forms) {
  const mod10 = count % 10;
  const mod100 = count % 100;
  if (mod10 === 1 && mod100 !== 11) return forms[0];
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return forms[1];
  return forms[2];
}

function initFilterChips(filterChips, filterState, filterNouns, applyFilters) {
  const backdrop = document.createElement('div');
  backdrop.className = 'filter-chip-backdrop';
  backdrop.hidden = true;
  document.body.append(backdrop);

  function updateFilterChip(chip) {
    const key = chip.dataset.filterKey;
    const selected = [...filterState[key]];
    const label = chip.querySelector('.filter-chip-label');
    chip.classList.toggle('is-active', selected.length > 0);
    chip.querySelector('.filter-chip-clear').hidden = selected.length === 0;
    if (selected.length === 0) {
      label.textContent = chip.dataset.filterName;
    } else if (selected.length === 1) {
      const input = chip.querySelector(`input[value="${CSS.escape(selected[0])}"]`);
      label.textContent = input ? input.dataset.label : selected[0];
    } else {
      label.textContent = `${selected.length} ${pluralForm(selected.length, filterNouns[key])}`;
    }
  }

  function setFilterChipOpen(chip, open) {
    chip.querySelector('.filter-chip-toggle').setAttribute('aria-expanded', String(open));
    chip.querySelector('.filter-chip-dropdown').hidden = !open;
    backdrop.hidden = !filterChips.some((item) => item.querySelector('.filter-chip-toggle').getAttribute('aria-expanded') === 'true');
  }

  function closeFilterChips(except) {
    filterChips.forEach((chip) => {
      if (chip !== except) setFilterChipOpen(chip, false);
    });
  }

  filterChips.forEach((chip) => {
    const toggle = chip.querySelector('.filter-chip-toggle');
    const dropdown = chip.querySelector('.filter-chip-dropdown');
    const sheetTitle = document.createElement('div');
    sheetTitle.className = 'filter-chip-sheet-title';
    sheetTitle.textContent = chip.dataset.filterName;
    dropdown.prepend(sheetTitle);
    toggle.addEventListener('click', () => {
      const open = toggle.getAttribute('aria-expanded') !== 'true';
      closeFilterChips(chip);
      setFilterChipOpen(chip, open);
    });
    chip.querySelector('.filter-chip-clear').addEventListener('click', () => {
      chip.querySelectorAll('input[type="checkbox"]').forEach((input) => { input.checked = false; });
      filterState[chip.dataset.filterKey].clear();
      updateFilterChip(chip);
      applyFilters();
    });
    chip.querySelectorAll('input[type="checkbox"]').forEach((input) => {
      input.addEventListener('change', () => {
        const selected = filterState[chip.dataset.filterKey];
        if (input.checked) {
          selected.add(input.value);
        } else {
          selected.delete(input.value);
        }
        updateFilterChip(chip);
        applyFilters();
      });
    });
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-filter-chip]')) closeFilterChips();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const openChip = filterChips.find((chip) => chip.querySelector('.filter-chip-toggle').getAttribute('aria-expanded') === 'true');
    if (!openChip) return;
    setFilterChipOpen(openChip, false);
    openChip.querySelector('.filter-chip-toggle').focus();
  });
}

const subcategoryPage = document.querySelector('.page-subcategory');

if (subcategoryPage) {
  const filterChips = [...document.querySelectorAll('[data-filter-chip]')];
  const rows = [...document.querySelectorAll('[data-model-row]')];
  const resultMeta = document.querySelector('#model-filter-meta');
  const emptyState = document.querySelector('#model-filter-empty');
  const wavelengthForm = document.querySelector('#wavelength-form');
  const wavelengthInput = document.querySelector('#wavelength-value');
  const wavelengthFeedback = document.querySelector('#wavelength-feedback');
  const filterState = { diameter: new Set(), material: new Set() };
  const filterNouns = { diameter: ['диаметр', 'диаметра', 'диаметров'], material: ['материал', 'материала', 'материалов'] };
  let wavelength = null;

  function applyModelFilters() {
    let visibleCount = 0;
    rows.forEach((row) => {
      const matchesDiameter = filterState.diameter.size === 0 || filterState.diameter.has(row.dataset.diameter);
      const matchesMaterial = filterState.material.size === 0 || filterState.material.has(row.dataset.material);
      const matchesWavelength = wavelength === null || (Number(row.dataset.waveMin) <= wavelength && Number(row.dataset.waveMax) >= wavelength);
      const visible = matchesDiameter && matchesMaterial && matchesWavelength;
      row.hidden = !visible;
      if (visible) visibleCount += 1;
    });
    document.querySelectorAll('.series-group').forEach((group) => {
      group.hidden = ![...group.querySelectorAll('[data-model-row]')].some((row) => !row.hidden);
    });
    resultMeta.textContent = `Показано моделей: ${visibleCount}`;
    emptyState.hidden = visibleCount !== 0;
  }

  initFilterChips(filterChips, filterState, filterNouns, applyModelFilters);

  wavelengthForm.addEventListener('submit', (event) => {
    event.preventDefault();
    wavelength = Number(wavelengthInput.value) || null;
    wavelengthFeedback.textContent = wavelength
      ? `Показаны покрытия для длины волны ${wavelength} нм.`
      : 'Укажите рабочую длину волны в нанометрах.';
    applyModelFilters();
  });

}

document.querySelectorAll('.parameter-filters[data-multiple]').forEach((group) => {
  group.addEventListener('click', (event) => {
    const chip = event.target.closest('.parameter-filter');
    if (!chip || !group.contains(chip) || chip.querySelector('input')) return;
    chip.setAttribute('aria-pressed', String(chip.getAttribute('aria-pressed') !== 'true'));
    group.dispatchEvent(new CustomEvent('filterschange'));
  });
});

document.querySelectorAll('.subscribe-form[action="/local/ajax/subscribe.php"]').forEach((form) => {
  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    const feedback = form.parentElement.querySelector('.subscribe-feedback');
    const button = form.querySelector('[type="submit"]');
    button.disabled = true;
    try {
      const body = new URLSearchParams(new FormData(form));
      body.set('sessid', window.lbtechSessid);
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', Accept: 'application/json' },
        body
      });
      const result = await response.json();
      if (!response.ok || !result.success) throw new Error(result.error || 'Не удалось сохранить подписку');
      feedback.textContent = result.message;
      form.reset();
    } catch (error) {
      feedback.textContent = error.message || 'Не удалось сохранить подписку. Попробуйте позже.';
    } finally {
      button.disabled = false;
    }
  });
});

const knowledgeRubricPage = document.querySelector('.page-knowledge-rubric');

if (knowledgeRubricPage) {
  const filterButtons = [...document.querySelectorAll('[data-article-filter]')];
  const articles = [...document.querySelectorAll('[data-article-item]')];
  const resultMeta = document.querySelector('#article-filter-meta');
  const pagination = document.querySelector('.pagination');
  const pageSize = 3;
  let activeTopic = 'all';
  let activePage = 1;

  function renderArticles() {
    const visible = articles.filter((article) => activeTopic === 'all' || article.dataset.topic === activeTopic);
    const pageCount = Math.max(1, Math.ceil(visible.length / pageSize));
    activePage = Math.min(activePage, pageCount);
    const from = (activePage - 1) * pageSize;
    const to = Math.min(from + pageSize, visible.length);
    articles.forEach((article) => { article.hidden = true; });
    visible.slice(from, to).forEach((article) => { article.hidden = false; });
    resultMeta.textContent = pageCount > 1
      ? `Показано ${from + 1}–${to} из ${visible.length}`
      : `Показано материалов: ${visible.length}`;
    pagination.hidden = pageCount <= 1;
    if (pagination.hidden) {
      pagination.innerHTML = '';
      return;
    }
    const arrow = (page, label, icon, disabled) => `<button class="pagination-button pagination-arrow" type="button" data-page="${page}" aria-label="${label}"${disabled ? ' disabled' : ''}><svg viewBox="0 0 24 24" aria-hidden="true"><path d="${icon}"/></svg></button>`;
    pagination.innerHTML = [
      arrow(activePage - 1, 'Предыдущая страница', 'm14 6-6 6 6 6', activePage === 1),
      ...Array.from({ length: pageCount }, (_, index) => index + 1).map((page) => `<button class="pagination-button" type="button" data-page="${page}"${page === activePage ? ' aria-current="page"' : ''}>${page}</button>`),
      arrow(activePage + 1, 'Следующая страница', 'm10 6 6 6-6 6', activePage === pageCount)
    ].join('');
  }

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeTopic = button.dataset.articleFilter;
      activePage = 1;
      filterButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
      renderArticles();
    });
  });

  pagination.addEventListener('click', (event) => {
    const button = event.target.closest('[data-page]');
    if (!button || button.disabled) return;
    activePage = Number(button.dataset.page);
    renderArticles();
  });

  renderArticles();
}

const articleToc = document.querySelector('.article-toc');

if (articleToc) {
  const tocLinks = [...articleToc.querySelectorAll('a[href^="#"]')];
  const tocSections = tocLinks.map((link) => document.querySelector(link.getAttribute('href'))).filter(Boolean);

  if (tocSections.length) {
    let tocTicking = false;
    let activeTocLink = null;
    let tocIndicator = null;
    let tocIndicatorFrame = 0;
    let tocIndicatorTimer = 0;
    const reducedTocMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function tocPosition(link) {
      const container = articleToc.getBoundingClientRect();
      const rect = link.getBoundingClientRect();
      return { x: rect.left - container.left + 8, y: rect.top - container.top + 8 };
    }

    function stopTocAnimation() {
      cancelAnimationFrame(tocIndicatorFrame);
      clearTimeout(tocIndicatorTimer);
      tocIndicator?.remove();
      tocIndicator = null;
      articleToc.classList.remove('is-animating');
    }

    function animateTocIndicator(fromLink, toLink) {
      stopTocAnimation();
      if (!fromLink || fromLink === toLink || reducedTocMotion.matches) return;
      const from = tocPosition(fromLink);
      const to = tocPosition(toLink);
      if (from.x === to.x && from.y === to.y) return;
      tocIndicator = document.createElement('span');
      tocIndicator.className = 'article-toc-indicator';
      tocIndicator.setAttribute('aria-hidden', 'true');
      tocIndicator.style.transform = `translate(${from.x}px, ${from.y}px)`;
      articleToc.appendChild(tocIndicator);
      articleToc.classList.add('is-animating');
      void tocIndicator.offsetWidth;
      tocIndicatorFrame = requestAnimationFrame(() => {
        tocIndicator.style.transform = `translate(${to.x}px, ${to.y}px)`;
        tocIndicatorTimer = setTimeout(stopTocAnimation, 420);
      });
    }

    function updateActiveTocLink() {
      const offset = 128 + 120 + 32;
      let activeIndex = 0;
      tocSections.forEach((section, index) => {
        if (section.getBoundingClientRect().top <= offset) activeIndex = index;
      });
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
        activeIndex = tocSections.length - 1;
      }
      const nextTocLink = tocLinks[activeIndex];
      tocLinks.forEach((link, index) => {
        if (index === activeIndex) link.setAttribute('aria-current', 'location');
        else link.removeAttribute('aria-current');
      });
      animateTocIndicator(activeTocLink, nextTocLink);
      activeTocLink = nextTocLink;
    }

    window.addEventListener('resize', stopTocAnimation);

    document.addEventListener('scroll', () => {
      if (tocTicking) return;
      tocTicking = true;
      requestAnimationFrame(() => {
        updateActiveTocLink();
        tocTicking = false;
      });
    }, { passive: true });

    updateActiveTocLink();
  }
}

document.querySelectorAll('.qty-step').forEach((button) => {
  button.addEventListener('click', () => {
    const input = button.parentElement.querySelector('.model-quantity');
    if (!input) return;
    const min = Number(input.min) || 1;
    const max = Number(input.max) || 99;
    const next = Math.min(max, Math.max(min, (Number(input.value) || min) + Number(button.dataset.step)));
    if (next === Number(input.value)) return;
    input.value = next;
    input.dispatchEvent(new Event('change', { bubbles: true }));
  });
});

document.querySelectorAll('.models-table-wrap, .analog-table-wrap').forEach((wrap) => {
  function updateScrollFades() {
    const max = wrap.scrollWidth - wrap.clientWidth;
    wrap.classList.toggle('fade-left', wrap.scrollLeft > 4);
    wrap.classList.toggle('fade-right', max > 4 && wrap.scrollLeft < max - 4);
  }

  wrap.addEventListener('scroll', updateScrollFades, { passive: true });
  window.addEventListener('resize', updateScrollFades);
  updateScrollFades();
});

const faqPage = document.querySelector('.page-faq');

if (faqPage) {
  const input = document.querySelector('#faq-search-input');
  const topicButtons = [...document.querySelectorAll('[data-faq-topic]')];
  const items = [...document.querySelectorAll('[data-faq-item]')];
  const empty = document.querySelector('#faq-empty');
  const meta = document.querySelector('#faq-result-meta');
  let topic = 'all';

  function filterFaq() {
    const query = input.value.trim().toLowerCase();
    let visibleCount = 0;
    items.forEach((item) => {
      const matchesTopic = topic === 'all' || item.dataset.topic === topic;
      const matchesQuery = !query || item.textContent.toLowerCase().includes(query);
      item.hidden = !(matchesTopic && matchesQuery);
      if (!item.hidden) visibleCount += 1;
    });
    empty.hidden = visibleCount !== 0;
    meta.textContent = `Показано вопросов: ${visibleCount}`;
  }

  input.addEventListener('input', filterFaq);
  document.querySelector('#faq-search-form').addEventListener('submit', (event) => {
    event.preventDefault();
    filterFaq();
  });
  topicButtons.forEach((button) => button.addEventListener('click', () => {
    topic = button.dataset.faqTopic;
    topicButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
    filterFaq();
  }));
}

const copyRequisites = document.querySelector('#copy-requisites');

if (copyRequisites) {
  copyRequisites.addEventListener('click', async () => {
    const text = [...document.querySelectorAll('.requisites-table tr')].map((row) => row.textContent.trim().replace(/\s+/g, ' ')).join('\n');
    try {
      await navigator.clipboard.writeText(text);
      document.querySelector('#requisites-feedback').textContent = 'Реквизиты скопированы.';
    } catch {
      document.querySelector('#requisites-feedback').textContent = 'Выделите и скопируйте реквизиты из таблицы.';
    }
  });
}

document.querySelectorAll('form[data-demo-form]').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    const feedback = form.querySelector('.form-feedback');
    feedback.textContent = 'Демо: форма заполнена. Данные не отправляются — для этого нужен серверный обработчик.';
    feedback.classList.add('is-visible');
  });
});

const searchPage = document.querySelector('.page-search');

if (searchPage) {
  const tabs = [...document.querySelectorAll('[data-search-tab]')];
  const panels = [...document.querySelectorAll('[data-search-panel]')];
  const products = [...document.querySelectorAll('[data-search-product]')];
  const filterChips = [...document.querySelectorAll('[data-filter-chip]')];
  const filterState = { direction: new Set(), stock: new Set(), diameter: new Set() };
  const filterNouns = {
    direction: ['направление', 'направления', 'направлений'],
    stock: ['статус', 'статуса', 'статусов'],
    diameter: ['диаметр', 'диаметра', 'диаметров']
  };
  const query = new URLSearchParams(location.search).get('q') || '';
  const queryNode = document.querySelector('#search-query');
  if (queryNode) queryNode.textContent = query;
  document.querySelector('.catalog-search-form input').value = query;

  function activateSearchTab(name, focus = false) {
    tabs.forEach((tab) => {
      const selected = tab.dataset.searchTab === name;
      tab.setAttribute('aria-selected', String(selected));
      tab.tabIndex = selected ? 0 : -1;
      if (selected && focus) tab.focus();
    });
    panels.forEach((panel) => { panel.hidden = panel.dataset.searchPanel !== name; });
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateSearchTab(tab.dataset.searchTab));
    tab.addEventListener('keydown', (event) => {
      let next;
      if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
      if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
      if (next === undefined) return;
      event.preventDefault();
      activateSearchTab(tabs[next].dataset.searchTab, true);
    });
  });

  function applySearchFilters() {
    let visibleCount = 0;
    products.forEach((product) => {
      const visible = Object.entries(filterState).every(([key, selected]) => selected.size === 0 || selected.has(product.dataset[key]));
      product.hidden = !visible;
      if (visible) visibleCount += 1;
    });
    document.querySelector('#search-filter-meta').textContent = `Показано товаров: ${visibleCount}`;
    document.querySelector('#search-empty').hidden = visibleCount !== 0;
  }

  initFilterChips(filterChips, filterState, filterNouns, applySearchFilters);
}

const notFoundProductPage = document.querySelector('.page-not-found-product');

if (notFoundProductPage) {
  const query = new URLSearchParams(location.search).get('q');
  if (query) {
    document.querySelector('#request-source').hidden = false;
    document.querySelector('[data-request-query]').textContent = query;
    document.querySelector('[data-source-query]').value = query;
    document.querySelector('textarea[name="articles"]').value = query;
  }

  const scenarioButtons = [...document.querySelectorAll('[data-request-scenario]')];
  const scenarioPanels = [...document.querySelectorAll('[data-scenario-panel]')];
  scenarioButtons.forEach((button) => {
    button.addEventListener('click', () => {
      scenarioButtons.forEach((item) => item.setAttribute('aria-selected', String(item === button)));
      scenarioPanels.forEach((panel) => { panel.hidden = panel.dataset.scenarioPanel !== button.dataset.requestScenario; });
      document.querySelector('[data-scenario-value]').value = button.dataset.requestScenario;
    });
  });
}

const cartPage = document.querySelector('.page-cart');

if (cartPage && !cartPage.classList.contains('page-cart-server')) {
  const items = [...document.querySelectorAll('[data-cart-item]')];
  const kit = document.querySelector('[data-cart-kit]');
  const checkboxes = [...document.querySelectorAll('.cart-page-grid .cart-select:not(#cart-select-all)')];

  function updateCartSummary() {
    const activeItems = items.filter((item) => !item.hidden);
    const positions = activeItems.length;
    const quantity = activeItems.reduce((sum, item) => sum + (Number(item.querySelector('[data-cart-quantity]').value) || 0), 0);
    const kits = kit && !kit.hidden ? Number(kit.querySelector('[data-cart-quantity]').value) || 0 : 0;
    document.querySelector('#summary-positions').textContent = positions;
    document.querySelector('#summary-quantity').textContent = quantity;
    document.querySelector('#summary-kits').textContent = kits;
    const cartCount = document.querySelector('.cart-count');
    cartCount.textContent = quantity + kits;
    document.querySelector('.cart-link').setAttribute('aria-label', `Корзина, товаров: ${quantity + kits}`);
    const empty = positions === 0 && kits === 0;
    document.querySelector('.cart-page-grid').classList.toggle('is-empty', empty);
    document.querySelector('#cart-empty').hidden = !empty;
    document.querySelector('#cart-empty-directions').hidden = !empty;
  }

  document.querySelectorAll('[data-cart-quantity]').forEach((input) => input.addEventListener('change', updateCartSummary));
  const selectAll = document.querySelector('#cart-select-all');
  const selectionActions = document.querySelector('.cart-selection-actions');
  const addListOpenBtn = document.querySelector('#add-list-open');

  function updateSelectionState() {
    const visible = checkboxes.filter((input) => !input.closest('[data-cart-item], [data-cart-kit]').hidden);
    const checked = visible.filter((input) => input.checked);
    selectionActions.hidden = checked.length === 0;
    addListOpenBtn.hidden = checked.length > 0;
    selectAll.checked = visible.length > 0 && checked.length === visible.length;
    selectAll.indeterminate = checked.length > 0 && checked.length < visible.length;
  }

  selectAll.addEventListener('change', () => {
    checkboxes.forEach((input) => {
      if (!input.closest('[data-cart-item], [data-cart-kit]').hidden) input.checked = selectAll.checked;
    });
    updateSelectionState();
  });
  checkboxes.forEach((input) => input.addEventListener('change', updateSelectionState));
  document.querySelector('#cart-delete').addEventListener('click', () => {
    checkboxes.forEach((input) => {
      if (input.checked) {
        input.checked = false;
        input.closest('[data-cart-item], [data-cart-kit]').hidden = true;
      }
    });
    updateCartSummary();
    updateSelectionState();
  });
  updateSelectionState();
  document.querySelectorAll('.cart-table th:first-child, .cart-table td:first-child').forEach((cell) => {
    const input = cell.querySelector('.cart-select');
    if (!input) return;
    cell.addEventListener('click', (event) => {
      if (event.target === input) return;
      event.stopPropagation();
      input.checked = !input.checked;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
  document.querySelector('#engineer-add').addEventListener('click', () => {
    const text = document.querySelector('textarea[name="engineer-item"]').value.trim();
    document.querySelector('#engineer-feedback').textContent = text
      ? 'Текст добавлен в заявку. Демо: данные не отправляются и сохраняются только на странице.'
      : 'Сначала опишите, что нужно найти.';
  });
  document.querySelector('#get-kp').addEventListener('click', () => {
    document.querySelector('#summary-feedback').textContent = 'Демо: файл PDF не сформирован. Данные не отправляются.';
  });
  document.querySelector('#cart-print').addEventListener('click', () => window.print());
  const kitToggle = document.querySelector('.cart-kit-toggle');
  const kitRows = [...document.querySelectorAll('.cart-kit-item')];

  function setKitOpen(open) {
    kitToggle.setAttribute('aria-expanded', String(open));
    kitRows.forEach((row) => { row.hidden = !open; });
  }

  kitToggle.addEventListener('click', () => setKitOpen(kitToggle.getAttribute('aria-expanded') !== 'true'));
  kitToggle.closest('tr').addEventListener('click', (event) => {
    if (event.target.closest('button, input')) return;
    setKitOpen(kitToggle.getAttribute('aria-expanded') !== 'true');
  });
  function setupModal(modal, triggers) {
    let lastTrigger = null;

    function setOpen(open) {
      modal.hidden = !open;
      document.body.style.overflow = open ? 'hidden' : '';
      if (open) {
        modal.querySelector('.modal-close').focus();
      } else if (lastTrigger) {
        lastTrigger.focus();
        lastTrigger = null;
      }
    }

    triggers.forEach((trigger) => trigger.addEventListener('click', () => {
      lastTrigger = trigger;
      setOpen(true);
    }));
    modal.addEventListener('click', (event) => {
      if (event.target.closest('[data-modal-close]')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !modal.hidden) setOpen(false);
    });
  }

  setupModal(document.querySelector('#add-list-modal'), [...document.querySelectorAll('[data-add-list-open]')]);
  setupModal(document.querySelector('#engineer-modal'), [...document.querySelectorAll('[data-engineer-open]')]);
  document.querySelector('#share-cart').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(location.href);
      document.querySelector('#share-feedback').textContent = 'Ссылка на демо-корзину скопирована.';
    } catch {
      document.querySelector('#share-feedback').textContent = 'Скопируйте ссылку из адресной строки браузера.';
    }
  });
  updateCartSummary();
}

const checkoutPage = document.querySelector('.page-checkout');

if (checkoutPage && !checkoutPage.classList.contains('page-checkout-server')) {
  const buyerTypes = [...document.querySelectorAll('input[name="buyer-type"]')];
  const organizationFields = document.querySelector('#organization-fields');
  const companyInput = organizationFields.querySelector('input[name="company"]');
  buyerTypes.forEach((input) => input.addEventListener('change', () => {
    const organization = input.value === 'organization' && input.checked;
    if (!input.checked) return;
    organizationFields.hidden = !organization;
    companyInput.required = organization;
  }));

  const innInput = document.querySelector('input[name="inn"]');
  innInput.addEventListener('input', () => {
    const digits = innInput.value.replace(/\D/g, '').slice(0, 12);
    if (innInput.value !== digits) innInput.value = digits;
    document.querySelector('#inn-feedback').textContent = digits.length === 10 || digits.length === 12
      ? 'Демо: реквизиты будут подставлены после подключения справочника организаций.'
      : '';
  });
}

document.querySelectorAll('[data-dropdown-select]').forEach((select) => {
  const toggle = select.querySelector('.filter-chip-toggle');
  const label = select.querySelector('.filter-chip-label');
  const dropdown = select.querySelector('.filter-chip-dropdown');

  function setOpen(open) {
    toggle.setAttribute('aria-expanded', String(open));
    dropdown.hidden = !open;
  }

  toggle.addEventListener('click', () => {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });

  select.querySelectorAll('input[type="radio"]').forEach((input) => {
    input.addEventListener('change', () => {
      label.textContent = input.closest('.filter-chip-option').querySelector('span').textContent;
      setOpen(false);
      toggle.focus();
    });
  });

  document.addEventListener('click', (event) => {
    if (!event.target.closest('[data-dropdown-select]')) setOpen(false);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape' || toggle.getAttribute('aria-expanded') !== 'true') return;
    setOpen(false);
    toggle.focus();
  });
});

document.querySelectorAll('.parameter-filters[role="tablist"]').forEach((tabList) => {
  const indicator = document.createElement('span');
  indicator.className = 'tab-indicator';
  indicator.setAttribute('aria-hidden', 'true');
  tabList.appendChild(indicator);

  const activeButton = () => tabList.querySelector('.parameter-filter[aria-selected="true"], .parameter-filter[aria-pressed="true"]');

  function placeIndicator(animate) {
    const button = activeButton();
    indicator.classList.toggle('is-hidden', !button);
    if (!button) return;
    if (!animate) indicator.style.transition = 'none';
    indicator.style.transform = `translateX(${button.offsetLeft}px)`;
    indicator.style.width = `${button.offsetWidth}px`;
    if (!animate) {
      indicator.getBoundingClientRect();
      indicator.style.transition = '';
    }
  }

  placeIndicator(false);

  new MutationObserver(() => placeIndicator(true)).observe(tabList, {
    attributes: true,
    attributeFilter: ['aria-selected', 'aria-pressed'],
    subtree: true,
  });

  window.addEventListener('resize', () => placeIndicator(false));

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => placeIndicator(false));
  }
});
