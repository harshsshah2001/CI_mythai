
<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">


            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Itinerary</h5>
                        </div>

                        <div class="card-body">


                            <!-- Tabs -->
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit/' . $tour->id) ?>" class="nav-link" type="button" role="tab">General</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-itinerary/' . $tour->id) ?>" class="nav-link active" type="button" role="tab">Itinerary</a>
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

                            <?php if ($tour->tour_type === 'single'): ?>
                                <form id="singleDayItineraryForm" enctype="multipart/form-data">
                                <!-- Single Day Itinerary Data -->
                                    <?php if (!empty($itineraries)): ?>
                                        <?php foreach ($itineraries as $i => $item): ?>
                                            <div class="itinerary-block border p-3 mb-3">
                                                <input type="hidden" name="itinerary[<?= $i ?>][existing_id]" value="<?= $item->id ?>">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label class="form-label">Time</label>
                                                        <input type="text" class="form-control" name="itinerary[<?= $i ?>][time]" value="<?= esc($item->time ?? '') ?>">
                                                    </div>
                                                    <div class="col-md-10">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" class="form-control" name="itinerary[<?= $i ?>][title]" value="<?= esc($item->title) ?>">
                                                    </div>
                                                    <div class="col-md-12 mt-2">
                                                        <textarea class="form-control" name="itinerary[<?= $i ?>][description]"><?= esc($item->description) ?></textarea>
                                                    </div>
                                                    <div class="col-md-12 mt-2">
                                                        <label class="form-label">Existing Images</label>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php foreach ($item->images as $img): ?>
                                                                <div class="position-relative">
                                                                    <img src="<?= base_url($img->image_url) ?>" width="80" height="80" class="rounded shadow">
                                                                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-existing-image"
                                                                        data-id="<?= $img->id ?>" data-itinerary-id="<?= $item->id ?>">×</button>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12 mt-2">
                                                        <label class="form-label">Upload More Images</label>
                                                        <input type="file" class="form-control" name="itinerary[<?= $i ?>][images][]" multiple>
                                                    </div>
                                                    <div class="col-md-12 mt-2 text-end">
                                                        <button type="button" class="btn btn-danger btn-sm remove-itinerary">Delete</button>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>

                                        <!-- Single Day Itinerary Form -->
                                    
                                        <input type="hidden" name="tour_id" id="tour_id" value="<?= $tour->id ?>">
                                        <!-- <div class="mb-3">
                                            <label class="form-label">Section Title</label>
                                            <input type="text" class="form-control" name="section_title" placeholder="Itinerary" value="Itinerary">
                                        </div> -->

                                        <div id="itinerary-wrapper">
                                            <div class="itinerary-block border p-3 mb-3">
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <label class="form-label">Time</label>
                                                        <input type="text" class="form-control" name="itinerary[<?= count($itineraries) ?>][time]" placeholder="1">
                                                    </div>
                                                    <div class="col-md-10">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" class="form-control" name="itinerary[<?= count($itineraries) ?>][title]" placeholder="Enter Itinerary Title">
                                                    </div>

                                                    <div class="col-md-12 mt-2">
                                                        <textarea class="form-control" name="itinerary[<?= count($itineraries) ?>][description]" placeholder="Type text or paste a link"></textarea>
                                                    </div>

                                                    <div class="col-md-12 mt-2">
                                                        <label class="form-label">Add Gallery</label>
                                                        <input type="file" class="form-control" name="itinerary[<?= count($itineraries) ?>][images][]" multiple>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-primary" id="addItineraryBtn">+ Add Itinerary</button>
                                            <button type="submit" class="btn btn-success">Save Itinerary</button>
                                        </div>


                                </form>
                            <?php else: ?>

                                <!-- Multiday Itinerary Form -->
                                <form id="multiDayForm" enctype="multipart/form-data">
                                    <!-- <div class="mb-3">
                                        <label class="form-label">Section Title</label>
                                        <input type="text" class="form-control" name="section_title" value="Itinerary">
                                    </div> -->

                                    <?php foreach ($multi_day_itineraries as $i => $item): ?>
                                        <div class="border p-3 mb-3 multi-day-block" data-day="<?= $i + 1 ?>">
                                            <input type="hidden" name="days[<?= $i + 1 ?>][existing_id]" value="<?= $item->id ?>">
                                            <h6>Day <?= $i + 1 ?></h6>

                                            <div class="mb-2">
                                                <label>Itinerary Title</label>
                                                <input type="text" class="form-control" name="days[<?= $i + 1 ?>][title]" value="<?= esc($item->title) ?>">
                                            </div>

                                            <div class="mb-2">
                                                <label>Description</label>
                                                <textarea class="form-control" name="days[<?= $i + 1 ?>][description]"><?= esc($item->description) ?></textarea>
                                            </div>

                                            <div class="mb-2">
                                                <label>Accommodation</label>
                                                <input type="text" class="form-control" name="days[<?= $i + 1 ?>][accommodation]" value="<?= esc($item->accommodation) ?>">
                                            </div>

                                            <div class="mb-2">
                                                <label>Meals</label><br/>
                                                <?php
                                                    $meals = explode(',', $item->meals);
                                                ?>
                                                <label><input type="checkbox" name="days[<?= $i + 1 ?>][meals][]" value="Breakfast" <?= in_array('Breakfast', $meals) ? 'checked' : '' ?>> Breakfast</label>
                                                <label><input type="checkbox" name="days[<?= $i + 1 ?>][meals][]" value="Lunch" <?= in_array('Lunch', $meals) ? 'checked' : '' ?>> Lunch</label>
                                                <label><input type="checkbox" name="days[<?= $i + 1 ?>][meals][]" value="Dinner" <?= in_array('Dinner', $meals) ? 'checked' : '' ?>> Dinner</label>
                                            </div>

                                            <div class="mb-2">
                                                <label>Existing Images</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <?php foreach ($item->images as $img): ?>
                                                        <div class="position-relative">
                                                            <img src="<?= base_url($img->image_url) ?>" width="80" height="80" class="rounded shadow">
                                                            <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 remove-existing-image"
                                                                    data-id="<?= $img->id ?>" data-itinerary-id="<?= $item->id ?>">×</button>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <label>Upload More Images</label>
                                                <input type="file" name="days[<?= $i + 1 ?>][images][]" class="form-control" multiple>
                                            </div>

                                            <div class="col-md-12 mt-2 text-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-day-btn">Delete</button>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>




                                    
                                    <div id="multiDayWrapper">
                                        <!-- Dynamic day blocks will appear here -->
                                    </div>
                                    <button type="button" class="btn btn-outline-primary mt-2" id="addMultiDay">+ Add Itinerary</button>

                                    <div class="text-end mt-3">
                                        <button type="submit" class="btn btn-primary">Save Itinerary</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                            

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

        let itineraryIndex = <?= isset($itineraries) ? count($itineraries) : 0 ?>;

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
            //const tourId = localStorage.getItem('current_tour_id');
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
                        location.reload(); // 🔁 refresh the page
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

        $(document).on('click', '.remove-existing-image', function () {
            const btn = $(this);
            const imgId = btn.data('id');
            const itineraryId = btn.data('itinerary-id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'This image will be permanently removed!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: base_url + 'tours/delete_itinerary_image',
                        type: 'POST',
                        data: { id: imgId },
                        success: function (res) {
                            if (res.status === 'success') {
                                toastr.success(res.message);
                                btn.closest('.position-relative').remove(); // remove preview
                            } else {
                                toastr.error(res.message);
                            }
                        },
                        error: () => toastr.error('Failed to delete image.')
                    });
                }
            });
        });

        $(document).on('click', '.remove-itinerary', function () {
            const $block = $(this).closest('.itinerary-block');
            const existingId = $block.find('input[name$="[existing_id]"]').val();

            if (existingId) {
                // Existing entry: make AJAX call to soft delete
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This itinerary will be removed.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: base_url + 'tours/delete_itinerary/' + existingId,
                            type: 'POST',
                            dataType: 'json',
                            success: function (res) {
                                if (res.status === 'success') {
                                    toastr.success(res.message);
                                    $block.remove();
                                } else {
                                    toastr.error(res.message || 'Failed to delete.');
                                }
                            },
                            error: function () {
                                toastr.error('Something went wrong.');
                            }
                        });
                    }
                });

            } else {
                // New entry, not saved yet — just remove from DOM
                $block.remove();
            }
        });


        /// Multiday Itinerary
        let dayCount = <?= count($multi_day_itineraries ?? []) + 1 ?>;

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
                    <div class="col-md-12 mt-2 text-end">
                        <button type="button" class="btn btn-danger btn-sm remove-day-btn">Delete</button>
                    </div>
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
                        const updated = oldName.replace(/days\[\d+\]/g, `days[${newDay}]`);
                        $(this).attr('name', updated);
                    }
                });
            });

            dayCount = $('#multiDayWrapper .multi-day-block').length + 1;
        }

        // Add New Day Block
        $('#addMultiDay').on('click', function () {
            $('#multiDayWrapper').append(createMultiDayBlock(dayCount));
            dayCount++;
        });

        // Remove a Day Block
        // $(document).on('click', '.remove-day-btn', function () {
        //     $(this).closest('.multi-day-block').remove();
        //     reindexDayLabels();
        // });

        // On Itinerary Tab Click — Load default Day 1
        if ($('#multiDayWrapper .multi-day-block').length === 0) {
            $('#addMultiDay').trigger('click');
        }


        $('#multiDayForm').on('submit', function (e) {
            e.preventDefault();

            //const tourId = localStorage.getItem('current_tour_id');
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
                        location.reload(); // 🔁 refresh the page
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


        $(document).on('click', '.remove-day-btn', function () {
            const $block = $(this).closest('.multi-day-block');
            const existingId = $block.find('input[name$="[existing_id]"]').val(); // works for days[1][existing_id]

            if (existingId) {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This day's itinerary will be removed.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: base_url + 'tours/delete_itinerary/' + existingId,
                            type: 'POST',
                            dataType: 'json',
                            success: function (res) {
                                if (res.status === 'success') {
                                    toastr.success(res.message);
                                    $block.remove();
                                    reindexDayLabels(); // optional reindexing
                                    
                                } else {
                                    toastr.error(res.message || 'Failed to delete.');
                                }
                            },
                            error: function () {
                                toastr.error('Something went wrong.');
                            }
                        });
                    }
                });
            } else {
                // New block, not saved yet
                $block.remove();
                reindexDayLabels();
            }
        });







    });
</script>
