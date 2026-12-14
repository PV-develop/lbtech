BX.ready(() => {
  const page = document.querySelector('.page-cart-server');
  if (!page) return;

  const selectAll = document.querySelector('#cart-select-all');
  const selectionActions = document.querySelector('.cart-selection-actions');
  const openKitIds = new Set();

  function visibleCheckboxes() {
    return [...document.querySelectorAll('#basket-item-table [data-entity="basket-item"] .cart-select')].filter((input) => input.closest('tr').offsetParent !== null);
  }

  function updateSelection() {
    const checkboxes = visibleCheckboxes();
    const checked = checkboxes.filter((input) => input.checked);
    if (selectionActions) selectionActions.hidden = checked.length === 0;
    document.querySelectorAll('[data-add-list-open], [data-engineer-open]').forEach((button) => {
      button.hidden = checked.length > 0;
    });
    if (selectAll) {
      selectAll.checked = checkboxes.length > 0 && checked.length === checkboxes.length;
      selectAll.indeterminate = checked.length > 0 && checked.length < checkboxes.length;
    }
  }

  document.addEventListener('change', (event) => {
    if (!event.target.classList.contains('cart-select')) return;
    if (event.target === selectAll) {
      visibleCheckboxes().forEach((input) => { input.checked = selectAll.checked; });
    }
    updateSelection();
  });

  document.addEventListener('click', (event) => {
    if (event.target.closest('#cart-delete')) {
      visibleCheckboxes().filter((input) => input.checked).forEach((input) => {
        input.closest('[data-entity="basket-item"]').querySelector('[data-entity="basket-item-delete"]').click();
      });
      updateSelection();
    }
    const kitToggle = event.target.closest('[data-kit-toggle]');
    if (kitToggle) {
      const row = kitToggle.closest('[data-cart-kit]');
      const open = kitToggle.getAttribute('aria-expanded') !== 'true';
      kitToggle.setAttribute('aria-expanded', String(open));
      if (open) openKitIds.add(row.dataset.id);
      else openKitIds.delete(row.dataset.id);
      document.querySelectorAll(`[data-kit-parent="${row.dataset.id}"]`).forEach((component) => {
        component.hidden = !open;
      });
    }
    const kitRow = event.target.closest('tr.cart-kit-row');
    if (kitRow && !event.target.closest('a, button, input, label, select, textarea')) {
      kitRow.querySelector('[data-kit-toggle]')?.click();
    }
    if (event.target.closest('#cart-print')) window.print();
    const exportButton = event.target.closest('[data-cart-download]');
    if (exportButton) downloadCart(exportButton.dataset.cartDownload, exportButton);
    if (event.target.closest('#get-kp')) {
      downloadCart('kp', event.target.closest('#get-kp'));
    }
  });

  document.querySelector('#share-cart')?.addEventListener('click', async () => {
    const feedback = document.querySelector('#share-feedback');
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(location.href);
      } else {
        const textarea = document.createElement('textarea');
        textarea.value = location.href;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.append(textarea);
        textarea.select();
        document.execCommand('copy');
        textarea.remove();
      }
      feedback.textContent = 'Ссылка скопирована. Состав корзины доступен только в этом браузере.';
    } catch {
      feedback.textContent = 'Скопируйте ссылку из адресной строки браузера.';
    }
  });

  function setupModal(modal, triggers) {
    if (!modal) return;
    let lastTrigger = null;
    function setOpen(open) {
      modal.hidden = !open;
      document.body.style.overflow = open ? 'hidden' : '';
      if (open) modal.querySelector('.modal-close').focus();
      else if (lastTrigger) {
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

  async function postCart(body) {
    body.set('sessid', window.lbtechSessid);
    const response = await fetch('/local/ajax/basket.php', {
      method: 'POST',
      headers: { Accept: 'application/json' },
      body
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error(result.error || 'Не удалось обновить корзину');
    return result;
  }

  async function downloadCart(format, button) {
    const feedback = document.querySelector(format === 'kp' ? '#summary-feedback' : '#download-feedback');
    const selectedIds = visibleCheckboxes()
      .filter((input) => input.checked)
      .map((input) => input.closest('[data-entity="basket-item"]').dataset.id);
    if (format !== 'kp' && !selectedIds.length) {
      feedback.textContent = 'Выберите позиции для выгрузки.';
      return;
    }
    button.disabled = true;
    try {
      const body = new URLSearchParams({ format, sessid: window.lbtechSessid });
      if (format !== 'kp') selectedIds.forEach((id) => body.append('items[]', id));
      const response = await fetch('/local/ajax/basket-export.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body
      });
      if (!response.ok) {
        const result = await response.json();
        throw new Error(result.error || 'Не удалось сформировать файл');
      }
      const blob = await response.blob();
      const disposition = response.headers.get('Content-Disposition') || '';
      const filename = disposition.match(/filename="([^"]+)"/)?.[1] || `specification.${format === 'xlsx' ? 'xlsx' : 'pdf'}`;
      const url = URL.createObjectURL(blob);
      const link = document.createElement('a');
      link.href = url;
      link.download = filename;
      document.body.append(link);
      link.click();
      link.remove();
      setTimeout(() => URL.revokeObjectURL(url), 1000);
      feedback.textContent = 'Файл сформирован и скачан.';
    } catch (error) {
      feedback.textContent = error.message;
    } finally {
      button.disabled = false;
    }
  }

  const listForm = document.querySelector('#add-list-form');
  if (listForm) {
    const fileInput = listForm.querySelector('input[type="file"]');
    const fileTitle = listForm.querySelector('.upload-zone strong');
    const fileDescription = fileTitle?.nextElementSibling;
    fileInput?.addEventListener('change', () => {
      const file = fileInput.files[0];
      if (!file) return;
      fileTitle.textContent = file.name;
      fileDescription.textContent = `${(file.size / 1024 / 1024).toFixed(2)} МБ · файл выбран`;
    });
    listForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      const button = listForm.querySelector('[type="submit"]');
      const feedback = listForm.querySelector('.form-feedback');
      button.disabled = true;
      feedback.classList.remove('is-visible');
      try {
        const body = new FormData(listForm);
        body.set('action', 'import');
        const result = await postCart(body);
        setCartCount(result.quantity);
        button.textContent = `Добавлено: ${result.added}`;
        feedback.textContent = result.notFound.length
          ? `Не найдены: ${result.notFound.join(', ')}`
          : '';
        feedback.classList.add('is-visible');
        setTimeout(() => window.location.reload(), 700);
      } catch (error) {
        feedback.textContent = error.message;
        feedback.classList.add('is-visible');
        button.disabled = false;
      }
    });
  }

  const engineerForm = document.querySelector('#engineer-form');
  if (engineerForm) {
    engineerForm.addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!engineerForm.checkValidity()) {
        engineerForm.reportValidity();
        return;
      }
      const button = engineerForm.querySelector('[type="submit"]');
      const feedback = engineerForm.querySelector('#engineer-feedback');
      button.disabled = true;
      try {
        const text = engineerForm.querySelector('textarea[name="engineer-item"]').value.trim();
        const result = await postCart(new URLSearchParams({ action: 'add_custom', customText: text }));
        setCartCount(result.quantity);
        button.textContent = 'Добавлено';
        feedback.textContent = 'Позиция для инженера добавлена в заявку.';
        setTimeout(() => window.location.reload(), 700);
      } catch (error) {
        feedback.textContent = error.message;
        button.disabled = false;
      }
    });
  }

  function syncKitRows() {
    const seen = new Set();
    document.querySelectorAll('[data-kit-parent]').forEach((row) => {
      const parentId = row.dataset.kitParent;
      const key = `${parentId}:${row.dataset.kitComponent}`;
      if (!document.querySelector(`[data-cart-kit][data-id="${parentId}"]`)) {
        openKitIds.delete(parentId);
        row.remove();
      } else if (seen.has(key)) row.remove();
      else seen.add(key);
    });
    document.querySelectorAll('[data-cart-kit]').forEach((kit) => {
      const open = openKitIds.has(kit.dataset.id);
      kit.querySelector('[data-kit-toggle]')?.setAttribute('aria-expanded', String(open));
      let previous = kit;
      document.querySelectorAll(`[data-kit-parent="${kit.dataset.id}"]`).forEach((row) => {
        row.hidden = !open;
        if (row.previousElementSibling !== previous) previous.insertAdjacentElement('afterend', row);
        previous = row;
      });
    });
  }

  const list = document.querySelector('#basket-item-list');
  if (list) new MutationObserver(() => {
    updateSelection();
    syncKitRows();
  }).observe(list, { childList: true, subtree: true });

  let emptyReloadScheduled = false;
  function syncHeaderQuantity() {
    const quantity = document.querySelector('#summary-quantity');
    if (!quantity) return;
    const total = document.querySelector('[data-entity="basket-checkout-aligner"]');
    const value = Number.parseInt(total?.dataset.totalQuantity ?? quantity.textContent, 10) || 0;
    setCartCount(value);
    if (value === 0 && !document.querySelector('#basket-item-table [data-entity="basket-item"]') && !emptyReloadScheduled) {
      emptyReloadScheduled = true;
      setTimeout(() => window.location.reload(), 0);
    }
  }
  const total = document.querySelector('[data-entity="basket-total-block"]');
  if (total) new MutationObserver(syncHeaderQuantity).observe(total, { childList: true, subtree: true, characterData: true, attributes: true });
  syncHeaderQuantity();
  syncKitRows();
  updateSelection();
});
