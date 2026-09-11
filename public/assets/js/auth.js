document.addEventListener('DOMContentLoaded', function () {

  // ---------- Password show/hide toggle ----------
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-toggle-password');
      var input = document.getElementById(targetId);
      if (!input) return;
      var isPassword = input.getAttribute('type') === 'password';
      input.setAttribute('type', isPassword ? 'text' : 'password');
      btn.innerHTML = isPassword ? eyeOffIcon() : eyeIcon();
    });
  });

  function eyeIcon() {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
  }
  function eyeOffIcon() {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.6 21.6 0 0 1 5.06-6.06M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.6 21.6 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';
  }

  // ---------- Role select cards (register) ----------
  document.querySelectorAll('.role-option input[type="radio"]').forEach(function (radio) {
    radio.addEventListener('change', function () {
      document.querySelectorAll('.role-option').forEach(function (opt) {
        opt.classList.remove('active');
      });
      if (radio.checked) {
        radio.closest('.role-option').classList.add('active');
      }
    });
  });

  // ---------- User dropdown menu ----------
  var userMenu = document.getElementById('userMenu');
  var userMenuTrigger = document.getElementById('userMenuTrigger');
  if (userMenu && userMenuTrigger) {
    userMenuTrigger.addEventListener('click', function (e) {
      e.stopPropagation();
      userMenu.classList.toggle('open');
    });
    document.addEventListener('click', function (e) {
      if (!userMenu.contains(e.target)) {
        userMenu.classList.remove('open');
      }
    });
  }

  // ---------- Mobile hamburger (app topbar) ----------
  var appHamburger = document.getElementById('appHamburger');
  if (appHamburger) {
    appHamburger.addEventListener('click', function () {
      appHamburger.classList.toggle('active');
    });
  }

  // ---------- Avatar upload preview + auto submit ----------
  var avatarInput = document.getElementById('avatarInput');
  if (avatarInput) {
    avatarInput.addEventListener('change', function () {
      if (avatarInput.files && avatarInput.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
          document.querySelectorAll('.js-avatar-preview').forEach(function (el) {
            el.innerHTML = '<img src="' + e.target.result + '" alt="avatar preview">';
          });
        };
        reader.readAsDataURL(avatarInput.files[0]);
        var form = avatarInput.closest('form');
        if (form) form.submit();
      }
    });
  }

  // ---------- Auto dismiss flash alert ----------
  var flashAlert = document.getElementById('flashAlert');
  if (flashAlert) {
    setTimeout(function () {
      flashAlert.style.transition = 'opacity 0.4s ease';
      flashAlert.style.opacity = '0';
      setTimeout(function () { flashAlert.remove(); }, 400);
    }, 4500);
  }

});
