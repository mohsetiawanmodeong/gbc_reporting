/*!
 * Start Bootstrap - Simple Sidebar (https://startbootstrap.com/template/simple-sidebar)
 * Copyright 2013-2021 Start Bootstrap
 * Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-simple-sidebar/blob/master/LICENSE)
 */

window.addEventListener('DOMContentLoaded', event => {
    // Toggle the side navigation
    const sidebarToggle = document.body.querySelector('#sidebarToggle');
    if (sidebarToggle) {
        // Uncomment Below to persist sidebar toggle between refreshes
        // if (localStorage.getItem('sb|sidebar-toggle') === 'true') {
        //     document.body.classList.toggle('sb-sidenav-toggled');
        // }
        sidebarToggle.addEventListener('click', event => {
            event.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
            localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
        });
    }

});

$(document).ready(function() {
  // Saat modal ditampilkan, apply Select2 ke semua select di dalamnya
  $('.modal').on('shown.bs.modal', function () {
    $(this).find('select').select2({
      dropdownParent: $(this),       // penting agar dropdown muncul di atas modal
      placeholder: 'Select options...',
      allowClear: true,
      width: '100%'
    });
  });

  // Auto fokus ke search box setiap kali Select2 dibuka
  $(document).on('select2:open', () => {
    document.querySelector('.select2-search__field').focus();
  });
});