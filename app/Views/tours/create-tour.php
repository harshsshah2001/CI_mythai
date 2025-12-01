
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
                            <!-- <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">General</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-itinerary-tab" data-bs-toggle="pill" data-bs-target="#pills-itinerary" type="button" role="tab" aria-controls="pills-itinerary" aria-selected="false">Itinerary</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Includes</button>
                                </li>
                            </ul> -->
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                    <form class="row g-3" method="post" action="#" id="tourForm">
                                        <div class="col-md-12">
                                            <label class="form-label">Tour Name</label>
                                            <input type="text" name="tour_name" class="form-control" placeholder="Enter Tour name">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Tour Type</label><br/>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-outline-primary tour-type-tab active" data-type="single">Activity/Single-Day</button>
                                                <button type="button" class="btn btn-outline-primary tour-type-tab" data-type="multi">Multi Day</button>
                                            </div>
                                            <input type="hidden" name="tour_type" id="tour_type" value="single">
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label">Duration</label>


                                            <div id="duration-single" class="row g-2">
                                                <div class="col-md-3">
                                                    <label class="form-label">Hours</label><br/>
                                                    <input type="number" name="duration_hours" class="form-control" placeholder="Hours">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Minutes</label><br/>
                                                    <input type="number" name="duration_minutes" class="form-control" placeholder="Minutes">
                                                </div>
                                            </div>

                                            <div id="duration-multi" class="row g-2" style="display: none;">
                                                <div class="col-md-3">
                                                    <label class="form-label">Days</label><br/>
                                                    <input type="number" name="duration_days" class="form-control" placeholder="Days">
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
                                            <textarea name="description" id="description" class="form-control"></textarea>
                                        </div>

                                        <div class="col-md-12 text-end mt-2">
                                            <button type="submit" form="tourForm" class="btn btn-primary" id="saveGeneralBtn">Save & Continue</button>
                                        </div>

                                    </form>
                                </div>


                                <div class="tab-pane fade" id="pills-itinerary" role="tabpanel" aria-labelledby="pills-itinerary-tab">

                                    <!-- Single Day Itinerary Form -->
                                    <form id="singleDayItineraryForm" enctype="multipart/form-data" style="display: none;">
                                        <input type="hidden" name="tour_id" id="tour_id" value="">
                                        <div class="mb-3">
                                            <label class="form-label">Section Title</label>
                                            <input type="text" class="form-control" name="section_title" placeholder="Itinerary" value="Itinerary">
                                        </div>

                                        <div id="itinerary-wrapper">
                                            <div class="itinerary-block border p-3 mb-3">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label class="form-label">Time</label>
                                                        <input type="text" class="form-control" name="itinerary[0][time]" placeholder="1">
                                                    </div>
                                                    <div class="col-md-10">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" class="form-control" name="itinerary[0][title]" placeholder="Enter Itinerary Title">
                                                    </div>

                                                    <div class="col-md-12 mt-2">
                                                        <textarea class="form-control" name="itinerary[0][description]" placeholder="Type text or paste a link"></textarea>
                                                    </div>

                                                    <div class="col-md-12 mt-2">
                                                        <label class="form-label">Add Gallery</label>
                                                        <input type="file" class="form-control" name="itinerary[0][images][]" multiple>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-primary" id="addItineraryBtn">+ Add Itinerary</button>
                                            <button type="submit" class="btn btn-success">Save Itinerary</button>
                                        </div>
                                    </form>

                                    <!-- Multiday Itinerary Form -->
                                    <form id="multiDayForm" enctype="multipart/form-data" style="display: none;">
                                        <div class="mb-3">
                                            <label class="form-label">Section Title</label>
                                            <input type="text" class="form-control" name="section_title" value="Itinerary">
                                        </div>
                                        <div id="multiDayWrapper">
                                            <!-- Dynamic day blocks will appear here -->
                                        </div>
                                        <button type="button" class="btn btn-outline-primary mt-2" id="addMultiDay">+ Add Itinerary</button>

                                        <div class="text-end mt-3">
                                            <button type="submit" class="btn btn-primary">Save Itinerary</button>
                                        </div>
                                    </form>

                                </div>


                                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">...</div>
                            </div>
                            <!-- Tabs -->



                            

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Tour Type Modal -->
<div class="modal fade" id="tourTypeModal" tabindex="-1" aria-labelledby="tourTypeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="tourTypeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="tourTypeModalLabel">Select Tour Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card tour-type-card p-4 text-center border border-primary rounded-3" style="cursor: pointer;" data-type="single">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-day fa-2x text-primary"></i>
                                </div>
                                <h6 class="fw-bold">Activity/Single-Day</h6>
                                <p class="text-muted small mb-0">
                                    For single-day tours or activities that don’t require overnight accommodations. Perfect for day trips, excursions, or single-event bookings.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card tour-type-card p-4 text-center border rounded-3" style="cursor: pointer;" data-type="multi">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                                </div>
                                <h6 class="fw-bold">Multiday Tour</h6>
                                <p class="text-muted small mb-0">
                                    For tours that span multiple days and include overnight stays or multiple destinations.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <div></div>
                    <button type="submit" class="btn btn-primary">Continue</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {

        const base_url = "<?= base_url() ?>";

        // Load Destination Options
        $.get(base_url + 'destinations/options', function (res) {
            $('#tour_destinations').html(res.html);
        });

        // Initialize Select2
        $('#tour_destinations').select2({
            placeholder: "Select Destinations",
            width: '100%'
        });

        $.get(base_url + 'activities/options', function (res) {
            $('#tour_activities').html(res.html);
        });

        // Initialize Select2
        $('#tour_activities').select2({
            placeholder: "Please select activities",
            width: '100%'
        });
    

        let discardConfirmed = false;
        let dismissByContinue = false;

        // Show modal on load with no outside or ESC close
        $('#tourTypeModal').modal({
            backdrop: 'static',
            keyboard: false
        }).modal('show');

        // Tour type selection logic from modal
        $('.tour-type-card').on('click', function () {
            $('.tour-type-card').removeClass('border-primary');
            $(this).addClass('border-primary');

            const selectedType = $(this).data('type');

            $('#tour_type').val(selectedType);
            $('.tour-type-tab').removeClass('active');
            $(`.tour-type-tab[data-type="${selectedType}"]`).addClass('active');

            toggleDurationFields(selectedType);
        });

        // Manual tab click (optional)
        $('.tour-type-tab').on('click', function () {
            $('.tour-type-tab').removeClass('active');
            $(this).addClass('active');

            const tabType = $(this).data('type');
            $('#tour_type').val(tabType);
            toggleDurationFields(tabType);
        });

        // When modal is trying to hide
        $('#tourTypeModal').on('hide.bs.modal', function (e) {
            if (!discardConfirmed && !dismissByContinue) {
                e.preventDefault();

                const confirmClose = confirm("The tour has not been saved.\nAre you sure you want to discard it?");
                if (confirmClose) {
                    discardConfirmed = true;
                    window.location.href = "<?= base_url('tours') ?>";
                }
            }
        });

        // When user clicks Continue button (submit form)
        $('#tourTypeForm').on('submit', function (e) {
            e.preventDefault();
            dismissByContinue = true; // Flag to skip alert
            $('#tourTypeModal').modal('hide');
            toggleDurationFields($('#tour_type').val());
        });

        // Function to toggle duration field based on type
        function toggleDurationFields(type) {
            if (type === 'multi') {
                $('#duration-single').hide();
                $('#duration-multi').show();
            } else {
                $('#duration-multi').hide();
                $('#duration-single').show();
            }
        }

        // On first load set default state
        toggleDurationFields($('#tour_type').val());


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
                    url: base_url + 'tours/save_general',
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


        ////Switching Tabs////
        function showItinerarySection() {
            const type = $('#tour_type').val();
            console.log("Tour type is:", type); // <-- add this
            if (type === 'single') {
                $('#singleDayItineraryForm').show();
                $('#multiDayForm').hide();
            } else {
                $('#singleDayItineraryForm').hide();
                $('#multiDayForm').show();
            }
        }


        $('#pills-itinerary-tab').on('click', function () {
            showItinerarySection();
        });



        let itineraryIndex = 1;

        $('#addItineraryBtn').on('click', function () {
            $('#itinerary-wrapper').append(`
                <div class="itinerary-block border p-3 mb-3">
                    <div class="row">
                        <div class="col-md-2">
                            <label class="form-label">Time</label>
                            <input type="text" class="form-control" name="itinerary[${itineraryIndex}][time]" placeholder="${itineraryIndex + 1}">
                        </div>
                        <div class="col-md-10">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="itinerary[${itineraryIndex}][title]" placeholder="Enter Itinerary Title">
                        </div>

                        <div class="col-md-12 mt-2">
                            <textarea class="form-control" name="itinerary[${itineraryIndex}][description]" placeholder="Type text or paste a link"></textarea>
                        </div>

                        <div class="col-md-12 mt-2">
                            <label class="form-label">Add Gallery</label>
                            <input type="file" class="form-control" name="itinerary[${itineraryIndex}][images][]" multiple>
                        </div>

                        <div class="col-md-12 mt-2 text-end">
                            <button type="button" class="btn btn-danger btn-sm remove-itinerary">Delete</button>
                        </div>
                    </div>
                </div>
            `);
            itineraryIndex++;
        });

        $(document).on('click', '.remove-itinerary', function () {
            $(this).closest('.itinerary-block').remove();
        });

        $('#singleDayItineraryForm').on('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const tourId = localStorage.getItem('current_tour_id');
            formData.set('tour_id', tourId);

            Swal.fire({
                title: 'Saving Itinerary...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'tours/save_itinerary_single_day',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        // Optional: redirect to next tab
                        $('#pills-contact-tab').click();
                    } else {
                        toastr.error(res.message || 'Save failed');
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong.');
                }
            });
        });


        ///Multiday Itinerary
        /// Multiday Itinerary
        let dayCount = 1;
        let multiDayInitialized = false;

        // Generate Day Block HTML
        function createMultiDayBlock(day) {
            return `
                <div class="border p-3 mb-3 multi-day-block" data-day="${day}">
                    <h6>Day ${day}</h6>
                    <div class="mb-2">
                        <label>Itinerary Title</label>
                        <input type="text" class="form-control" name="days[${day}][title]">
                    </div>
                    <div class="mb-2">
                        <label>Description</label>
                        <textarea class="form-control" name="days[${day}][description]"></textarea>
                    </div>
                    <div class="mb-2">
                        <label>Accommodation</label>
                        <input type="text" class="form-control" name="days[${day}][accommodation]">
                    </div>
                    <div class="mb-2">
                        <label>Meals</label><br/>
                        <label><input type="checkbox" name="days[${day}][meals][]" value="Breakfast"> Breakfast</label>
                        <label><input type="checkbox" name="days[${day}][meals][]" value="Lunch"> Lunch</label>
                        <label><input type="checkbox" name="days[${day}][meals][]" value="Dinner"> Dinner</label>
                    </div>
                    <div class="mb-2">
                        <label>Gallery</label>
                        <input type="file" name="days[${day}][images][]" class="form-control" multiple>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm remove-day-btn">Remove</button>
                </div>
            `;
        }

        // Reindex Day Labels and Input Names
        function reindexDayLabels() {
            $('#multiDayWrapper .multi-day-block').each(function(index) {
                const newDay = index + 1;
                $(this).attr('data-day', newDay);
                $(this).find('h6').text(`Day ${newDay}`);

                $(this).find('input, textarea, select').each(function () {
                    const oldName = $(this).attr('name');
                    if (oldName) {
                        const updated = oldName.replace(/days\\[\\d+\\]/, `days[${newDay}]`);
                        $(this).attr('name', updated);
                    }
                });
            });

            // Update the counter for the next added block
            dayCount = $('#multiDayWrapper .multi-day-block').length + 1;
        }

        // Add New Day Block
        $('#addMultiDay').on('click', function () {
            $('#multiDayWrapper').append(createMultiDayBlock(dayCount));
            dayCount++;
        });

        // Remove a Day Block
        $(document).on('click', '.remove-day-btn', function () {
            $(this).closest('.multi-day-block').remove();
            reindexDayLabels();
        });

        // On Itinerary Tab Click — Load default Day 1
        $('#pills-itinerary-tab').on('click', function () {
            showItinerarySection();

            if ($('#tour_type').val() === 'multi' && !multiDayInitialized) {
                $('#multiDayWrapper').html(createMultiDayBlock(dayCount));
                dayCount++;
                multiDayInitialized = true;
            }
        });


        $('#multiDayForm').on('submit', function (e) {
            e.preventDefault();

            const tourId = localStorage.getItem('current_tour_id');
            if (!tourId) {
                toastr.error('Missing Tour ID. Please save general info first.');
                return;
            }

            const formData = new FormData(this);
            formData.append('tour_id', tourId);

            Swal.fire({
                title: 'Saving Itinerary...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'tours/save_itinerary_multi_day',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();
                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#pills-contact-tab').click(); // Move to next tab
                    } else {
                        toastr.error(res.message || 'Failed to save itinerary');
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
