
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
                                    <a href="<?= base_url('tours/edit/' . $tour->id) ?>" class="nav-link" type="button" role="tab">General</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-itinerary/' . $tour->id) ?>" class="nav-link" type="button">Itinerary</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-includes/' . $tour->id) ?>" class="nav-link active" type="button">Includes</a>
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

                               

                               <!-- Includes Section -->
                                <div class="col-md-12 mt-4">
                                    <h5 class="mb-3">Includes</h5>
                                    <input type="text" class="form-control mb-2" name="includes_title" value="The Cost Includes" readonly>

                                    <label class="form-label">List of Includes</label>
                                    <div id="includes-wrapper">
                                        <?php if (!empty($includes)): ?>
                                            <?php foreach ($includes as $i => $item): ?>
                                                <div class="input-group mb-2 include-item">
                                                    <span class="input-group-text">1.</span>
                                                    <input type="text" name="includes[]" class="form-control" value="<?= esc($item->text) ?>">
                                                    <?php if ($i !== 0): ?>
                                                        <button type="button" class="btn btn-danger remove-include">×</button>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="input-group mb-2 include-item">
                                                <span class="input-group-text">1.</span>
                                                <input type="text" name="includes[]" class="form-control" placeholder="Enter include item">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary" id="add-include">+ Add More</button>
                                </div>

                                <!-- Excludes Section -->
                                <div class="col-md-12 mt-5">
                                    <h5 class="mb-3">Excludes</h5>
                                    <input type="text" class="form-control mb-2" name="excludes_title" value="The Cost Excludes" readonly>

                                    <label class="form-label">List of Excludes</label>
                                    <div id="excludes-wrapper">
                                        <?php if (!empty($excludes)): ?>
                                            <?php foreach ($excludes as $i => $item): ?>
                                                <div class="input-group mb-2 exclude-item">
                                                    <span class="input-group-text">1.</span>
                                                    <input type="text" name="excludes[]" class="form-control" value="<?= esc($item->text) ?>">
                                                    <?php if ($i !== 0): ?>
                                                        <button type="button" class="btn btn-danger remove-exclude">×</button>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="input-group mb-2 exclude-item">
                                                <span class="input-group-text">1.</span>
                                                <input type="text" name="excludes[]" class="form-control" placeholder="Enter exclude item">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary" id="add-exclude">+ Add More</button>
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

    function reindexItems(wrapperSelector, itemClass) {
        $(`${wrapperSelector} .${itemClass}`).each(function (index) {
            $(this).find('.input-group-text').text((index + 1) + '.');
        });
    }

    $('#add-include').on('click', function () {
        const newItem = `
            <div class="input-group mb-2 include-item">
                <span class="input-group-text">#.</span>
                <input type="text" name="includes[]" class="form-control" placeholder="Enter include item">
                <button type="button" class="btn btn-danger remove-include">×</button>
            </div>`;
        $('#includes-wrapper').append(newItem);
        reindexItems('#includes-wrapper', 'include-item');
    });

    $('#add-exclude').on('click', function () {
        const newItem = `
            <div class="input-group mb-2 exclude-item">
                <span class="input-group-text">#.</span>
                <input type="text" name="excludes[]" class="form-control" placeholder="Enter exclude item">
                <button type="button" class="btn btn-danger remove-exclude">×</button>
            </div>`;
        $('#excludes-wrapper').append(newItem);
        reindexItems('#excludes-wrapper', 'exclude-item');
    });

    $(document).on('click', '.remove-include', function () {
        $(this).closest('.include-item').remove();
        reindexItems('#includes-wrapper', 'include-item');
    });

    $(document).on('click', '.remove-exclude', function () {
        $(this).closest('.exclude-item').remove();
        reindexItems('#excludes-wrapper', 'exclude-item');
    });

    $('#tourForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url: base_url + 'tours/save_includes_excludes',
            type: 'POST',
            data: $(this).serialize(),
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

});

</script>
