// Welcome page small behaviors
(function(){
  function toggleMenu() {
    var menuItems = document.getElementsByClassName('menu-item');
    for (var i = 0; i < menuItems.length; i++) {
      var menuItem = menuItems[i];
      menuItem.classList.toggle('hidden');
    }
  }
  document.addEventListener('DOMContentLoaded', function(){
    var btn = document.getElementById('menuToggle');
    if(btn) btn.addEventListener('click', toggleMenu);
  });
})();
