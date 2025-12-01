<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col">
                    <div class="card">
                        <!-- HEADER with button on right -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Tour List</h5>
                            <?php if (has_permission('tour.create')): ?>
                                <a href="<?= base_url('tours/create') ?>" class="btn btn-primary">
                                    + Add New Tour
                                </a>
                            <?php endif; ?>
                        </div>

                        <?php if (has_permission('tour.view')): ?>
                        <!-- DATATABLE -->
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Tour Name</th>
                                        <th>Type</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<script>
$(document).ready(function () {
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']],
        ajax: {
            url: "<?= base_url('tours/get_tours_data') ?>",
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'tour_name' },
            { data: 'tour_type' },
            { data: 'description' },
            { data: 'status' },
            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    let buttons = '<div class="d-flex gap-2">';
                    buttons += `<a href="<?= base_url('tours/edit/') ?>${id}" class="text-info"><i class="fas fa-pen" title="Edit"></i></a>`;
                    buttons += `<i class="fas fa-trash text-danger delete-tour" data-id="${id}" style="cursor:pointer;" title="Delete"></i>`;
                    buttons += '</div>';
                    return buttons;
                }
            }
        ]
    });


    $(document).on('click', '.delete-tour', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This will remove the tour from the list.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?= base_url('tours/delete') ?>",
                    type: "POST",
                    data: { id: id },
                    beforeSend: function () {
                        Swal.fire({
                            title: 'Processing...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function (res) {
                        Swal.close();
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            $('#datatable1').DataTable().ajax.reload(null, false);
                        } else {
                            toastr.error(res.message || 'Error occurred');
                        }
                    },
                    error: function () {
                        Swal.close();
                        toastr.error('Server error occurred.');
                    }
                });
            }
        });
    });


});
</script>