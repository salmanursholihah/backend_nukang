document.addEventListener('DOMContentLoaded', function () {

  // ---------- Sidebar toggle (mobile) ----------
  var sidebar = document.getElementById('dashSidebar');
  var overlay = document.getElementById('dashOverlay');
  var openBtn = document.getElementById('dashSidebarToggle');
  var closeBtn = document.getElementById('dashSidebarClose');

  function openSidebar() {
    if (sidebar) sidebar.classList.add('open');
    if (overlay) overlay.classList.add('open');
  }
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
  }
  if (openBtn) openBtn.addEventListener('click', openSidebar);
  if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
  if (overlay) overlay.addEventListener('click', closeSidebar);

  // ---------- Generic modal open/close ----------
  document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-modal-open');
      var modal = document.getElementById(id);
      if (modal) modal.classList.add('open');
    });
  });
  document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var modal = btn.closest('.modal-backdrop-custom');
      if (modal) modal.classList.remove('open');
    });
  });
  document.querySelectorAll('.modal-backdrop-custom').forEach(function (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.classList.remove('open');
    });
  });

  // ---------- Filter tabs (status filter -> submit query) ----------
  document.querySelectorAll('[data-filter-tab]').forEach(function (tab) {
    tab.addEventListener('click', function (e) {
      e.preventDefault();
      var url = new URL(window.location.href);
      var param = tab.getAttribute('data-filter-param') || 'status';
      var value = tab.getAttribute('data-filter-tab');
      if (value) {
        url.searchParams.set(param, value);
      } else {
        url.searchParams.delete(param);
      }
      window.location.href = url.toString();
    });
  });

  // ---------- Confirm dialogs for destructive forms ----------
  document.querySelectorAll('[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // ---------- Auto dismiss flash alert ----------
  var flashAlert = document.getElementById('flashAlert');
  if (flashAlert) {
    setTimeout(function () {
      flashAlert.style.transition = 'opacity 0.4s ease';
      flashAlert.style.opacity = '0';
      setTimeout(function () { flashAlert.remove(); }, 400);
    }, 4500);
  }

  // ---------- File input preview (generic) ----------
  document.querySelectorAll('[data-preview-target]').forEach(function (input) {
    input.addEventListener('change', function () {
      var targetSel = input.getAttribute('data-preview-target');
      var target = document.querySelector(targetSel);
      if (!target || !input.files || !input.files.length) return;
      target.innerHTML = '';
      Array.from(input.files).slice(0, 8).forEach(function (file) {
        var reader = new FileReader();
        reader.onload = function (e) {
          var img = document.createElement('img');
          img.src = e.target.result;
          target.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  });

});