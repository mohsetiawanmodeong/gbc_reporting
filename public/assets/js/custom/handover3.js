$(document).ready(function() {
    $('#handoverTable').DataTable({
        order: [[4, 'desc']],
        "pageLength": 10, // default jumlah baris 
        "lengthMenu": [ [10, 25, 50, 100, -1], [10, 25, 50, 100, "All"] ]
    });

    $('#addEditReportModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var no_panel = button.data('no_panel');
        var task_description = button.data('task_description');
        var schedule_plan = button.data('schedule_plan');
        var location = button.data('location');
        var urgently = button.data('urgently');

        var modal = $(this);
        if (id) {
            modal.find('.modal-title').text('Edit Report');
            modal.find('#report_id').val(id);

            modal.find('#no_panel').val(no_panel);
            modal.find('#task_description').val(task_description);
            modal.find('#schedule_plan').val(schedule_plan);
            modal.find('#location').val(location);
            modal.find('#no_panel').val(no_panel);
            modal.find('#urgently').val(urgently);
        } else {
            modal.find('.modal-title').text('Add New Report');

            modal.find('#no_panel').val('');
            modal.find('#task_description').val('');
            modal.find('#schedule_plan').val('');
            modal.find('#location').val('');
            modal.find('#urgently').val('');
        }
    });
});

$('#exportBtn').on('click', function(e) {
    e.preventDefault();
    var toCrewVal = $('#to_crew').val();

    if (!toCrewVal) {
        alert('Please select crew first!');
        $('#to_crew').focus(); // arahkan fokus ke select setelah alert
        return;
    }

    var url = '?to_crew=' + toCrewVal;
    window.location.href = url;
});

$(document).on('click', '.btn-add', function () {

  // Map data ke field modal kamu
      $('#report_id').val('');
});