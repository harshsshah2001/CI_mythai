<?php
// Assuming $tour and $packages are available
?>
<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Edit Tour Prices</h5>
                        </div>
                        <div class="card-body">
                            <!-- Tabs -->
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit/' . $tour->id) ?>" class="nav-link" role="tab">General</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-itinerary/' . $tour->id) ?>" class="nav-link" role="tab">Itinerary</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-includes/' . $tour->id) ?>" class="nav-link" role="tab">Includes</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="<?= base_url('tours/edit-addons/' . $tour->id) ?>" class="nav-link" role="tab">Addons</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a href="#" class="nav-link active" role="tab">Prices</a>
                                </li>
                            </ul>

                            <form method="post" action="#" enctype="multipart/form-data" id="pricesForm">
                                <!-- Package Type Toggle -->
                                <div class="mb-4">
                                    <label class="form-label">Select Package Type</label>
                                    <div class="btn-group" role="group">
                                        <input type="hidden" name="price_package_type" id="price_package_type" value="<?= esc($default_package_type) ?>">
                                        <button type="button" class="btn btn-outline-primary" id="toggleSingle">Single</button>
                                        <button type="button" class="btn btn-outline-primary" id="toggleMultiple">Multiple</button>
                                    </div>
                                </div>

                                <input type="hidden" name="tour_id" value="<?= $tour->id ?>">

                                <!-- Single Price Form -->
                                <div id="singlePriceSection">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label>Selling Price</label>
                                            <input type="number" step="0.01" name="single[selling_price]" value="<?= esc($packages[0]->price->selling_price ?? '') ?>" class="form-control" placeholder="e.g. 250">
                                        </div>
                                        <div class="col-md-6">
                                            <label>Crossed Price</label>
                                            <input type="number" step="0.01" name="single[crossed_price]" value="<?= esc($packages[0]->price->crossed_price ?? '') ?>" class="form-control" placeholder="e.g. 320">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Min Pax</label>
                                            <input type="number" name="single[min_pax]" value="<?= esc($packages[0]->price->min_pax ?? 0) ?>" class="form-control">
                                        </div>
                                        <div class="col-md-3">
                                            <label>Max Pax</label>
                                            <input type="number" name="single[max_pax]" value="<?= esc($packages[0]->price->max_pax ?? '') ?>" class="form-control">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-center">
                                            <div class="form-check mt-4">
                                                <input type="checkbox" class="form-check-input" name="single[group_discount]" value="1" <?= !empty($packages[0]->price->group_discount) ? 'checked' : '' ?> >
                                                <label class="form-check-label">Group Discount</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Multi Package Section -->
                                <div id="multiPriceSection" class="d-none">
                                    <div class="col-md-12 mt-4">
                                        <h5 class="mb-3">Tour Packages</h5>
                                        <div id="packages-wrapper">
                                            <?php foreach ($packages as $i => $pkg): if (($pkg->package_type ?? 'single') === 'multiple'): ?>

                                               

                                                

                                                <div class="package-block existing-package-block border rounded p-3 mb-3 position-relative">
                                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-package-block" style="z-index:10;">×</button>
                                                        <input type="hidden" name="packages[<?= $i ?>][remove]" class="remove-flag" value="0">
                                                        <input type="hidden" name="packages[<?= $i ?>][existing_id]" value="<?= $pkg->id ?>">
                                                    <div class="row g-2">
                                                        
                                                        <div class="col-md-4"><input type="text" name="packages[<?= $i ?>][package_name]" class="form-control" placeholder="Package Name" value="<?= esc($pkg->package_name) ?>"></div>
                                                        <div class="col-md-4"><input type="text" name="packages[<?= $i ?>][label]" class="form-control" placeholder="Label (optional)" value="<?= esc($pkg->label) ?>"></div>
                                                        <div class="col-md-4">
                                                            <div class="form-check mt-2">
                                                                <input type="checkbox" name="packages[<?= $i ?>][is_default]" value="1" class="form-check-input" <?= $pkg->is_default ? 'checked' : '' ?> >
                                                                <label class="form-check-label">Set as default</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3"><input type="number" step="0.01" name="packages[<?= $i ?>][selling_price]" class="form-control" placeholder="Selling Price" value="<?= esc($pkg->price->selling_price ?? '') ?>"></div>
                                                        <div class="col-md-3"><input type="number" step="0.01" name="packages[<?= $i ?>][crossed_price]" class="form-control" placeholder="Crossed Price" value="<?= esc($pkg->price->crossed_price ?? '') ?>"></div>
                                                        <div class="col-md-3"><input type="number" name="packages[<?= $i ?>][min_pax]" class="form-control" placeholder="Min Pax" value="<?= esc($pkg->price->min_pax ?? '') ?>"></div>
                                                        <div class="col-md-3"><input type="number" name="packages[<?= $i ?>][max_pax]" class="form-control" placeholder="Max Pax" value="<?= esc($pkg->price->max_pax ?? '') ?>"></div>
                                                        <div class="col-md-12 mt-2">
                                                            <textarea name="packages[<?= $i ?>][description]" class="form-control" rows="2" placeholder="Description"><?= esc($pkg->details->description ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php endif; endforeach; ?>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary mt-3" id="addPackageBtn">+ Add Package</button>
                                    </div>
                                </div>

                                <div class="col-md-12 text-end mt-4">
                                    <button type="submit" class="btn btn-success">Save Prices</button>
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
    let packageIndex = <?= isset($packages) ? count($packages) : 1 ?>;

    function toggleType(type) {
        $('#price_package_type').val(type);
        if (type === 'multiple') {
            $('#singlePriceSection').addClass('d-none');
            $('#multiPriceSection').removeClass('d-none');
            $('#toggleMultiple').addClass('active');
            $('#toggleSingle').removeClass('active');
        } else {
            $('#singlePriceSection').removeClass('d-none');
            $('#multiPriceSection').addClass('d-none');
            $('#toggleSingle').addClass('active');
            $('#toggleMultiple').removeClass('active');
        }
    }

    // Initial setup based on prefilled value
    toggleType($('#price_package_type').val());

    $('#toggleSingle').on('click', function () { toggleType('single'); });
    $('#toggleMultiple').on('click', function () { toggleType('multiple'); });

    function createPackageBlock(i, existingData = {}) {
        return `<div class="package-block border rounded p-3 mb-3 position-relative">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 remove-package-block" style="z-index:10;">×</button>


            <input type="hidden" name="packages[${i}][existing_id]" value="${existingData.id || ''}">

            <div class="row g-2">
                <div class="col-md-4"><input type="text" name="packages[${i}][package_name]" class="form-control" placeholder="Package Name" value="${existingData.package_name || ''}"></div>
                <div class="col-md-4"><input type="text" name="packages[${i}][label]" class="form-control" placeholder="Label (optional)" value="${existingData.label || ''}"></div>
                <div class="col-md-4">
                    <div class="form-check mt-2">
                        <input type="checkbox" name="packages[${i}][is_default]" value="1" class="form-check-input" ${existingData.is_default ? 'checked' : ''}>
                        <label class="form-check-label">Set as default</label>
                    </div>
                </div>
                <div class="col-md-3"><input type="number" step="0.01" name="packages[${i}][selling_price]" class="form-control" placeholder="Selling Price" value="${existingData.selling_price || ''}"></div>
                <div class="col-md-3"><input type="number" step="0.01" name="packages[${i}][crossed_price]" class="form-control" placeholder="Crossed Price" value="${existingData.crossed_price || ''}"></div>
                <div class="col-md-3"><input type="number" name="packages[${i}][min_pax]" class="form-control" placeholder="Min Pax" value="${existingData.min_pax || ''}"></div>
                <div class="col-md-3"><input type="number" name="packages[${i}][max_pax]" class="form-control" placeholder="Max Pax" value="${existingData.max_pax || ''}"></div>
                <div class="col-md-12 mt-2">
                    <textarea name="packages[${i}][description]" class="form-control" rows="2" placeholder="Description">${existingData.description || ''}</textarea>
                </div>
            </div>
        </div>`;
    }


    $('#addPackageBtn').on('click', function () {
        $('#packages-wrapper').append(createPackageBlock(packageIndex));
        packageIndex++;
    });


 

    $(document).on('click', '.remove-package-block', function () {
        const $block = $(this).closest('.package-block');

        // If it’s an existing package, mark it for removal and hide
        if ($block.hasClass('existing-package-block')) {
            $block.find('.remove-flag').val('1');
            $block.hide(); // hide from view but keep data in form
        } else {
            $block.remove(); // newly added block — just remove
        }
    });


    $('#pricesForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        $.ajax({
            url: '<?= base_url('tours/save_prices') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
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
