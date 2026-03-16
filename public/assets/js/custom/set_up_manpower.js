const BASE_EMP_URL = BASE_URL+'reports/change_status/';

$(document).ready(function() { 
    $('select').select2({ 
        placeholder: "Select Status", 
        allowClear: true 
    }); 
});

// document.querySelectorAll('.status-select').forEach(sel => {
// sel.addEventListener('change', function () {
//         let id_employee = this.dataset.id;
//         let date = document.getElementById('date_man').value;
//         let status = this.value;

//         fetch(BASE_EMP_URL, {
//             method: "POST",
//             headers: { "Content-Type": "application/x-www-form-urlencoded" },
//             body: `id_employee=${id_employee}&date=${date}&status=${status}`
//         })
//         .then(r => r.text())
//         .then(res => console.log(res));
//     });
// });

  // Inisialisasi semua select dengan class .status-select
  $('.status-select').select2();

  // Tangkap event ketika pilihan berubah
  $('.status-select').on('change', function (e) {
      let id_employee = $(this).data('id');   // ambil data-id
      let date = $('#date').val();        // ambil value date
      let date_man = $('#date_man').val();        // ambil value date
      let status = $(this).val();             // ambil value select

      fetch(BASE_EMP_URL, {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: `id_employee=${id_employee}&date=${date}&date_man=${date_man}&status=${status}`
      })
      .then(r => r.text())
      .then(res => console.log(res));
  });

  // Atau lebih spesifik: saat item dipilih
  $('.status-select').on('select2:select', function (e) {
      let data = e.params.data;
      console.log("Selected option:", data);
  });
