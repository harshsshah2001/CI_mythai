<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

            <!-- Role Permission Listing -->
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Role Permissions Management</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Role Name</th>
                                        <th>Description</th>
                                        <th>Manage Permissions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Manage Permissions Modal -->
<div class="modal fade" id="managePermissionsModal" tabindex="-1" aria-labelledby="managePermissionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="assignPermissionsForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="managePermissionsModalLabel">Manage Permissions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="role_id" id="modal_role_id">

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="select_all_permissions">
                            <label class="form-check-label fw-bold" for="select_all_permissions">Select All Permissions</label>
                        </div>
                    </div>

                    <div id="permissionsList" class="row">
                        <!-- Permissions will be dynamically loaded here -->
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Permissions</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    // Load Roles Table
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']], 
        ajax: {
            url: base_url + 'role-permissions/get_roles',
            type: 'POST'
        },
        columns: [
            { data: 'no' },
            { data: 'name' },
            { data: 'description' },
            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-warning manage-permissions" data-id="${id}">Manage Permissions</button>
                    `;
                }
            }
        ]
    });

    // Open Manage Permissions Modal
    $(document).on('click', '.manage-permissions', function () {
        const role_id = $(this).data('id');
        $('#modal_role_id').val(role_id);

        // Load permissions
        $.ajax({
            url: base_url + 'role-permissions/get_permissions_by_role',
            type: 'POST',
            data: { role_id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    let html = '';
                        const assignedIds = res.assigned.map(String);

                        // Step 1: Group permissions
                        const groupedPermissions = {};

                        res.permissions.forEach(function (perm) {
                            const group = perm.key.split('.')[0]; // e.g., 'agent', 'tour', etc.

                            if (!groupedPermissions[group]) {
                                groupedPermissions[group] = [];
                            }

                            groupedPermissions[group].push(perm);
                        });

                        // Step 2: Render group by group
                        for (const group in groupedPermissions) {
                            const group_id = 'group_' + group;

                            html += `<div class="col-12 mb-2 mt-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <h6 class="fw-bold text-primary text-uppercase flex-grow-1 mb-0">${group} Permissions</h6>
                                            <div class="form-check">
                                                <input class="form-check-input select-group" type="checkbox" data-group="${group}" id="${group_id}">
                                                <label class="form-check-label small" for="${group_id}">Select All</label>
                                            </div>
                                        </div>
                                        <hr>
                                    </div>`;

                            groupedPermissions[group].forEach(function (perm) {
                                const checked = assignedIds.includes(String(perm.id)) ? 'checked' : '';
                                html += `
                                    <div class="col-md-3 mb-2 permission-item" data-group="${group}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="${perm.id}" id="perm_${perm.id}" ${checked}>
                                            <label class="form-check-label" for="perm_${perm.id}">${perm.key}</label>
                                        </div>
                                    </div>
                                `;
                            });
                        }

                        $('#permissionsList').html(html);
                        $('#managePermissionsModal').modal('show');

                } else {
                    toastr.error('Failed to load permissions.');
                }
            },
            error: function () {
                toastr.error('Error fetching permissions.');
            }
        });
    });


    // Master Select All
    $(document).off('change', '#select_all_permissions').on('change', '#select_all_permissions', function () {
        const isChecked = $(this).is(':checked');
        $('#permissionsList input[type="checkbox"]').prop('checked', isChecked);
    });

    // Group-wise Select All
    $(document).off('change', '.select-group').on('change', '.select-group', function () {
        const group = $(this).data('group');
        const isChecked = $(this).is(':checked');
        $(`#permissionsList .permission-item[data-group="${group}"] input[type="checkbox"]`).prop('checked', isChecked);
    });


    // Save Assigned Permissions
    $('#assignPermissionsForm').submit(function (e) {
        e.preventDefault();

        Swal.fire({
            title: 'Saving Permissions...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: base_url + 'role-permissions/save_permissions',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                Swal.close();
                if (res.status === 'success') {
                    toastr.success(res.message);
                    $('#managePermissionsModal').modal('hide');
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

});
</script>
