$(document).ready(function() {
    $('#locationsTable').DataTable({
        lengthMenu: [ [5, 10, 20, 50, 100], [5, 10, 20, 50, 100] ],
        pageLength: 5 // default
    });

    $('#addEditLocationsModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var id = button.data('id');
        var location = button.data('location');

        var modal = $(this);
        if (id) {
            modal.find('.modal-title').text('Edit Locations');
            modal.find('#location_id').val(id);
            modal.find('#location_name').val(location);
        } else {
            modal.find('.modal-title').text('Add New Locations');
            modal.find('#location_id').val('');
            modal.find('#location_name').val('');
        }
    });
});