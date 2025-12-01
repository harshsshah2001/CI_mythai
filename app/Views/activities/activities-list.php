<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

        <?php if (has_permission('activity.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Activity</h5>
                        </div>
                        
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('activities/save') ?>" id="activityForm">
                                <div class="col-md-6">
                                    <label class="form-label">Activity Name</label>
                                    <input type="text" name="activity_name" class="form-control" placeholder="Enter activity name">
                                    <br/>
                                    <label class="form-label">Description</label>
                                    <textarea type="text" name="description" class="form-control" placeholder="Enter description"></textarea>
                                </div>

                                
                                <div class="col-md-3">
                                    <label class="form-label">Activity Image</label>
                                    <div id="customDropzone" class="dropzone-custom">
                                        <img id="previewImage" src="" alt="Preview" />
                                        <div class="dropzone-placeholder" id="dropzonePlaceholder">
                                            <i class="fas fa-image"></i>
                                            <p>Click or drop image</p>
                                        </div>
                                    </div>
                                    <input type="file" id="featured_image" name="featured_image" style="display:none;">
                                </div>
                                
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save Activity</button>
                                </div>
                            </form>

                        </div>
                       
                    </div>
                </div>
            </div>
        <?php endif; ?>
            
        <?php if (has_permission('activity.view')): ?>
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Activities</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Activities</th>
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



<div class="modal fade" id="editActivityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editActivityForm" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Activity</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label>Activity Name</label>
                        <input type="text" name="activity_name" id="edit_activity_name" class="form-control">
                        <br>
                        <label>Description</label>
                        <textarea name="description" id="edit_description" class="form-control"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label>Activity Image</label>
                        <div id="editCustomDropzone" class="dropzone-custom">
                            <img id="editPreviewImage" src="" alt="Preview" />
                            <div class="dropzone-placeholder" id="editDropzonePlaceholder">
                                <i class="fas fa-image"></i>
                                <p>Click or drop image</p>
                            </div>
                        </div>
                        <input type="file" id="edit_featured_image" name="featured_image" style="display: none;">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Activity</button>
                </div>
            </div>
        </form>
    </div>
</div>



<script>
$(document).ready(function () {

  

    $('#activityForm').validate({
        rules: {
            activity_name: { required: true }
        },
        submitHandler: function (form) {
            const formData = new FormData(form);

            $.ajax({
                url: "<?= base_url('activities/save') ?>",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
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
                        $('#previewImage').hide();
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message || 'Failed to save activity');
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
            url: "<?= base_url('activities/get_activities_data') ?>",
            type: "POST"
        },
        columns: [
            { data: 'no' },
            {
                data: 'image',
                orderable: false,
                render: function (image, type, row) {
                    return `
                        <div class="d-flex align-items-center">
                            <img src="${image}" alt="${row.name}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; margin-right: 10px;">
                            <span>${row.name}</span>
                        </div>
                    `;
                }
            },
            { data: 'description' },
            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    let buttons = '<div class="d-flex align-items-center gap-2">';

                    <?php if (has_permission('activity.edit')): ?>
                        buttons += `<i class="fas fa-pen text-info edit-activity" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
                    <?php endif; ?>

                    <?php if (has_permission('activity.delete')): ?>
                        buttons += `<i class="fas fa-trash text-danger delete-activity" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>`;
                    <?php endif; ?>

                    buttons += '</div>';
                    return buttons;
                }
            }

        ]
    });

    $(document).on('click', '.delete-activity', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This activity will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('<?= base_url("activities/delete") ?>', { id }, function (res) {
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                }, 'json');
            }
        });
    });

    $(document).on('click', '.edit-activity', function () {
        const id = $(this).data('id');

        $.post('<?= base_url("activities/get_activity") ?>', { id }, function (res) {
            if (res.status === 'success') {
                const a = res.data;

                $('#edit_id').val(a.id);
                $('#edit_activity_name').val(a.name);
                $('#edit_description').val(a.description);

                // Set preview image if available
                if (a.image_url) {
                    $('#editPreviewImage').attr('src', a.image_url).show();
                    $('#editDropzonePlaceholder').hide();
                } else {
                    $('#editPreviewImage').hide();
                    $('#editDropzonePlaceholder').show();
                }

                // Show modal
                $('#editActivityModal').modal('show');

                // ✅ Initialize dropzone for edit modal after modal opens
                setTimeout(() => {
                    initImageDropzone('#editCustomDropzone', '#edit_featured_image', '#editPreviewImage', '#editDropzonePlaceholder');
                }, 300); // wait for modal animation

            } else {
                toastr.error(res.message || 'Failed to load activity.');
            }
        }, 'json');
    });



    $('#editActivityForm').validate({
        rules: {
            activity_name: { required: true }
        },
        submitHandler: function (form) {
            const formData = new FormData(form);

            $.ajax({
                url: "<?= base_url('activities/update') ?>",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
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
                        $('#editActivityModal').modal('hide');
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message || 'Failed to update activity');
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


</script>