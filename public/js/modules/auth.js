// Module: auth (login page helpers)
(function(){
  document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('togglePassword');
    const input = document.getElementById('password');
    const icon = document.getElementById('iconPassword');
    if(toggle && input && icon) {
      const show = () => { input.type = 'text'; icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); };
      const hide = () => { input.type = 'password'; icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); };
      toggle.addEventListener('mousedown', show);
      toggle.addEventListener('touchstart', show);
      toggle.addEventListener('mouseup', hide);
      toggle.addEventListener('mouseleave', hide);
      toggle.addEventListener('touchend', hide);
      toggle.addEventListener('touchcancel', hide);
    }

    // Animate loginErrorAlert fadeout if exists
    const loginAlert = document.getElementById('loginErrorAlert');
    if(loginAlert) {
      setTimeout(function() {
        loginAlert.classList.add('animate__fadeOutUp');
        setTimeout(() => loginAlert.style.display = 'none', 800);
      }, 2200);
    }
  });
})();
