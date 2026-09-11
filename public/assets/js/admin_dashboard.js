document.addEventListener('DOMContentLoaded', function () {
  // ---- Sidebar toggle (mobile) ----
  var burger   = document.querySelector('[data-sidebar-open]');
  var closeBtn = document.querySelector('[data-sidebar-close]');
  var sidebar  = document.querySelector('.dash-sidebar');
  var overlay  = document.querySelector('.dash-overlay');

  function openSidebar() {
    if (sidebar) sidebar.classList.add('open');
    if (overlay) overlay.classList.add('show');
  }
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('show');
  }
  if (burger) burger.addEventListener('click', openSidebar);
  if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
  if (overlay) overlay.addEventListener('click', closeSidebar);

  // ---- User dropdown ----
  var userTrigger = document.querySelector('[data-user-menu]');
  var userMenu = document.querySelector('.user-dropdown');
  if (userTrigger && userMenu) {
    userTrigger.addEventListener('click', function (e) {
      e.stopPropagation();
      userMenu.classList.toggle('open');
    });
    document.addEventListener('click', function () {
      userMenu.classList.remove('open');
    });
  }

  // ---- Auto dismiss alerts ----
  document.querySelectorAll('.dash-alert').forEach(function (el) {
    var closeBtn = el.querySelector('button');
    if (closeBtn) closeBtn.addEventListener('click', function () { el.remove(); });
    setTimeout(function () { el.style.transition = 'opacity .4s'; el.style.opacity = '0'; setTimeout(function(){ el.remove(); }, 400); }, 6000);
  });

  // ---- Generic confirm modal ----
  // Usage: <button data-confirm-target="#modal-id">...</button>
  document.querySelectorAll('[data-confirm-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.querySelector(btn.getAttribute('data-confirm-target'));
      if (target) target.classList.add('open');
    });
  });
  document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      btn.closest('.dash-modal-overlay').classList.remove('open');
    });
  });

  // ---- Online/offline status toggle (tukang) ----
  var statusToggle = document.querySelector('[data-status-toggle]');
  if (statusToggle) {
    statusToggle.addEventListener('change', function () {
      statusToggle.closest('form').submit();
    });
  }

  // ---- Filter pills auto-submit ----
  document.querySelectorAll('[data-filter-pill]').forEach(function (pill) {
    pill.addEventListener('click', function (e) {
      e.preventDefault();
      window.location.href = pill.getAttribute('href');
    });
  });

  // ---- Multi-photo upload preview ----
  var photoInput = document.querySelector('[data-photo-input]');
  var photoPreview = document.querySelector('[data-photo-preview]');
  if (photoInput && photoPreview) {
    photoInput.addEventListener('change', function () {
      photoPreview.innerHTML = '';
      Array.from(photoInput.files).slice(0, 5).forEach(function (file) {
        var reader = new FileReader();
        reader.onload = function (e) {
          var img = document.createElement('img');
          img.src = e.target.result;
          img.style.cssText = 'width:72px;height:72px;object-fit:cover;border-radius:8px;';
          photoPreview.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  // ---- Range slider live value (progress percent) ----
  document.querySelectorAll('[data-range-output]').forEach(function (range) {
    var output = document.querySelector(range.getAttribute('data-range-output'));
    if (!output) return;
    var update = function () { output.textContent = range.value + '%'; };
    range.addEventListener('input', update);
    update();
  });

  // ---- Dynamic survey price line items ----
  var addLineBtn = document.querySelector('[data-add-price-line]');
  if (addLineBtn) {
    addLineBtn.addEventListener('click', function () {
      var wrap = document.querySelector('[data-price-lines]');
      var idx = wrap.querySelectorAll('.price-line-row').length;
      var tpl = document.querySelector('#price-line-template').innerHTML.replace(/__INDEX__/g, idx);
      var div = document.createElement('div');
      div.innerHTML = tpl;
      wrap.appendChild(div.firstElementChild);
      recalcPriceTotal();
    });
  }
  document.addEventListener('input', function (e) {
    if (e.target.matches('[data-price-qty], [data-price-amount]')) recalcPriceTotal();
  });
  document.addEventListener('click', function (e) {
    if (e.target.matches('[data-remove-price-line]')) {
      e.target.closest('.price-line-row').remove();
      recalcPriceTotal();
    }
  });
  function recalcPriceTotal() {
    var rows = document.querySelectorAll('.price-line-row');
    var total = 0;
    rows.forEach(function (row) {
      var qty = parseFloat(row.querySelector('[data-price-qty]')?.value || 0);
      var amount = parseFloat(row.querySelector('[data-price-amount]')?.value || 0);
      total += qty * amount;
    });
    var out = document.querySelector('[data-price-total]');
    if (out) out.textContent = 'Rp ' + total.toLocaleString('id-ID');
    var hidden = document.querySelector('[data-price-total-input]');
    if (hidden) hidden.value = total;
  }
});
