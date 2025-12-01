
<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Tour</h5>
                        </div>

                        <div class="card-body">
                            <!-- Tabs -->
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit/' . $tour->id) ?>" class="nav-link active" type="button" role="tab">General</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-itinerary/' . $tour->id) ?>" class="nav-link" type="button">Itinerary</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-includes/' . $tour->id) ?>" class="nav-link" type="button">Includes</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-addons/' . $tour->id) ?>" class="nav-link" type="button">Addones</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-prices/' . $tour->id) ?>" class="nav-link" type="button">Price</a>
                                </li>
                            </ul>
                            <form class="row g-3" method="post" action="#" id="tourForm">
                                <input type="hidden" name="tour_id" id="tour_id" value="<?= $tour->id ?>">
                                <div class="col-md-12">
                                    <label class="form-label">Tour Name</label>
                                    <input type="text" name="tour_name" class="form-control" placeholder="Enter Tour name" value="<?= $tour->tour_name ?>">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Tour Type</label><br/>
                                    <div class="btn-group" role="group">
                                        <button type="button"
                                            class="btn btn-outline-primary tour-type-tab <?= $tour->tour_type === 'single' ? 'active' : '' ?>"
                                            data-type="single">Activity/Single-Day</button>

                                        <button type="button"
                                            class="btn btn-outline-primary tour-type-tab <?= $tour->tour_type === 'multi' ? 'active' : '' ?>"
                                            data-type="multi">Multi Day</button>
                                    </div>
                                    <input type="hidden" name="tour_type" id="tour_type" value="<?= $tour->tour_type ?>">

                                    
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Duration</label>


                                    <div id="duration-single" class="row g-2">
                                        <div class="col-md-3">
                                            <label class="form-label">Hours</label><br/>
                                            <input type="number" name="duration_hours" class="form-control" placeholder="Hours" value="<?= $tour->duration_hours ?>" >
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Minutes</label><br/>
                                            <input type="number" name="duration_minutes" class="form-control" placeholder="Minutes" value="<?= $tour->duration_minutes ?>">
                                        </div>
                                    </div>

                                    <div id="duration-multi" class="row g-2" style="display: none;">
                                        <div class="col-md-3">
                                            <label class="form-label">Days</label><br/>
                                            <input type="number" name="duration_days" class="form-control" placeholder="Days" value="<?= $tour->duration_days ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Destination</label><br/>
                                    <select id="tour_destinations" name="destinations[]" class="form-control select2" multiple="multiple" style="width: 100%;">
                                        <option> Please select destinations</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Activities</label>
                                    <select id="tour_activities" name="activity_ids[]" class="form-control select2" multiple></select>
                                </div>
                        
                                <div class="col-md-12">
                                    <label>Description</label>
                                    <textarea name="description" id="description" class="form-control"><?= $tour->description ?></textarea>
                                </div>

                                <div class="col-md-12 text-end mt-2">
                                    <button type="submit" form="tourForm" class="btn btn-primary" id="saveGeneralBtn">Save & Continue</button>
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
    $(document).ready(function () {

        const base_url = "<?= base_url() ?>";
        const tourId = <?= $tour->id ?>; 
        const selectedDestinations = <?= json_encode($selectedDestinationIds ?? []) ?>;
        const selectedActivities = <?= json_encode($selectedActivityIds ?? []) ?>;

        // Load Destination Options
        $.get(base_url + 'destinations/options', function (res) {
            $('#tour_destinations').html(res.html).val(selectedDestinations).trigger('change');
        });

        // Initialize Select2
        $('#tour_destinations').select2({
            placeholder: "Select Destinations",
            width: '100%'
        });

        $.get(base_url + 'activities/options', function (res) {
            $('#tour_activities').html(res.html).val(selectedActivities).trigger('change');
        });

        // Initialize Select2
        $('#tour_activities').select2({
            placeholder: "Please select activities",
            width: '100%'
        });

        // On load: show correct section
        toggleDurationFields($('#tour_type').val());

        // On click of buttons
        $('.tour-type-tab').on('click', function () {
            $('.tour-type-tab').removeClass('active');
            $(this).addClass('active');

            const selectedType = $(this).data('type');
            $('#tour_type').val(selectedType);
            toggleDurationFields(selectedType);
        });

        // Duration toggler
        function toggleDurationFields(type) {
            if (type === 'multi') {
                $('#duration-single').hide();
                $('#duration-multi').show();
            } else {
                $('#duration-multi').hide();
                $('#duration-single').show();
            }
        }

        //Save General Information
        $('#tourForm').validate({
            rules: {
                tour_name: { required: true },
                tour_type: { required: true },
                description: { required: true },
                'destinations[]': { required: true },
                'activity_ids[]': { required: true },
                duration_hours: {
                    required: function () {
                        return $('#tour_type').val() === 'single';
                    }
                },
                duration_minutes: {
                    required: function () {
                        return $('#tour_type').val() === 'single';
                    }
                },
                duration_days: {
                    required: function () {
                        return $('#tour_type').val() === 'multi';
                    }
                }
            },
            errorClass: 'text-danger',
            errorElement: 'div',
            submitHandler: function (form) {
                $.ajax({
                    url: base_url + 'tours/update_general',
                    type: 'POST',
                    data: $(form).serialize(),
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
                            window.location.href = res.redirect_url;
                        } else {
                            toastr.error(res.message || 'Failed to save.');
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
