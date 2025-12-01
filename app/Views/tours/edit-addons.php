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
                                    <a href="<?= base_url('tours/edit-includes/' . $tour->id) ?>" class="nav-link" type="button">Includes</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-addons/' . $tour->id) ?>" class="nav-link active" type="button">Addons</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-prices/' . $tour->id) ?>" class="nav-link" type="button">Price</a>
                                </li>
                            </ul>
                            <form class="row g-3" method="post" action="#" enctype="multipart/form-data" id="addonsForm">
                                <input type="hidden" name="tour_id" value="<?= $tour->id ?>">
                                <div class="col-md-12 mt-4">
                                    <h5 class="mb-3">Tour Add-ons</h5>
                                    <div class="addon-header d-flex mb-2">
                                        <div class="col-2 text-center"><strong>Upload</strong></div>
                                        <div class="col-3 text-center"><strong>Title</strong></div>
                                        <div class="col-2 text-center"><strong>Price</strong></div>
                                        <div class="col-4 text-center"><strong>Description</strong></div>
                                        <div class="col-1 text-center"><strong>Actions</strong></div>
                                    </div>
                                    <div id="addons-wrapper">
                                        <?php if (!empty($addons)): ?>
                                            <?php foreach ($addons as $i => $addon): ?>
                                                <div class="row g-2 mb-3 addon-item align-items-center">
                                                    <input type="hidden" name="addons[<?= $i ?>][existing_id]" value="<?= $addon->id ?>">
                                                    <div class="col-2 text-center">
                                                        <div class="image-upload-wrapper position-relative">
                                                            <input type="file" name="addons[<?= $i ?>][image]" class="addon-image-input d-none">
                                                            <div class="image-preview-box text-center p-2">
                                                                <?php if (!empty($addon->image)): ?>
                                                                    <div class="position-relative d-inline-block">
                                                                        <img src="<?= base_url($addon->image) ?>" class="img-preview rounded shadow" width="80">
                                                                        <button type="button" class="btn btn-sm btn-danger remove-preview position-absolute top-0 end-0">×</button>
                                                                        <div class="text-center mt-1">
                                                                            <small class="text-primary change-image" style="cursor:pointer;">Change Image</small>
                                                                        </div>
                                                                        <input type="hidden" name="addons[<?= $i ?>][remove_image]" value="0" class="remove-image-flag">
                                                                    </div>
                                                                <?php else: ?>
                                                                    <div class="upload-placeholder" style="cursor:pointer;">
                                                                        <i class="fas fa-cloud-upload-alt fs-3 text-primary"></i>
                                                                        <p class="text-primary">Click to upload</p>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="text" name="addons[<?= $i ?>][title]" value="<?= esc($addon->title) ?>" class="form-control" placeholder="Title here">
                                                    </div>
                                                    <div class="col-2">
                                                        <input type="number" name="addons[<?= $i ?>][price]" value="<?= esc($addon->price) ?>" class="form-control" step="0.01" value="250">
                                                    </div>
                                                    <div class="col-4">
                                                        <textarea name="addons[<?= $i ?>][description]" class="form-control" placeholder="Description here"><?= esc($addon->description) ?></textarea>
                                                    </div>
                                                    <div class="col-1 text-center">
                                                        <button type="button" class="btn btn-danger btn-sm remove-addon">Delete</button>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="row g-2 mb-3 addon-item align-items-center">
                                                <div class="col-2 text-center">
                                                    <div class="image-upload-wrapper position-relative">
                                                        <input type="file" name="addons[0][image]" class="addon-image-input d-none">
                                                        <div class="image-preview-box text-center p-2">
                                                            <div class="upload-placeholder" style="cursor:pointer;">
                                                                <i class="fas fa-cloud-upload-alt fs-3 text-primary"></i>
                                                                <p class="text-primary">Click to upload</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-3">
                                                    <input type="text" name="addons[0][title]" class="form-control" placeholder="Title here">
                                                </div>
                                                <div class="col-2">
                                                    <input type="number" name="addons[0][price]" class="form-control" step="0.01" value="250">
                                                </div>
                                                <div class="col-4">
                                                    <textarea name="addons[0][description]" class="form-control" rows="1" placeholder="Description here"></textarea>
                                                </div>
                                                <div class="col-1 text-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-addon">Delete</button>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary mt-3" id="addAddonBtn">+ Add More Options</button>
                                </div>
                                <div class="col-md-12 text-end mt-2">
                                    <button type="submit" class="btn btn-success">Save Addons</button>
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
    // Image upload handling
    $(document).on('click', '.upload-placeholder', function () {
        $(this).closest('.image-upload-wrapper').find('.addon-image-input').trigger('click');
    });

    $(document).on('change', '.addon-image-input', function () {
        const input = this;
        const wrapper = $(this).closest('.image-upload-wrapper');
        const previewBox = wrapper.find('.image-preview-box');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewBox.html(`
                    <div class="position-relative d-inline-block">
                        <img src="${e.target.result}" class="img-preview rounded shadow" width="80">
                        <button type="button" class="btn btn-sm btn-danger remove-preview position-absolute top-0 end-0">×</button>
                        <div class="text-center mt-1">
                            <small class="text-primary change-image" style="cursor:pointer;">Change Image</small>
                        </div>
                    </div>
                `);
            };
            reader.readAsDataURL(input.files[0]);
        }
    });

    $(document).on('click', '.change-image', function () {
        $(this).closest('.image-upload-wrapper').find('.addon-image-input').trigger('click');
    });

    $(document).on('click', '.remove-preview', function () {
        const wrapper = $(this).closest('.image-upload-wrapper');
        wrapper.find('.addon-image-input').val('');
        wrapper.find('.image-preview-box').html(`
            <div class="upload-placeholder" style="cursor:pointer;">
                <i class="fas fa-cloud-upload-alt fs-3 text-primary"></i>
                <p class="text-primary">Click to upload</p>
            </div>
        `);

        // Set remove_image to 1 if it's an existing image
        const hiddenInput = wrapper.find('.remove-image-flag');
        if (hiddenInput.length) {
            hiddenInput.val(1);
        }
    });


    // Add more addons
    let addonIndex = $('#addons-wrapper .addon-item').length;

    $('#addAddonBtn').on('click', function () {
        $('#addons-wrapper').append(`
            <div class="row g-2 mb-3 addon-item align-items-center">
                <div class="col-2 text-center">
                    <div class="image-upload-wrapper position-relative">
                        <input type="file" name="addons[${addonIndex}][image]" class="addon-image-input d-none">
                        <div class="image-preview-box text-center p-2">
                            <div class="upload-placeholder" style="cursor:pointer;">
                                <i class="fas fa-cloud-upload-alt fs-3 text-primary"></i>
                                <p class="text-primary">Click to upload</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <input type="text" name="addons[${addonIndex}][title]" class="form-control" placeholder="Title here">
                </div>
                <div class="col-2">
                    <input type="number" step="0.01" name="addons[${addonIndex}][price]" class="form-control" value="250">
                </div>
                <div class="col-4">
                    <textarea name="addons[${addonIndex}][description]" class="form-control" placeholder="Description here"></textarea>
                </div>
                <div class="col-1 text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-addon">Delete</button>
                </div>
            </div>
        `);
        addonIndex++;
    });

    // Remove addon
    $(document).on('click', '.remove-addon', function () {
        $(this).closest('.addon-item').remove();
    });

    // Form submission
    $('#addonsForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '<?= base_url('tours/save_addons') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                Swal.close();
                if (res.status === 'success') {
                    toastr.success(res.message);
                    setTimeout(() => location.reload(), 1000);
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