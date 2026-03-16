$('select').select2();
$(document).ready(function() {
    let table = $('#reportOnboardTable').DataTable({ 
        processing: true,
        serverSide: true,
        ajax: {
            url: BASE_URL + 'reports/server_onboard',
            type: 'POST',
            data: function(d) {
                d.start_date = $('#start_date').val();
                d.end_date   = $('#end_date').val();
                d.crew       = $('#crew').val();
                d.machine    = $('#machine').val();
                d.location   = $('#location').val();
            }, 
            error: function (xhr, status, err) {
                console.error('DT AJAX error:', status, err);
                console.error('Response:', xhr.responseText);
                alert('Failed to load data. Check console/network logs.');
            }
        }, 
        columns: [
            { data: 'date' },
            { data: 'number' },
            { data: 'model' },
            { data: 'sn' },
            { data: 'smu' },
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
                data: 'job_status',
                render: function(data) {
                    if (data == 1) {
                        return '<span class="badge bg-warning text-light" style="font-size:0.7em;">Inprogress</span>';
                    }
                    if (data == 2) {
                        return '<span class="badge bg-success text-light" style="font-size:0.7em;">Complete</span>';
                    }
                    if (data == 3) {
                        return '<span class="badge bg-danger text-light" style="font-size:0.7em;">Continue</span>';
                    }
                    return '-';
                }
            },
 	    { data: 'challenge' },
            { data: 'start' },
            { data: 'finish' },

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
            { data: 'tech1_name' },
            { data: 'tech2_name' },
            { data: 'tech3_name' },
            { data: 'tech4_name' },
            { data: 'tech5_name' },
            { data: 'tech6_name' },
            { data: 'tech7_name' },
        ],
        order: [[0, 'desc']],
        "pageLength": 10, // default jumlah baris 
        "lengthMenu": [ [10, 25, 50, 100, -1], [10, 25, 50, 100, "All"] ]
    });

    $('#start_date, #end_date, #crew, #machine, #location').on('change', function() {
        console.log('Reload triggered');
        table.ajax.reload();
    });
});


function resetDates() {
    const now = new Date();
    const today = now.toISOString().split("T")[0]; // format YYYY-MM-DD

    document.getElementById("start_date").value = today;
    document.getElementById("end_date").value = today;
}

$('#resetBtn').on('click', function(e) {
        const start = document.getElementById("start_date");
        const end = document.getElementById("end_date");

        const crew = document.getElementById("crew");
        const machine = document.getElementById("machine");
        const location = document.getElementById("location");

        crew.value = "ALL";
        machine.value = "";
        location.value = "";

        resetDates();
        start.dispatchEvent(new Event("change"));
        end.dispatchEvent(new Event("change"));
        crew.dispatchEvent(new Event("change"));
        machine.dispatchEvent(new Event("change"));
        location.dispatchEvent(new Event("change"));
        
});

$('#exportBtn').on('click', function(e) {
    e.preventDefault();
    var url = BASE_URL_EXPORT+'?start_date=' + $('#start_date').val() +
                '&end_date=' + $('#end_date').val() +
                '&crew=' + $('#crew').val() +
                '&machine=' + $('#machine').val() +
                '&location=' + $('#location').val();
    window.location.href = url;
}); 