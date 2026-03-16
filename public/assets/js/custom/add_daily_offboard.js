$(document).ready(function() {
    let table = $('#reportTable').DataTable({ 
        processing: true,
        serverSide: true,
        ajax: {
            url: BASE_URL + 'reports/server2',
            type: 'POST',
            data: function(d) {
                d.start_date = $('#start_date').val();
                d.shift      = $('#shift').val();
            }, 
            error: function (xhr, status, err) {
                console.error('DT AJAX error:', status, err);
                console.error('Response:', xhr.responseText);
                alert('Failed to load data. Check console/network logs.');
            }
        }, 
        columns: [
            { 
                data: null,
                title: 'No',
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1; 
                } 
            },
            { data: 'start' },
            { 
                data: 'job_description',
                render: function(data, type, row) {
                    if (data) {
                        // ubah newline (\n) jadi <br>
                        return data.replace(/\n/g, "<br>");
                    }
                    return '';
                }
            },

            { data: 'location' },
            { 
                data: 'duration',
                render: function(data, type, row){
                    let totalSeconds = parseInt(data, 10);
                    let hours = Math.floor(totalSeconds / 3600);
                    let minutes = Math.floor((totalSeconds % 3600) / 60);
                    return hours.toString().padStart(2, '0') + ':' + minutes.toString().padStart(2, '0');
                }
            },
            { data: 'crew' },
            {
                data: 'id_report',
                title: 'Actions',
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    const id = data;
                    return `
                        <button type="button" class="btn btn-sm btn-warning btn-edit" 
                            data-id="${id}" 
                            data-bs-toggle="modal" data-bs-target="#addEditReportModal">Edit/View
                        </button>
                        <button type="button" class="btn btn-sm btn-success btn-copy" 
                            data-id="${id}" 
                            data-bs-toggle="modal" data-bs-target="#addEditReportModal">Copy
                        </button>
                        <a href="${BASE_URL}reports/add_daily_offboard?action=delete&id=${id}" 
                            class="btn btn-sm btn-danger" 
                            onclick="return confirm('Are you sure? Want to delete data')">Delete</a>
                    `;
                }
            }
        ],
        order: [[0, 'desc']],
        "pageLength": 10, // default jumlah baris 
        "lengthMenu": [ [10, 25, 50, 100, -1], [10, 25, 50, 100, "All"] ]
    });

    $('#start_date, #shift').on('change', function() {
        console.log('Reload triggered');
        table.ajax.reload();
    });
});


const reportStart = document.getElementById("report_start"); 
const reportFinish = document.getElementById("report_finish");
const reportDuration = document.getElementById("report_duration");

// helper format untuk datetime-local
function formatDateLocal(date) {
  const pad = (n) => n.toString().padStart(2, "0");
  return `${date.getFullYear()}-${pad(date.getMonth()+1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
}

// hitung durasi (menit)
function updateDuration() {
  if (reportStart.value && reportFinish.value) {
    const start = new Date(reportStart.value);
    const finish = new Date(reportFinish.value);
    const diffMinutes = Math.round((finish - start) / 60000);
    reportDuration.value = diffMinutes;
  }
}

// jika start berubah
reportStart.addEventListener("change", function () {
  const startTime = new Date(reportStart.value);
  const finishTime = new Date(startTime.getTime() + 30 * 60000); // +30 menit
  reportFinish.value = formatDateLocal(finishTime);
  updateDuration();
});

// jika finish berubah
reportFinish.addEventListener("change", function () {
  updateDuration();
});

  // Data kalimat yang ingin disalin
  const textDCC = "PM Panel Command\nCheck Actual Condition Light Curtain At North And South (Found Good)\nCheck Actual Condition Lanyard At North And South (Found Good)\nCheck Actual Condition WAP At North And South (Found Good)\nCheck Actual Condition WAP At Grizzly (Found Good)\nCheck Antenna And Directions At Grizzly To North And South (Found Good)\nTest Signal Strength WAP From South To North (Found Good)\nCheck Strobe Light South And North (Found Good)\nCheck BCP South And North (Found Good)";

  const textDCF = "PM Panel Fleet\nTest Ping Bridges (Found Good)\nCheck Actual CAP North And South (Found Good)\nCheck Actual Antenna CAP North And South (Found Good)\nCheck Actual CAP Grizzly (Found Good)\nCheck Antenna And Directions At Grizzly To North And South (Found Good)\nTest Signal Strength CAP From South To North (Found Good)\nTest Ranging Bridges To Other Bridges (Found Good)\nCheck All Bridges (Found Good)";

  // Fungsi untuk menyalin teks dan mengisi textarea
  function copyText(text) {
    // Isi textarea
    document.getElementById("report_job_description").value = text;

    // Salin ke clipboard
    navigator.clipboard.writeText(text).then(() => {
      console.log("Teks berhasil disalin:", text);
    }).catch(err => {
      console.error("Gagal menyalin teks:", err);
    });
  }

  // Event listener untuk tombol
  document.getElementById("copy_dcc").addEventListener("click", () => {
    copyText(textDCC);
  }); 

  document.getElementById("copy_dcf").addEventListener("click", () => {
    copyText(textDCF);
  });

  document.getElementById("copy_dcc2").addEventListener("click", () => {
    copyText(textDCC + "\n \n \n" + textDCF);
  });

const BASE_EMP_URL = BASE_URL+'reports/id2/';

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
  $('#report_id').val(id);

  // disable input saat loading
  const $inputs = $([
    '#report_id', '#report_date','#report_id_machine','#report_smu','#report_id_location',
    '#report_job_description','#report_job_status','#report_challenge','#report_challenge','#report_start','#report_finish',
    '#report_duration','#report_crew',
    '#report_id_technician1',
    '#report_id_technician2',
    '#report_id_technician3',
    '#report_id_technician4',
    '#report_id_technician5',
    '#report_id_technician6',
    '#report_id_technician7'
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
      $('#report_id').val(d.id ?? id);
      $('#report_date').val(d.date ?? '');
      $('#report_id_machine').val(d.id_machine ?? '');
      $('#report_smu').val(d.smu ?? '');
      $('#report_id_location').val(d.id_location ?? '');
      $('#report_job_description').val(d.job_description ?? ''); 
      $('#report_job_status').val(d.job_status ?? ''); 
      $('#report_challenge').val(d.challenge ?? '');
      $('#report_start').val(d.start ?? '');
      $('#report_finish').val(d.finish ?? '');
      $('#report_duration').val(d.duration/60 ?? '');
      $('#report_crew').val(d.crew ?? '');
      $('#report_id_technician1').val(d.technician1 ?? '');
      $('#report_id_technician2').val(d.technician2 ?? '');
      $('#report_id_technician3').val(d.technician3 ?? '');
      $('#report_id_technician4').val(d.technician4 ?? '');
      $('#report_id_technician5').val(d.technician5 ?? '');
      $('#report_id_technician6').val(d.technician6 ?? '');
      $('#report_id_technician7').val(d.technician7 ?? '');

      // Enable kembali input
      $inputs.prop('disabled', false);
      if ($label.length) $label.text('Edit Report');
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

function get_data2(id) {
  if (!id) { alert('ID tidak ditemukan'); return; }

  const $form = $('#editForm'); // ganti jika ID form berbeda
  if ($form.length) $form[0].reset();

  // set hidden id lebih dulu
  $('#report_id').val(id);

  // disable input saat loading
  const $inputs = $([
    '#report_id', '#report_date','#report_id_machine','#report_smu','#report_id_location',
    '#report_job_description','#report_job_status','#report_challenge','#report_start','#report_finish',
    '#report_duration','#report_crew',
    '#report_id_technician1',
    '#report_id_technician2',
    '#report_id_technician3',
    '#report_id_technician4',
    '#report_id_technician5',
    '#report_id_technician6',
    '#report_id_technician7'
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
      $('#report_id').val('');
      $('#report_date').val(d.date ?? '');
      $('#report_id_machine').val(d.id_machine ?? '');
      $('#report_smu').val(d.smu ?? '');
      $('#report_id_location').val(d.id_location ?? '');
      $('#report_job_description').val(d.job_description ?? ''); 
      $('#report_job_status').val(d.job_status ?? ''); 
      $('#report_challenge').val(d.challenge ?? '');
      $('#report_start').val(d.start ?? '');
      $('#report_finish').val(d.finish ?? '');
      $('#report_duration').val(d.duration/60 ?? '');
      $('#report_crew').val(d.crew ?? '');
      $('#report_id_technician1').val(d.technician1 ?? '');
      $('#report_id_technician2').val(d.technician2 ?? '');
      $('#report_id_technician3').val(d.technician3 ?? '');
      $('#report_id_technician4').val(d.technician4 ?? '');
      $('#report_id_technician5').val(d.technician5 ?? '');
      $('#report_id_technician6').val(d.technician6 ?? '');
      $('#report_id_technician7').val(d.technician7 ?? '');

      // Enable kembali input
      $inputs.prop('disabled', false);
      if ($label.length) $label.text('Edit Report');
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

$(document).on('click', '.btn-copy', function () {
  const id = $(this).data('id');
  get_data2(id);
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
      $('#report_id').val('');
      $('#report_date').val(formatted);
      $('#report_id_machine').val('');
      $('#report_smu').val('');
      $('#report_id_location').val('');
      $('#report_job_description').val('');
      $('#report_job_status').val(2);
      $('#report_challenge').val('');
      $('#report_start').val('');
      $('#report_finish').val('');
      $('#report_duration').val('');
      $('#report_id_technician1').val('');
      $('#report_id_technician2').val('');
      $('#report_id_technician3').val('');
      $('#report_id_technician4').val('');
      $('#report_id_technician5').val('');
      $('#report_id_technician6').val('');
      $('#report_id_technician7').val('');
});

$('#exportBtn').on('click', function(e) {
    e.preventDefault();
    var url = '?start_date=' + $('#start_date').val() +
              '&shift=' + $('#shift').val()
    window.location.href = url;
});