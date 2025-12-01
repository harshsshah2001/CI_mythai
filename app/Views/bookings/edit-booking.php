<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

   
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add New Booking</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('bookings/update') ?>" id="bookingForm">
                                <input type="hidden" name="id" value="<?= $booking->id ?>">

                                <!-- Agent Dropdown -->
                                <div class="col-md-4">
                                    <label class="form-label">Select Agent</label>
                                    <select name="agent_id" class="form-select select2" required>
                                        <option value="">Select Agent</option>
                                        <?php foreach ($agents as $agent): ?>
                                            <option value="<?= $agent->id ?>" <?= ($agent->id == $booking->agent_id) ? 'selected' : '' ?>>
                                                <?= esc($agent->agency_name) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Package Dropdown -->
                                <div class="col-md-4">
                                    <label class="form-label">Select Package</label>
                                    <select name="package_id" class="form-select select2" required>
                                        <option value="">Select Package</option>
                                        <?php 
                                        $currentTour = '';
                                        foreach ($package_groups as $pkg): 
                                            if ($pkg->tour_name !== $currentTour):
                                                if ($currentTour !== '') echo '</optgroup>';
                                                $currentTour = $pkg->tour_name;
                                                echo '<optgroup label="'. esc($currentTour) .'">';
                                            endif;
                                        ?>
                                            <option value="<?= $pkg->package_id ?>" <?= ($pkg->package_id == $booking->package_id) ? 'selected' : '' ?>>
                                                <?= esc($pkg->package_title) ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <?php if ($currentTour !== '') echo '</optgroup>'; ?>
                                    </select>
                                </div>


                                <!-- Booking & Service Dates -->
                                <div class="col-md-4">
                                    <label class="form-label">Booking Date</label>
                                    <input type="date" name="booking_date" class="form-control datePicker" value="<?= $booking->booking_date ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Service Date</label>
                                    <input type="date" name="service_date" class="form-control datePicker" value="<?= $booking->service_date ?>" required>
                                </div>

                                <!-- Guest Info -->
                                <div class="col-md-4">
                                    <label class="form-label">Guest Name</label>
                                    <input type="text" name="guest_name" class="form-control" value="<?= esc($booking->guest_name) ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">No. of Pax</label>
                                    <input type="number" name="no_of_pax" class="form-control" value="<?= $booking->no_of_pax ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Mobile Number</label>
                                    <input type="text" name="mobile" class="form-control" value="<?= esc($booking->mobile) ?>" required>
                                </div>

                              

                                <div class="col-md-4">
                                    <label class="form-label">Select Attraction</label>
                                    <select name="attraction" class="form-select select2" required>
                                        <option value="">Select Attraction</option>
                                        <?php 
                
                                        foreach ($attractions as $row): 
                                        ?>
                                            <option value="<?= $row->id ?>" <?= ($row->id == $booking->attraction) ? 'selected' : '' ?>> <?= esc($row->name) ?> </option>
                                        <?php endforeach; ?>
                                       
                                    </select>
                                </div>

                                <!-- Transport -->
                                <div class="col-md-6">
                                    <label class="form-label">Transport</label>
                                    <select name="transport" class="form-select" id="transportSelect">
                                        <option value="">Select Transport</option>
                                        <option value="Join Transfer" <?= $booking->transport === 'Join Transfer' ? 'selected' : '' ?>>Join Transfer</option>
                                        <option value="PVT Small Car" <?= $booking->transport === 'PVT Small Car' ? 'selected' : '' ?>>PVT Small Car</option>
                                        <option value="PVT SUV Car" <?= $booking->transport === 'PVT SUV Car' ? 'selected' : '' ?>>PVT SUV Car</option>
                                        <option value="PVT Van" <?= $booking->transport === 'PVT Van' ? 'selected' : '' ?>>PVT Van</option>
                                        <option value="Other" <?= !in_array($booking->transport, ['Join Transfer', 'PVT Small Car', 'PVT SUV Car', 'PVT Van']) ? 'selected' : '' ?>>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6 <?= (!in_array($booking->transport, ['Join Transfer', 'PVT Small Car', 'PVT SUV Car', 'PVT Van']) && $booking->transport) ? '' : 'd-none' ?>" id="otherTransportBox">
                                    <label class="form-label">Specify Other Transport</label>
                                    <input type="text" name="transport_other" class="form-control" value="<?= (!in_array($booking->transport, ['Join Transfer', 'PVT Small Car', 'PVT SUV Car', 'PVT Van'])) ? esc($booking->transport) : '' ?>">
                                </div>

                                <!-- Pickup -->
                                <div class="col-md-6">
                                    <label class="form-label">Pick Up From</label>
                                    <input type="text" name="pickup_from" class="form-control" value="<?= esc($booking->pickup_from) ?>">
                                </div>

                                <!-- Payment Status -->
                                <div class="col-md-6">
                                    <label class="form-label">Payment Status</label><br>
                                    <?php
                                    $presetStatuses = ['Pending', 'Paid'];
                                    ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="payment_status" value="Pending" <?= $booking->payment_status === 'Pending' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Pending</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="payment_status" value="Paid" <?= $booking->payment_status === 'Paid' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Paid</label>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input type="text" class="form-control" name="payment_other" placeholder="Other (if any)"
                                            value="<?= (!in_array($booking->payment_status, $presetStatuses)) ? esc($booking->payment_status) : '' ?>">
                                    </div>
                                </div>

                                <!-- Submit -->
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-success">Update Booking</button>
                                </div>
                        </form>



                        </div>
                    </div>
                </div>
            </div>


            



        </div>
    </div>
</div>



<script>
    document.getElementById('transportSelect').addEventListener('change', function () {
        var otherBox = document.getElementById('otherTransportBox');
        if (this.value === 'Other') {
            otherBox.classList.remove('d-none');
        } else {
            otherBox.classList.add('d-none');
        }
    });

$(document).ready(function () {
    
    $(".datePicker").flatpickr({
        enableTime: false,
        noCalendar: false,
        dateFormat: "Y-m-d"
    });

    $('#bookingForm').validate({
        rules: {
            agent_id: { required: true },
            package_id: { required: true },
            booking_date: { required: true },
            service_date: { required: true },
            guest_name: { required: true },
            no_of_pax: { required: true, digits: true },
            mobile: { required: true, minlength: 10, maxlength: 15 },
            transport: { required: true },
            payment_status: { required: true }
        },
        messages: {
            agent_id: "Agent is required",
            package_id: "Package is required",
            booking_date: "Booking date is required",
            service_date: "Service date is required",
            guest_name: "Guest name is required",
            no_of_pax: "No. of Pax is required",
            mobile: "Valid mobile number is required",
            transport: "Transport selection is required",
            payment_status: "Payment status is required"
        },
        errorClass: 'text-danger',
        errorElement: 'div',
        submitHandler: function (form) {
            Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            $.ajax({
                url: "<?= base_url('bookings/update') ?>",
                type: "POST",
                data: $(form).serialize(),
                dataType: "json",
                success: function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        form.reset();
                        $('#bookingForm').validate().resetForm();
                        // optionally reload table or redirect
                        window.location.href = "<?= base_url('bookings') ?>";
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

});


</script>
