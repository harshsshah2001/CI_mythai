<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

        <?php if (has_permission('permission.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Permission</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('permissions/save') ?>" id="permissionForm">
                                <div class="col-md-5">
                                    <label class="form-label">Permission Key</label>
                                    <input type="text" name="key" class="form-control" placeholder="e.g., agent.create">
                                </div>

                                <div class="col-md-5">
                                    <label class="form-label">Description</label>
                                    <input type="text" name="description" class="form-control" placeholder="Short description">
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">Save Permission</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (has_permission('permission.view')): ?>    
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Permission List</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Key</th>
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

<!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editPermissionForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPermissionModalLabel">Edit Permission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" id="edit_permission_id">

                    <div class="mb-3">
                        <label class="form-label">Permission Key</label>
                        <input type="text" class="form-control" name="key" id="edit_key" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <input type="text" class="form-control" name="description" id="edit_description" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Permission</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    // Add New Permission
    $('#permissionForm').validate({
        rules: {
            key: { required: true },
            description: { required: true }
        },
        messages: {
            key: "Permission key is required",
            description: "Description is required"
        },
        submitHandler: function (form) {
            Swal.fire({
                title: 'Saving...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'permissions/save',
                type: 'POST',
                data: $(form).serialize(),
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        Swal.fire('Success', res.message, 'success');
                        form.reset();
                        $('#permissionForm').validate().resetForm();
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

    // Load Permissions Table
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']], 
        ajax: {
            url: base_url + 'permissions/get_permission_data',
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'key' },
            { data: 'description' },
            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    let html = '<div class="d-flex align-items-center gap-2">';

                    <?php if (has_permission('permission.edit')): ?>
                        html += `<i class="fas fa-file-pen text-info edit-permission" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
                    <?php endif; ?>

                    <?php if (has_permission('permission.delete')): ?>
                        html += `<i class="fas fa-trash-alt text-danger delete-permission" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>`;
                    <?php endif; ?>

                    html += '</div>';
                    return html;
                }
            }
        ]
    });

    // Edit Permission
    $(document).on('click', '.edit-permission', function () {
        const id = $(this).data('id');

        $.ajax({
            url: base_url + 'permissions/get_permission',
            type: 'POST',
            data: { id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    $('#edit_permission_id').val(res.data.id);
                    $('#edit_key').val(res.data.key);
                    $('#edit_description').val(res.data.description);

                    $('#editPermissionModal').modal('show');
                } else {
                    toastr.error('Permission not found');
                }
            },
            error: function () {
                toastr.error('Error loading permission data.');
            }
        });
    });

    // Update Permission
    $('#editPermissionForm').validate({
        rules: {
            key: { required: true },
            description: { required: true }
        },
        messages: {
            key: "Permission key is required",
            description: "Description is required"
        },
        submitHandler: function (form) {
            Swal.fire({
                title: 'Updating Permission...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'permissions/update',
                type: 'POST',
                data: $(form).serialize(),
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#editPermissionModal').modal('hide');
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong.');
                }
            });
        }
    });

    // Delete Permission
    $(document).on('click', '.delete-permission', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This permission will be deleted!",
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
                    url: base_url + 'permissions/delete',
                    type: 'POST',
                    data: { id },
                    dataType: 'json',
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
                        toastr.error('Error deleting permission.');
                    }
                });
            }
        });
    });

});
</script>
