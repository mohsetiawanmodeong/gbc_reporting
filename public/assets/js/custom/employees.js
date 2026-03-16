$(document).ready(function(){
let table = $('#employeesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
        url: BASE_URL + 'employees/server',
        type: 'POST',
        error: function (xhr, status, err) {
            console.error('DT AJAX error:', status, err);
            console.error('Response:', xhr.responseText);
            alert('Failed to load data. Check console/network logs.');
            }

        },
        columns: [
        { 
            data: null, // tidak ambil dari JSON 
            title: 'No', 
            orderable: false, 
            searchable: false, 
            render: function (data, type, row, meta) {
            // nomor urut = index baris + posisi halaman 
            return meta.row + meta.settings._iDisplayStart + 1; 
            } 
        },
        { data: 'name' },
        { data: 'id_ptfi' },
        { data: 'email' },
        { data: 'position', render: function (data, type, row) {
            if (data == 1) {
            return 'Technician';
            } else if (data == 2) {
            return 'Senior Technician';
            } else if (data == 3) {
            return 'Foreman';
            } else if (data == 4) {
            return 'Supervisor';
            } else if (data == 5) {
            return 'Superintendent';
            } else if (data == 6) {
            return 'Manager';
            } else if (data == 7) {
            return 'PTFI';
            } else {
            return data;
            }
        } },
        { data: 'department_name' },
        { data: 'crew', render: function (data, type, row) {
            if (data == 1) {
            return 'Crew 1';
            } else if (data == 2) {
            return 'Crew 2';
            } else if (data == 3) {
            return 'Crew 3';
            } else if (data == 4) {
            return 'Steady Day';
            } else if (data == 5) {
            return 'Steady Day Crew 1';
            } else if (data == 6) {
            return 'Steady Day Crew 2';
            } else if (data == 7) {
            return 'Steady Day Crew 3';
            } else {
            return data;
            }
        } },

        {
                data: 'id_employee',      // pastikan server mengirim field ini
                title: 'Actions',
                orderable: false,         // tidak bisa di-sort
                searchable: false,        // tidak ikut di-search global
                render: function (data, type, row, meta) {
                // 'data' = id_employee (atau id) dari server
                const id = data;

                // Bangun HTML tombol (sesuaikan URL endpoint kamu)
                return `
                    <button type="button" class="btn btn-sm btn-warning btn-edit" 
                    data-id="${id}" 
                    data-bs-toggle="modal" data-bs-target="#addEditEmployeesModal">Edit/View
                    </button>
                    <a href="`+BASE_URL+`employees?action=delete&id=${id}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete data employee')">Delete</a>
                `;
                }
            }

        ],
        lengthMenu: [ [5, 10, 20, 50, 100], [5, 10, 20, 50, 100] ],
        pageLength: 5 // default

    });
});


const BASE_EMP_URL = BASE_URL+'employees/id/';

/**
 * Bangun URL aman: /employees/id/{id}
 * - Menghindari double slash
 * - Encode id (kalau non-numeric, tetap aman)
 */
function buildEmployeeUrl(id) {
  const base = BASE_EMP_URL.replace(/\/+$/, ''); // hapus trailing slash
  return `${base}/${encodeURIComponent(id)}`;
}

/**
 * Ambil data employee by id (via endpoint REST) dan isi modal edit
 * @param {string|number} id
 */
function get_data(id) {
  if (!id) { alert('ID tidak ditemukan'); return; }

  const $form = $('#editForm'); // ganti jika ID form berbeda
  if ($form.length) $form[0].reset();

  // set hidden id lebih dulu
  $('#employee_id').val(id);

  // disable input saat loading
  const $inputs = $([
    '#employee_name','#employee_idptfi','#employee_crew','#employee_position',
    '#employee_email','#employee_phone','#employee_department','#employee_address',
    '#employee_password'
  ].join(','));
  $inputs.prop('disabled', true);

  const $label = $('#editLabel');
  if ($label.length) $label.text('Memuat data...');

  // Gunakan URL REST: /employees/id/{id}
  const url = buildEmployeeUrl(id);

  $.ajax({
    url: url,
    method: 'GET',
    dataType: 'json'
  })
  .done(function(res) {
    if (res && res.success && res.data) {
      const d = res.data;

      // Map data ke field modal kamu
      $('#employee_id').val(d.id ?? id);
      $('#employee_name').val(d.name ?? '');
      $('#employee_idptfi').val(d.id_ptfi ?? '');
      $('#employee_crew').val(d.crew ?? '');
      $('#employee_position').val(d.position ?? '');
      $('#employee_email').val(d.email ?? '');
      $('#employee_phone').val(d.phone ?? '');
      $('#employee_department').val(d.department_id ?? '');
      $('#employee_address').val(d.address ?? '');

      // Password tetap kosong saat edit
      $('#employee_password').val('');

      // Enable kembali input
      $inputs.prop('disabled', false);
      if ($label.length) $label.text('Edit Employee');
    } else {
      if ($label.length) $label.text('Gagal memuat data');
      alert(res?.message || 'Data tidak ditemukan');
    }
  })
  .fail(function(xhr, status, err) {
    if ($label.length) $label.text('Gagal memuat data');
    alert('Terjadi kesalahan saat mengambil data (status ' + xhr.status + '): ' + err);
  });
}

// Contoh pemakaian: saat tombol edit diklik
$(document).on('click', '.btn-edit', function () {
  const id = $(this).data('id');
  get_data(id);
});

// (Opsional, Bootstrap 5) Load saat modal akan tampil
$('#editModal').on('show.bs.modal', function (event) {
  const button = $(event.relatedTarget);
  const id = button?.data('id');
  if (id) get_data(id);
});


// Reset add modal
$(document).on('click', '.btn-add', function () {
  // Map data ke field modal kamu
      $('#employee_id').val('');
      $('#employee_name').val('');
      $('#employee_idptfi').val('');
      $('#employee_crew').val('');
      $('#employee_position').val('');
      $('#employee_email').val('');
      $('#employee_phone').val('');
      $('#employee_department').val('');
      $('#employee_address').val('');
      $('#employee_password').val('');
});