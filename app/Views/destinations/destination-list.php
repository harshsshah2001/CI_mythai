<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

        <?php if (has_permission('destination.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Destination</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('destinations/save') ?>" id="destinationForm">
                                <div class="col-md-3">
                                    <label class="form-label">Destination Name</label>
                                    <input type="text" name="destination_name" class="form-control" placeholder="Enter destination name">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Select Parent</label>
                                    <select name="parent_id" class="js-states form-control select2" tabindex="-1" id="parentDropdown"  style="display: none; width: 100%"></select>

                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save Destination</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
            
        <?php if (has_permission('destination.view')): ?>
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Destination List</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Destination Name</th>
                                        <th>Parent</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        </div>
    </div>
</div>


<!-- Edit Destination Modal -->
<div class="modal fade" id="editDestinationModal" tabindex="-1" aria-labelledby="editDestinationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editDestinationForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editDestinationModalLabel">Edit Destination</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label">Destination Name</label>
                        <input type="text" name="destination_name" id="edit_destination_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Parent</label>
                        <select name="parent_id" id="edit_parent_id" class="form-select select2">
                            <!-- populated via JS -->
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>




<script>
$(document).ready(function () {

    const base_url = "<?= base_url() ?>";

    function loadParentOptions() {
        $.get('<?= base_url("destinations/options") ?>', function (res) {
            $('#parentDropdown').html(res.html);
        });
    }

    loadParentOptions(); // Initial load



    // jQuery Validation + AJAX
    $('#destinationForm').validate({
        rules: {
            destination_name: { required: true }
        },
        messages: {
            destination_name: "Please enter a destination name"
        },
        submitHandler: function (form) {
            const formData = $(form).serialize();

            $.ajax({
                url: base_url + 'destinations/save',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function () {
                    Swal.fire({
                        title: 'Saving...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        form.reset();
                        loadParentOptions(); // Refresh dropdown
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message || 'Failed to save destination.');
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong. Please try again.');
                }
            });
        }
    });


    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']],
        ajax: {
            url: "<?= base_url('destinations/get_destinations_data') ?>",
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'name' },
            { data: 'parent' },
            {
                data: 'id',
                orderable: false,
                render: function (id, type, row) {
                    let buttons = '<div class="d-flex align-items-center gap-2">';

                    <?php if (has_permission('destination.edit')): ?>
                        buttons += `<i class="fas fa-pen text-info edit-destination" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
                    <?php endif; ?>

                    <?php if (has_permission('destination.delete')): ?>
                        buttons += `<i class="fas fa-trash text-danger delete-destination" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>`;
                    <?php endif; ?>

                    buttons += '</div>';
                    return buttons;
                }
            }
        ]
    });

    $(document).on('click', '.delete-destination', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This destination will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('<?= base_url("destinations/delete") ?>', { id }, function (res) {
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        loadParentOptions(); // Refresh dropdown
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                }, 'json');
            }
        });
    });

    $(document).on('change', '.destination-status-toggle', function () {
        const id = $(this).data('id');
        const status = $(this).is(':checked') ? 1 : 0;

        $.post('<?= base_url("destinations/update_status") ?>', { id, status }, function (res) {
            if (res.status === 'success') {
                loadParentOptions(); // Refresh dropdown
                toastr.success(res.message);
            } else {
                toastr.error(res.message);
            }
        }, 'json');
    });


    $(document).on('click', '.edit-destination', function () {
    const id = $(this).data('id');

    // Show modal immediately (optional)
    $('#editDestinationModal').modal('show');

    $.post('<?= base_url('destinations/get_destination') ?>', { id }, function (res) {
        if (res.status === 'success') {
            const d = res.data;
            $('#edit_id').val(d.id);
            $('#edit_destination_name').val(d.name);

            // Load parent dropdown
            $.get('<?= base_url("destinations/options") ?>', function (dropdown) {
                $('#edit_parent_id').html(dropdown.html);

                // Destroy if already initialized (clean init)
                if ($('#edit_parent_id').hasClass('select2-hidden-accessible')) {
                    $('#edit_parent_id').select2('destroy');
                }

                // Re-initialize select2
                $('#edit_parent_id').select2({
                    dropdownParent: $('#editDestinationModal'),
                    width: '100%'
                });

                // ⚠️ Set selected value AFTER init
                setTimeout(() => {
                    $('#edit_parent_id').val(d.parent_id).trigger('change');
                }, 50);
            });

        } else {
            toastr.error('Failed to load destination data');
        }
    }, 'json');
});


    $('#editDestinationForm').validate({
        rules: {
            destination_name: { required: true }
        },
        submitHandler: function (form) {
            const formData = $(form).serialize();

            $.ajax({
                url: "<?= base_url('destinations/update') ?>",
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function () {
                    Swal.fire({
                        title: 'Updating...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#editDestinationModal').modal('hide');
                        $('#datatable1').DataTable().ajax.reload(null, false);
                        loadParentOptions(); // in case structure changed
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Update failed, try again.');
                }
            });
        }
    });




});

</script>