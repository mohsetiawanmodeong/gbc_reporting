$(document).ready(function(){
let table = $('#equipmentStatusTable').DataTable({
        processing: true,
        serverSide: true, 
        ajax: {
        url: BASE_URL + 'machines/server', 
        type: 'POST', 
        error: function (xhr, status, err) {
            console.error('DT AJAX error:', status, err);
            console.error('Response:', xhr.responseText);
            alert('Failed to load data. Check console/network logs.');
            }

        },
        columns: [
        { data: 'created_at' },
        { data: 'equipment_no' },
        { data: 'hmu' },
        { data: 'condition' },
        { data: 'location' },
        { data: 'shift' },
        {
                data: 'id_equipment',      // pastikan server mengirim field ini
                title: 'Actions',
                render: function (data, type, row, meta) {
                const id = data;
                // Bangun HTML tombol (sesuaikan URL endpoint kamu)
                return `
                    <button type="button" class="btn btn-sm btn-warning btn-edit" 
                    data-id="${id}" 
                    data-bs-toggle="modal" data-bs-target="#EditESModal">Edit/View
                    </button>
                    <a href="`+BASE_URL+`machines/equipment_status?action=delete&id=${id}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure? Want to delete data')">Delete</a>
                `;
                }
            }

        ],
        lengthMenu: [ [7, 14, 21, 28, 70], [7, 14, 21, 28, 70] ],
        pageLength: 7,
        order: [[0, 'desc']]

    });
});


const BASE_EMP_URL = BASE_URL+'machines/id/';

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
  $('#data_id').val(id);

  // disable input saat loading
  const $inputs = $([
    '#data_edit_name','#data_edit_equipment_no','#data_edit_hmu','#data_edit_condition','#data_edit_location','#data_edit_shift'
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
      $('#data_id').val(d.id ?? id);
      $('#data_edit_date').val(d.date ?? date);
      $('#data_edit_equipment').val(d.equipment_no ?? '');
      $('#data_edit_hmu').val(d.hmu ?? '');
      $('#data_edit_condition').val(d.condition ?? '');
      $('#data_edit_location').val(d.location ?? '');
      $('#data_edit_shift').val(d.shift ?? '');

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

// 
$(document).on('click', '.btn-add', function () {
  // Map data ke field modal kamu
      $('#data_id').val('');
      $('#data_date').val(formatted);
      $('#data_equipment').val('');
      $('#data_hmu').val( '');
      $('#data_condition').val('');
      $('#data_location').val('');
      $('#data_shift').val('');
});

$('#exportBtn').on('click', function(e) {
    e.preventDefault();
    var url = '?action=export';
    window.location.href = url;
});
 