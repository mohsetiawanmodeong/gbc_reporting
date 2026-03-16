$(document).ready(function() {
    $('#departmentsTable').DataTable({
        lengthMenu: [ [5, 10, 20, 50, 100], [5, 10, 20, 50, 100] ],
        pageLength: 5 // default
    });

    $('#addEditDepartmentModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var name = button.data('name');
        var description = button.data('description');

        var modal = $(this);
        if (id) {
            modal.find('.modal-title').text('Edit Department');
            modal.find('#department_id').val(id);
            modal.find('#department_name').val(name);
            modal.find('#department_description').val(description);
        } else {
            modal.find('.modal-title').text('Add New Department');
            modal.find('#department_id').val('');
            modal.find('#department_name').val('');
            modal.find('#department_description').val('');
        }
    });
});