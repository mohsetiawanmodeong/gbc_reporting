$(document).ready(function() {
    $('#machinesTable').DataTable({
        lengthMenu: [ [5, 10, 20, 50, 100], [5, 10, 20, 50, 100] ],
        pageLength: 5 // default
    });

    $('#addEditMachinesModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var type = button.data('type');
        var sn = button.data('sn');
        var model = button.data('model');
        var number = button.data('number');

        var modal = $(this);
        if (id) {
            modal.find('.modal-title').text('Edit Locations');
            modal.find('#machine_id').val(id);
            modal.find('#machine_type').val(type);
            modal.find('#machine_sn').val(sn);
            modal.find('#machine_model').val(model);
            modal.find('#machine_number').val(number);
        } else {
            modal.find('.modal-title').text('Add New Locations');
            modal.find('#machine_id').val('');
            modal.find('#machine_type').val('');
            modal.find('#machine_sn').val('');
            modal.find('#machine_model').val('');
            modal.find('#machine_number').val('');
        }
    });
});