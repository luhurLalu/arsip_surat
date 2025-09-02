// Centralized small global scripts moved from layout/main.php
document.addEventListener('DOMContentLoaded', function () {
  // Enable Bootstrap tooltips
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function(el) {
    new bootstrap.Tooltip(el, { animation: true, html: false });
  });

  // Enable dropdown submenu for Cleanup
  var dropdownSubmenus = document.querySelectorAll('.dropdown-submenu');
  dropdownSubmenus.forEach(function (submenu) {
    submenu.addEventListener('mouseenter', function () {
      var menu = submenu.querySelector('.dropdown-menu');
      if (menu) menu.classList.add('show');
    });
    submenu.addEventListener('mouseleave', function () {
      var menu = submenu.querySelector('.dropdown-menu');
      if (menu) menu.classList.remove('show');
    });
  });
});
