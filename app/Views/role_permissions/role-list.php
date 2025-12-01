<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

        <?php if (has_permission('role.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Role</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('roles/save') ?>" id="roleForm">
                                <div class="col-md-3">
                                    <label class="form-label">Role Name</label>
                                    <input type="text" name="role_name" class="form-control" placeholder="Enter role name">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">description</label>
                                    <input type="text" name="description" class="form-control" placeholder="Enter description" >
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save Role</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
            
        <?php if (has_permission('role.view')): ?>
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Role List</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Role Name</th>
                                        <th>Description</th>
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



<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editRoleForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRoleModalLabel">Edit Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" id="edit_role_id">

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Role Name</label>
                            <input type="text" class="form-control" name="role_name" id="edit_role_name" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="description" id="edit_description" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Role</button>
                </div>
            </div>
        </form>
    </div>
</div>



<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    $('#roleForm').validate({
        rules: {
            role_name: { required: true }
        },
        messages: {
            role_name: "Please enter role name"
        },
        errorClass: 'text-danger',
        errorElement: 'div',

        submitHandler: function (form) {
            Swal.fire({
                title: 'Saving...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'roles/save',
                type: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        Swal.fire('Success', res.message, 'success');
                        form.reset();
                        $('#roleForm').validate().resetForm();
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                },
                error: function () {
                    Swal.close();
                    Swal.fire('Oops!', 'Something went wrong.', 'error');
                }
            });
        }
    });

    function validateFieldUniqueness(fieldName) {
        const input = $(`[name="${fieldName}"]`);
        const value = input.val().trim();

        if (!value) return;

        $.post(base_url + 'roles/check-unique', {
            type: fieldName,
            value: value
        }, function (res) {
            const parent = input.closest('.form-group, .col-md-6, .col-md-4');
            parent.find('.unique-error').remove();

            if (res.status === 'taken') {
                input.addClass('is-invalid');
                input.after(`<div class="text-danger unique-error">${fieldName.replace('_', ' ')} already exists</div>`);
                $('#roleForm button[type="submit"]').prop('disabled', true);
            } else {
                input.removeClass('is-invalid');
                parent.find('.unique-error').remove();
                // Check if other fields are clean
                const otherInvalids = $('.unique-error').length;
                $('#roleForm button[type="submit"]').prop('disabled', otherInvalids > 0);
            }
        }, 'json');
    }

    // Trigger on blur
    ['name'].forEach(field => {
        $(`[name="${field}"]`).on('blur', function () {
            validateFieldUniqueness(field);
        });
    });


  
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']], 
        ajax: {
            url: "<?= base_url('roles/get_role_data') ?>",
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'name' },
            { data: 'description' },
            {
                data: 'id',
                orderable: false,
                render: function (id, type, row) {
                    const checked = row.status == 1 ? 'checked' : '';
                    let html = `<div class="d-flex align-items-center gap-2">`;

                    html += `<div class="form-check form-switch m-0">
                                <input class="form-check-input role-status-toggle"
                                    type="checkbox"
                                    data-id="${id}"
                                    ${checked}
                                    title="Toggle Status">
                            </div>`;

                    <?php if (has_permission('role.edit')): ?>
                        html += `<i class="fas fa-file-pen text-info edit-role" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
                    <?php endif; ?>

                    <?php if (has_permission('role.delete')): ?>
                        html += `<i class="fas fa-trash-alt text-danger delete-role" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>`;
                    <?php endif; ?>

                    html += '</div>';
                    return html;
                }
            }




        ]
    });


    $(document).on('click', '.delete-role', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This role will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {

                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "<?= base_url('roles/delete') ?>",
                    type: "POST",
                    data: { id },
                    dataType: "json",
                    success: function (res) {
                        Swal.close();

                        if (res.status === 'success') {
                            toastr.success(res.message);
                            $('#datatable1').DataTable().ajax.reload(null, false);
                        } else {
                            toastr.error(res.message);
                        }
                    },
                    error: function () {
                        Swal.close();
                        toastr.error('Something went wrong. Please try again.');
                    }
                });
            }
        });
    });


    $(document).on('click', '.edit-role', function () {
        const id = $(this).data('id');

        $.ajax({
            url: '<?= base_url('roles/get_role') ?>',
            type: 'POST',
            data: { id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    const a = res.data;

                    $('#edit_role_id').val(a.id);
                    $('#edit_role_name').val(a.name);
                    $('#edit_description').val(a.description);

                    $('#editRoleModal').modal('show');
                } else {
                    toastr.error('Role not found');
                }
            },
            error: function () {
                toastr.error('Error loading role data.');
            }
        });
    });

    $('#editRoleForm').validate({
        rules: {
            role_name: { required: true },
        },
        messages: {
            role_name: "Role name is required"
        },
        submitHandler: function (form) {
            // SweetAlert loader
            Swal.fire({
                title: 'Updating Role...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            // Submit via AJAX
            $.ajax({
                url: '<?= base_url('roles/update') ?>',
                type: 'POST',
                data: $(form).serialize(),
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#editRoleModal').modal('hide');
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong. Please try again.');
                }
            });
        }
    });


    $(document).on('change', '.role-status-toggle', function () {
        const id = $(this).data('id');
        const newStatus = $(this).is(':checked') ? 1 : 0;

        Swal.fire({
            title: 'Updating status...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });

        $.post('<?= base_url('roles/update_status') ?>', {
            id: id,
            status: newStatus
        }, function (res) {
            Swal.close();
            if (res.status === 'success') {
                toastr.success(res.message);
            } else {
                toastr.error(res.message || 'Failed to update status');
            }
        }, 'json').fail(function () {
            Swal.close();
            toastr.error('Error updating status');
        });
    });









});
</script>
