<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">


        <?php if (has_permission('user.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add User</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('users/save') ?>" id="addUserForm">
                                <div class="col-md-4">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter full name">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter email">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" placeholder="Enter phone">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" placeholder="Enter password">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Select Role</label>
                                    <select name="role_id" class="form-select" required>
                                        <option value="">Select Role</option>
                                        <?php
                                        $roles = get_multiple_records('roles', ['status' => 1, 'is_deleted' => 0]);
                                        foreach ($roles as $role): ?>
                                            <option value="<?= $role->id ?>"><?= $role->name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save User</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (has_permission('user.view')): ?>
            <!-- Users Management -->
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Manage Users</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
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

<!-- Add/Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="userForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Add/Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="user_id">

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password (leave blank to keep old)</label>
                        <input type="password" class="form-control" name="password" id="password">
                    </div>

                    <div class="mb-3">
    <label class="form-label">Role</label>
    <select class="form-select" name="role_id" id="role_id" required>
        <option value="">Select Role</option>
        <?php
            $roles = get_multiple_records('roles', ['status' => 1, 'is_deleted' => 0]);
            foreach ($roles as $role):
        ?>
            <option value="<?= $role->id ?>"><?= $role->name ?></option>
        <?php endforeach; ?>
    </select>
</div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save User</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    // Load Users Table
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']],
        ajax: {
            url: base_url + 'users/get_users_data',
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'name' },
            { data: 'email' },
            { data: 'phone' },
            {
                data: 'status',
                orderable: false,
                render: function (status, type, row) {
                    const checked = status == 1 ? 'checked' : '';
                    return `
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input user-status-toggle" type="checkbox" data-id="${row.id}" ${checked}>
                        </div>
                    `;
                }
            },
            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    let html = `<div class="d-flex align-items-center gap-2">`;

                    <?php if (has_permission('user.edit')): ?>
                        html += `<i class="fas fa-edit text-info edit-user" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
                    <?php endif; ?>

                    <?php if (has_permission('user.delete')): ?>
                        html += `<i class="fas fa-trash-alt text-danger delete-user" data-id="${id}" style="cursor:pointer;" title="Delete"></i>`;
                    <?php endif; ?>

                    html += `</div>`;
                    return html;
                }
            }
        ]
    });

    // Open Modal for Add
    $('#addUserBtn').click(function () {
        $('#userForm')[0].reset();
        $('#user_id').val('');
        $('#userModal').modal('show');
    });


    $('#addUserForm').validate({
    rules: {
        name: { required: true },
        email: { required: true, email: true },
        phone: { required: true },
        password: { required: true, minlength: 6 },
        role_id: { required: true }
    },
    messages: {
        name: "Please enter the full name",
        email: {
            required: "Please enter an email",
            email: "Please enter a valid email"
        },
        phone: "Please enter phone number",
        password: {
            required: "Please provide a password",
            minlength: "Password must be at least 6 characters"
        },
        role_id: "Please select a role"
    },
    errorClass: 'text-danger',
    errorElement: 'div',
    highlight: function (element) {
        $(element).addClass('is-invalid');
    },
    unhighlight: function (element) {
        $(element).removeClass('is-invalid');
    },
    submitHandler: function (form) {
        Swal.fire({
            title: 'Saving...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: base_url + 'users/save',
            type: 'POST',
            data: $(form).serialize(),
            dataType: 'json',
            success: function (res) {
                Swal.close();
                if (res.status === 'success') {
                    toastr.success(res.message);
                    form.reset();
                    $('#addUserForm').validate().resetForm();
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



    // Save User (Add or Update)
    $('#userForm').submit(function (e) {
        e.preventDefault();
        const id = $('#user_id').val();
        const url = id ? base_url + 'users/update' : base_url + 'users/save';

        Swal.fire({
            title: 'Saving...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                Swal.close();
                if (res.status === 'success') {
                    toastr.success(res.message);
                    $('#userModal').modal('hide');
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
    });

    // Edit User
    $(document).on('click', '.edit-user', function () {
        const id = $(this).data('id');

        $.ajax({
            url: base_url + 'users/get_user',
            type: 'POST',
            data: { id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    const u = res.data;
                    $('#user_id').val(u.id);
                    $('#name').val(u.name);
                    $('#email').val(u.email);
                    $('#phone').val(u.phone);
                    $('#password').val('');
                    $('#role_id').val(res.role_id);

                    $('#userModal').modal('show');
                } else {
                    toastr.error('User not found.');
                }
            },
            error: function () {
                toastr.error('Error fetching user details.');
            }
        });
    });

    // Delete User
    $(document).on('click', '.delete-user', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "User will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.post(base_url + 'users/delete', { id }, function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                }, 'json').fail(function () {
                    Swal.close();
                    toastr.error('Error deleting user.');
                });
            }
        });
    });

    // Status Toggle
    $(document).on('change', '.user-status-toggle', function () {
        const id = $(this).data('id');
        const status = $(this).is(':checked') ? 1 : 0;

        Swal.fire({
            title: 'Updating status...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.post(base_url + 'users/update_status', { id, status }, function (res) {
            Swal.close();
            if (res.status === 'success') {
                toastr.success(res.message);
            } else {
                toastr.error(res.message);
            }
        }, 'json').fail(function () {
            Swal.close();
            toastr.error('Error updating status.');
        });
    });

});
</script>
