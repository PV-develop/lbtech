(function () {
  'use strict';

  if (!window.BX || !BX.Sale || !BX.Sale.OrderAjaxComponent) {
    return;
  }

  var component = BX.Sale.OrderAjaxComponent;

  function propertyLabel(property) {
    return property.getName().replace(/^\*\s*/, '').trim();
  }

  function syncSelect(select, value) {
    select.value = value;
    BX.fireEvent(select, 'change');
  }

  function makeSegmentedControl(row, property, select) {
    var group = BX.create('div', {props: {className: 'parameter-filters'}});
    select.querySelectorAll('option').forEach(function (option) {
      var input = BX.create('input', {
        attrs: {type: 'radio', name: 'checkout_' + property.getSettings().CODE, value: option.value}
      });
      input.checked = option.selected;
      BX.bind(input, 'change', function () {
        syncSelect(select, option.value);
      });
      group.appendChild(BX.create('label', {
        props: {className: 'parameter-filter'},
        children: [input, document.createTextNode(option.textContent)]
      }));
    });
    select.style.display = 'none';
    select.parentNode.appendChild(group);
  }

  function makeDeliveryControl(row, property, select) {
    var options = select.querySelectorAll('option');
    var selected = select.options[select.selectedIndex];
    var dropdown = BX.create('div', {props: {className: 'filter-chip-dropdown'}, attrs: {hidden: 'hidden'}});

    options.forEach(function (option) {
      var input = BX.create('input', {
        attrs: {type: 'radio', name: 'checkout_' + property.getSettings().CODE, value: option.value}
      });
      input.checked = option.selected;
      dropdown.appendChild(BX.create('label', {
        props: {className: 'filter-chip-option'},
        children: [input, BX.create('span', {text: option.textContent})]
      }));
    });

    var chip = BX.create('div', {
      props: {className: 'filter-chip request-topic'},
      attrs: {role: 'group', 'aria-label': propertyLabel(property), 'data-checkout-dropdown': ''},
      children: [
        BX.create('button', {
          props: {className: 'filter-chip-toggle', type: 'button'},
          attrs: {'aria-expanded': 'false'},
          children: [
            BX.create('span', {props: {className: 'filter-chip-label'}, text: selected ? selected.textContent : ''}),
            BX.create('div', {
              html: '<svg class="filter-chip-chevron" viewBox="0 0 12 12" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5"/></svg>'
            }).firstChild
          ]
        }),
        dropdown
      ]
    });

    var toggle = chip.querySelector('.filter-chip-toggle');
    BX.bind(toggle, 'click', function (event) {
      var open = toggle.getAttribute('aria-expanded') !== 'true';
      toggle.setAttribute('aria-expanded', String(open));
      dropdown.hidden = !open;
      return BX.PreventDefault(event);
    });
    dropdown.querySelectorAll('input[type="radio"]').forEach(function (input) {
      BX.bind(input, 'change', function () {
        chip.querySelector('.filter-chip-label').textContent = input.nextSibling.textContent;
        toggle.setAttribute('aria-expanded', 'false');
        dropdown.hidden = true;
        syncSelect(select, input.value);
      });
    });

    select.style.display = 'none';
    select.parentNode.appendChild(chip);
  }

  function makeUploadControl(row, property, label) {
    var container = row.querySelector('.soa-property-container');
    var input = container && container.querySelector('input[type="file"]');
    if (!container || !input) {
      return;
    }
    var hiddenValue = input.previousSibling;

    input.id = 'soa-property-' + property.getId();
    input.setAttribute('accept', '.xls,.xlsx,.pdf');
    var upload = BX.create('label', {
      props: {className: 'upload-zone'},
      attrs: {for: input.id},
      html: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/></svg><span><strong></strong><span>.xls / .xlsx / .pdf</span></span>'
    });
    upload.querySelector('strong').textContent = label;
    if (hiddenValue && hiddenValue.type === 'hidden') {
      upload.appendChild(hiddenValue);
      upload.appendChild(input);
    } else {
      upload.insertBefore(input, upload.firstChild);
    }
    container.appendChild(upload);
    container.querySelectorAll('input[type="button"]').forEach(function (button) {
      BX.remove(button);
    });
  }

  function makeCheckboxControl(row, property, label) {
    var container = row.querySelector('.soa-property-container');
    var checkbox = container && container.querySelector('input[type="checkbox"]');
    if (!container || !checkbox) {
      return;
    }

    var text = property.getSettings().CODE === 'CONSENT'
      ? 'Согласен на обработку персональных данных и условия <a href="/offer/">оферты</a> и <a href="/privacy/">политики конфиденциальности</a>'
      : BX.util.htmlspecialchars(label);
    var consent = BX.create('label', {props: {className: 'consent-field'}});
    consent.appendChild(checkbox);
    consent.appendChild(BX.create('span', {html: text}));
    container.appendChild(consent);
    checkbox.id = 'soa-property-' + property.getId();
    checkbox.setAttribute('aria-label', label);
  }

  function makeTextControl(row, property, label) {
    var container = row.querySelector('.soa-property-container');
    var input = container && container.querySelector('input[type="text"], textarea');
    if (!container || !input) {
      return;
    }

    var isTextarea = input.tagName === 'TEXTAREA';
    var field = BX.create('label', {
      props: {className: isTextarea ? 'form-textarea-label' : ''},
      attrs: {for: 'soa-property-' + property.getId()}
    });
    field.appendChild(input);
    field.appendChild(BX.create('span', {text: label}));
    container.appendChild(field);
  }

  function renderProperty(context, property, parent) {
    context.getPropertyRowNode(property, parent, false);
    var row = parent.lastElementChild;
    if (!row) {
      return;
    }

    var settings = property.getSettings();
    var label = propertyLabel(property);
    var nativeLabel = row.querySelector('.bx-soa-custom-label');
    var input = row.querySelector('input[type="text"], textarea, select');

    row.classList.add('checkout-field', 'checkout-field-' + settings.CODE.toLowerCase());

    if (input) {
      input.setAttribute('placeholder', ' ');
      input.setAttribute('aria-label', label);
    }
    if (settings.CODE === 'PHONE' && input) {
      input.setAttribute('autocomplete', 'tel');
      input.setAttribute('inputmode', 'tel');
    }
    if (settings.CODE === 'EMAIL' && input) {
      input.setAttribute('autocomplete', 'email');
      input.setAttribute('inputmode', 'email');
    }
    if (settings.CODE === 'FIO' && input) {
      input.setAttribute('autocomplete', 'name');
    }
    if (settings.CODE === 'INN' && input) {
      input.setAttribute('inputmode', 'numeric');
      input.setAttribute('minlength', '10');
      input.setAttribute('maxlength', '12');
    }

    if (property.getType() === 'STRING') {
      makeTextControl(row, property, label);
    } else if (property.getType() === 'ENUM') {
      var select = row.querySelector('select');
      if (select && settings.CODE === 'PROCUREMENT') {
        makeSegmentedControl(row, property, select);
      } else if (select && settings.CODE === 'DELIVERY_METHOD') {
        makeDeliveryControl(row, property, select);
      }
    } else if (property.getType() === 'Y/N') {
      makeCheckboxControl(row, property, label);
    } else if (property.getType() === 'FILE') {
      makeUploadControl(row, property, label);
    }

    if (nativeLabel) {
      BX.remove(nativeLabel);
    }
  }

  component.changeVisibleSection = function (section) {
    var content = section.querySelector('.bx-soa-section-content');
    if (content) {
      content.style.display = '';
    }
  };

  component.getBlockFooter = function () {};
  component.editFadePropsContent = function () {};
  component.editFadeRegionContent = function () {};

  component.editPropsBlock = function () {
    if (!this.propsBlockNode || !this.propsHiddenBlockNode || !this.result.ORDER_PROP) {
      return;
    }
    this.editActivePropsBlock(true);
    this.initialized.props = true;
  };

  component.editPropsItems = function (propsNode) {
    if (!this.result.ORDER_PROP || !this.propertyCollection) {
      return;
    }

    BX.removeClass(propsNode, 'row');
    BX.addClass(propsNode, 'checkout-property-groups');

    var groupIterator = this.propertyCollection.getGroupIterator();
    var group;
    while (group = groupIterator()) {
      var groupName = group.getName();
      var groupNode = BX.create('section', {
        props: {className: 'checkout-section checkout-property-group'},
        children: [
          BX.create('h2', {text: groupName === 'Организация' ? 'Организация по ИНН' : groupName})
        ]
      });
      var hasFieldGrid = groupName === 'Организация' || groupName === 'Контактное лицо' || groupName === 'Получение';
      var fieldsNode = hasFieldGrid ? BX.create('div', {props: {className: 'form-fields'}}) : groupNode;
      var propsIterator = group.getIterator();
      var property;
      while (property = propsIterator()) {
        if (
          this.deliveryLocationInfo.loc == property.getId()
          || this.deliveryLocationInfo.zip == property.getId()
          || this.deliveryLocationInfo.city == property.getId()
        ) {
          continue;
        }
        renderProperty(this, property, fieldsNode);
      }
      if (hasFieldGrid) {
        groupNode.appendChild(fieldsNode);
      }
      propsNode.appendChild(groupNode);
    }
  };

  component.lbtechEnhanceRegion = function () {
    var block = this.regionBlockNode && this.regionBlockNode.querySelector('.bx-soa-section-content');
    if (!block || block.querySelector('.parameter-filters')) {
      return;
    }
    var radios = block.querySelectorAll('.radio-inline');
    if (!radios.length) {
      return;
    }
    var filters = BX.create('div', {props: {className: 'parameter-filters'}});
    radios[0].parentNode.insertBefore(filters, radios[0]);
    radios.forEach(function (radio) {
      var label = radio.querySelector('label');
      if (label) {
        BX.addClass(label, 'parameter-filter');
      }
      filters.appendChild(radio);
    });
  };

  var editActiveRegionBlock = component.editActiveRegionBlock;
  component.editActiveRegionBlock = function () {
    editActiveRegionBlock.apply(this, arguments);
    this.lbtechEnhanceRegion();
  };

  var editTotalBlock = component.editTotalBlock;
  component.editTotalBlock = function () {
    editTotalBlock.apply(this, arguments);
    var button = this.totalInfoBlockNode && this.totalInfoBlockNode.querySelector('.btn-order-save');
    if (button) {
      BX.removeClass(button, 'btn btn-default btn-lg');
      BX.addClass(button, 'button button-primary');
    }
  };

  document.addEventListener('click', function (event) {
    document.querySelectorAll('[data-checkout-dropdown]').forEach(function (chip) {
      if (!chip.contains(event.target)) {
        chip.querySelector('.filter-chip-toggle').setAttribute('aria-expanded', 'false');
        chip.querySelector('.filter-chip-dropdown').hidden = true;
      }
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') {
      return;
    }
    document.querySelectorAll('[data-checkout-dropdown]').forEach(function (chip) {
      var toggle = chip.querySelector('.filter-chip-toggle');
      if (toggle.getAttribute('aria-expanded') === 'true') {
        toggle.setAttribute('aria-expanded', 'false');
        chip.querySelector('.filter-chip-dropdown').hidden = true;
        toggle.focus();
      }
    });
  });

  var clickOrderSaveAction = component.clickOrderSaveAction;
  component.clickOrderSaveAction = function (event) {
    var inn = this.propsBlockNode.querySelector('.checkout-field-inn input');
    if (inn && inn.value && !/^(\d{10}|\d{12})$/.test(inn.value)) {
      this.showError(this.propsBlockNode, ['ИНН должен содержать 10 или 12 цифр']);
      this.animateScrollTo(inn, 300, 50);
      inn.focus();
      return BX.PreventDefault(event);
    }
    return clickOrderSaveAction.call(this, event);
  };
})();
