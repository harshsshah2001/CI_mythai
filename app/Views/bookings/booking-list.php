<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col">
                    <div class="card">

                        <!-- HEADER with permission check -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Booking List</h5>
                            <?php if (has_permission('booking.create')): ?>
                                <a href="<?= base_url('bookings/add-booking') ?>" class="btn btn-primary">
                                    + Add Booking
                                </a>
                            <?php endif; ?>
                        </div>

                        <?php if (has_permission('booking.view')): ?>
                        <div class="card-body">


                            <div class="row mb-3">
                                <!-- Payment Status -->
                                <div class="col-md-2">
                                    <label>Payment Status</label>
                                    <select id="filterPaymentStatus" class="form-select">
                                        <option value="">All</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Paid">Paid</option>
                                    </select>
                                </div>

                                <!-- Service Date -->
                                <div class="col-md-2">
                                    <label>Service Date</label>
                                    <input type="text" id="filterServiceDate" class="form-control datePicker" autocomplete="off">
                                </div>

                                <!-- Booking Date -->
                                <div class="col-md-2">
                                    <label>Booking Date</label>
                                    <input type="text" id="filterBookingDate" class="form-control datePicker" autocomplete="off">
                                </div>

                                <!-- Agent Dropdown -->
                                <div class="col-md-3">
                                    <label>Agency</label>
                                    <select id="filterAgency" class="form-select select2">
                                        <option value="">All Agencies</option>
                                        <?php foreach ($agents as $agent): ?>
                                            <option value="<?= $agent->agency_name ?>"><?= esc($agent->agency_name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Package Dropdown -->
                                <div class="col-md-3">
                                    <label>Tour Package</label>
                                    <select id="filterPackage" class="form-select select2">
                                        <option value="">All Packages</option>
                                        <?php foreach ($packages as $package): ?>
                                            <option value="<?= $package->package_name ?>"><?= esc($package->package_name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Reset Button -->
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" id="resetFilters" class="btn btn-outline-secondary w-100">Reset</button>
                                </div>
                            </div>



                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Agency Name</th>
                                        <th>Guest Name</th>
                                        <th>Package</th>
                                        <th>Booking Date</th>
                                        <th>Service Date</th>
                                        <th>Payment</th>
                                        <th>Voucher</th>
                                        <th>Invoice</th>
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


<div id="paymentPopup" class="card p-2 shadow border position-fixed d-none" style="z-index: 999; width: 160px;">
    <div class="fw-bold mb-1">Set Payment Status</div>
    <div class="d-flex flex-column gap-1">
        <span class="status-option" data-value="Paid" style="cursor:pointer;">Paid</span>
        <span class="status-option" data-value="Pending" style="cursor:pointer;">Pending</span>
    </div>
</div>




<script>
$(document).ready(function () {


    $(".datePicker").flatpickr({
        enableTime: false,
        noCalendar: false,
        dateFormat: "Y-m-d"
    });


    let table =  $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']],
        ajax: {
            url: "<?= base_url('bookings/get_bookings_data') ?>",
            type: "POST",
            data: function (d) {
                d.payment_status = $('#filterPaymentStatus').val();
                d.service_date = $('#filterServiceDate').val();
                d.booking_date = $('#filterBookingDate').val();
                d.agency = $('#filterAgency').val();
                d.package_name = $('#filterPackage').val();
            }
        },
        columns: [
            { data: 'no' },
            { data: 'agency_name' },
            { data: 'guest_name' },
            { data: 'package_name' },
            { data: 'booking_date' },
            { data: 'service_date' },
            {
                data: 'payment_status',
                render: function (status, type, row) {
                    const badgeClass = status.toLowerCase() === 'paid' ? 'bg-success' : 'bg-danger';
                    const badgeText = `<span class="badge ${badgeClass} text-white text-capitalize px-2 py-1">${status}</span>`;

                    return `
                        <div class="d-flex align-items-center justify-content-between">
                            ${badgeText}
                            <i class="fas fa-cog ms-2 text-primary update-payment-icon" 
                            style="cursor:pointer;" 
                            data-id="${row.id}" data-status="${status}" 
                            title="Change Payment Status"></i>
                        </div>`;
                }
            },

            {
                data: 'id',
                render: function (id) {
                    return `<a href="<?= base_url('bookings/download_voucher/') ?>${id}" 
                                class="text-success" 
                                target="_blank" 
                                title="Download Voucher"
                                style="text-decoration: none;">
                                <i class="fas fa-ticket-alt"></i> Download
                            </a>`;
                }

            },
            {
                data: 'id',
                render: function (id) {
                    return `<a href="<?= base_url('bookings/download_invoice/') ?>${id}" 
                                class="text-primary" 
                                target="_blank" 
                                title="Download Invoice" 
                                style="text-decoration: none;">
                                <i class="fas fa-file-invoice"></i> Download
                            </a>`;
                }

            },


            {
                data: 'id',
                orderable: false,
                render: function (id) {
                    let buttons = '<div class="d-flex gap-2">';
                    buttons += `<a href="<?= base_url('bookings/edit/') ?>${id}" class="text-info"><i class="fas fa-pen" title="Edit"></i></a>`;
                    buttons += `<i class="fas fa-trash text-danger delete-booking" data-id="${id}" style="cursor:pointer;" title="Delete"></i>`;
                    buttons += '</div>';
                    return buttons;
                }
            }
        ]
    });


    // trigger on filter change
    $('#filterPaymentStatus, #filterServiceDate, #filterBookingDate, #filterAgency, #filterPackage').on('change keyup', function () {
        table.ajax.reload();
    });


    $('#resetFilters').on('click', function () {
        $('#filterPaymentStatus').val('');
        $('#filterServiceDate').val('');
        $('#filterBookingDate').val('');
        $('#filterAgency').val('').trigger('change');
        $('#filterPackage').val('').trigger('change');

        table.ajax.reload();
    });


    $(document).on('click', '.delete-booking', function () {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "This will delete the booking.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post("<?= base_url('bookings/delete') ?>", { id: id }, function (res) {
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


    let selectedBookingId = null;

    $(document).on('click', '.update-payment-icon', function (e) {
        e.stopPropagation();

        selectedBookingId = $(this).data('id');
        const offset = $(this).offset();
        const scrollTop = $(window).scrollTop();
        const scrollLeft = $(window).scrollLeft();

        $('#paymentPopup').css({
            top: offset.top - scrollTop + 30 + 'px',
            left: offset.left - scrollLeft + 'px'
        }).removeClass('d-none');
    });

    // Instant status update on click
    $(document).on('click', '.status-option', function () {
        const newStatus = $(this).data('value');

        $.post("<?= base_url('bookings/update_payment_status') ?>", {
            id: selectedBookingId,
            status: newStatus
        }, function (res) {
            if (res.status === 'success') {
                toastr.success(res.message);
                $('#paymentPopup').addClass('d-none');
                $('#datatable1').DataTable().ajax.reload(null, false);
            } else {
                toastr.error(res.message);
            }
        }, 'json');
    });

    // Hide popup when clicking outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#paymentPopup, .update-payment-icon').length) {
            $('#paymentPopup').addClass('d-none');
        }
    });




});
</script>
