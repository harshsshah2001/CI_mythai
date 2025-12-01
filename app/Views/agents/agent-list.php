

<div class="app-content">
    <div class="content-wrapper">
        <div class="container-fluid">

        <?php if (has_permission('agent.create')): ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Add Agent</h5>
                        </div>
                        <div class="card-body">
                            <form class="row g-3" method="post" action="<?= base_url('agents/save') ?>" id="agentForm" enctype="multipart/form-data">
                                <div class="col-md-3">
                                    <label class="form-label">Agency Name</label>
                                    <input type="text" name="agency_name" class="form-control" placeholder="Enter agency name">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Contact Person</label>
                                    <input type="text" name="contact_person" class="form-control" placeholder="Contact person name" >
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Agency Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="example@agency.com" >
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" placeholder="10-digit number" >
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">WhatsApp Number</label>
                                    <input type="text" name="whatsapp" class="form-control" placeholder="WhatsApp number">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" placeholder="City name" >
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">State</label>
                                    <input type="text" name="state" class="form-control" placeholder="State" >
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Country</label>
                                    <input type="text" name="country" class="form-control" value="Thailand" >
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label">Brand Logo</label>
                                    <div id="customDropzone" class="dropzone-custom">
                                        <img id="previewImage" src="" alt="Preview" />
                                        <div class="dropzone-placeholder" id="dropzonePlaceholder">
                                        <i class="fas fa-image"></i>
                                        <p>Click or drop image</p>
                                        </div>
                                    </div>
                                    <input type="file" id="featured_image" name="featured_image" style="display:none;">
                                </div>

                                <div class="col-4">
                                    <label class="form-label">Full Address</label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Agency full address" ></textarea>
                                </div>


                                <div class="col-4">
                                    <label class="form-label">Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes or message"></textarea>
                                </div>

                               
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save Agent</button>
                                </div>
                                
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

            
        <?php if (has_permission('agent.view')): ?>
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Agent List</h5>
                        </div>
                        <div class="card-body">
                            <table id="datatable1" class="display w-100">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Agency Name</th>
                                        <th>Contact Person</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>City</th>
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



<!-- Edit Agent Modal -->
<div class="modal fade" id="editAgentModal" tabindex="-1" aria-labelledby="editAgentModalLabel" aria-hidden="true" enctype="multipart/form-data">
    <div class="modal-dialog modal-lg">
        <form id="editAgentForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAgentModalLabel">Edit Agent</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <!-- Hidden ID -->
                    <input type="hidden" name="id" id="edit_agent_id">

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Agency Name</label>
                            <input type="text" class="form-control" name="agency_name" id="edit_agency_name" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" name="contact_person" id="edit_contact_person" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_email" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" name="phone" id="edit_phone" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" name="whatsapp" id="edit_whatsapp">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" id="edit_city">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" id="edit_state">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" name="country" id="edit_country">
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" id="edit_address" rows="2"></textarea>
                        </div>

                        <div class="col-6 mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" name="notes" id="edit_notes" rows="2"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label>Brand Logo</label>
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
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Agent</button>
                </div>
            </div>
        </form>
    </div>
</div>



<script>
$(document).ready(function () {
    const base_url = "<?= base_url() ?>";

    $('#agentForm').validate({
        rules: {
            agency_name: { required: true },
            contact_person: { required: true },
            email: { required: true, email: true },
            phone: {
                required: true,
                digits: true,
                minlength: 10,
                maxlength: 10
            },
            whatsapp: {
                required: true, 
                digits: true,
                minlength: 10,
                maxlength: 10
            },
            city: { required: true },
            state: { required: true },
            country: { required: true },
            address: { required: true }
        },
        messages: {
            agency_name: "Please enter agency name",
            contact_person: "Please enter contact person",
            email: "Please enter a valid email",
            phone: "Please enter phone number",
            whatsapp: "Please enter whatsapp number",
            city: "Please enter city",
            state: "Please enter state",
            country: "Please enter country",
            address: "Please enter address"
        },
        errorClass: 'text-danger',
        errorElement: 'div',

        submitHandler: function (form) {
            Swal.fire({
                title: 'Saving...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: base_url + 'agents/save',
                type: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        Swal.fire('Success', res.message, 'success');
                        form.reset();
                        $('#agentForm').validate().resetForm();
                        $('#previewImage').hide();
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                },
                error: function () {
                    Swal.close();
                    Swal.fire('Oops!', 'Something went wrong.', 'error');
                }
            });
        }
    });

    function validateFieldUniqueness(fieldName) {
        const input = $(`[name="${fieldName}"]`);
        const value = input.val().trim();

        if (!value) return;

        $.post(base_url + 'agents/check-unique', {
            type: fieldName,
            value: value
        }, function (res) {
            const parent = input.closest('.form-group, .col-md-6, .col-md-4');
            parent.find('.unique-error').remove();

            if (res.status === 'taken') {
                input.addClass('is-invalid');
                input.after(`<div class="text-danger unique-error">${fieldName.replace('_', ' ')} already exists</div>`);
                $('#agentForm button[type="submit"]').prop('disabled', true);
            } else {
                input.removeClass('is-invalid');
                parent.find('.unique-error').remove();
                // Check if other fields are clean
                const otherInvalids = $('.unique-error').length;
                $('#agentForm button[type="submit"]').prop('disabled', otherInvalids > 0);
            }
        }, 'json');
    }

    // Trigger on blur
    ['email', 'phone', 'whatsapp'].forEach(field => {
        $(`[name="${field}"]`).on('blur', function () {
            validateFieldUniqueness(field);
        });
    });

    var can_edit_agent = <?= has_permission('agent.edit') ? 'true' : 'false'; ?>;
    var can_delete_agent = <?= has_permission('agent.delete') ? 'true' : 'false'; ?>;
  
    $('#datatable1').DataTable({
        serverSide: true,
        processing: true,
        pageLength: 50,
        order: [[0, 'desc']], 
        ajax: {
            url: "<?= base_url('agents/get_agents_data') ?>",
            type: "POST"
        },
        columns: [
            { data: 'no' },
            { data: 'agency_name' },
            { data: 'contact_person' },
            { data: 'email' },
            { data: 'phone' },
            { data: 'city' },
            {
                data: 'id',
                orderable: false,
                render: function (id, type, row) {
                    const checked = row.status == 1 ? 'checked' : '';

                    let actions = `
                        <div class="d-flex align-items-center gap-2">
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input agent-status-toggle"
                                    type="checkbox"
                                    data-id="${id}"
                                    ${checked}
                                    title="Toggle Status">
                            </div>
                    `;

                    if (can_edit_agent) {
                        actions += `
                            <i class="fas fa-file-pen text-info edit-agent" data-id="${id}" style="cursor:pointer;" title="Edit"></i>
                        `;
                    }

                    if (can_delete_agent) {
                        actions += `
                            <i class="fas fa-trash-alt text-danger delete-agent" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>
                        `;
                    }

                    actions += `</div>`;

                    return actions;
                }
            }




        ]
    });


    $(document).on('click', '.delete-agent', function () {
        const id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This agent will be deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {

                Swal.fire({
                    title: 'Deleting...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "<?= base_url('agents/delete') ?>",
                    type: "POST",
                    data: { id },
                    dataType: "json",
                    success: function (res) {
                        Swal.close();

                        if (res.status === 'success') {
                            toastr.success(res.message);
                            $('#datatable1').DataTable().ajax.reload(null, false);
                        } else {
                            toastr.error(res.message);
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


    $(document).on('click', '.edit-agent', function () {
        const id = $(this).data('id');

        $.ajax({
            url: '<?= base_url('agents/get_agent') ?>',
            type: 'POST',
            data: { id },
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    const a = res.data;

                    $('#edit_agent_id').val(a.id);
                    $('#edit_agency_name').val(a.agency_name);
                    $('#edit_contact_person').val(a.contact_person);
                    $('#edit_email').val(a.email);
                    $('#edit_phone').val(a.phone);
                    $('#edit_whatsapp').val(a.whatsapp);
                    $('#edit_city').val(a.city);
                    $('#edit_state').val(a.state);
                    $('#edit_country').val(a.country);
                    $('#edit_address').val(a.address);
                    $('#edit_notes').val(a.notes);


                    if (a.image_url) {
                    $('#editPreviewImage').attr('src', a.image_url).show();
                    $('#editDropzonePlaceholder').hide();
                    } else {
                    $('#editPreviewImage').hide();
                    $('#editDropzonePlaceholder').show();
                    }


                    $('#editAgentModal').modal('show');

                    setTimeout(() => {
                        initImageDropzone('#editCustomDropzone', '#edit_featured_image', '#editPreviewImage', '#editDropzonePlaceholder');
                    }, 300);


                } else {
                    toastr.error('Agent not found');
                }
            },
            error: function () {
                toastr.error('Error loading agent data.');
            }
        });
    });

    $('#editAgentForm').validate({
        rules: {
            agency_name: { required: true },
            contact_person: { required: true },
            email: { required: true, email: true },
            phone: { required: true, digits: true, minlength: 10, maxlength: 10 },
            whatsapp: { digits: true, minlength: 10, maxlength: 10 },
            city: { required: true },
            state: { required: true },
            country: { required: true },
            address: { required: true }
        },
        messages: {
            agency_name: "Agency name is required",
            contact_person: "Contact person is required",
            email: {
                required: "Email is required",
                email: "Enter a valid email"
            },
            phone: {
                required: "Phone is required",
                digits: "Only digits allowed",
                minlength: "Phone must be 10 digits",
                maxlength: "Phone must be 10 digits"
            },
            whatsapp: {
                digits: "Only digits allowed",
                minlength: "WhatsApp must be 10 digits",
                maxlength: "WhatsApp must be 10 digits"
            },
            city: "City is required",
            state: "State is required",
            country: "Country is required",
            address: "Address is required"
        },
        submitHandler: function (form) {
            const formData = new FormData(form);
            // SweetAlert loader
            Swal.fire({
                title: 'Updating Agent...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            // Submit via AJAX
            $.ajax({
                url: '<?= base_url('agents/update') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    Swal.close();

                    if (res.status === 'success') {
                        toastr.success(res.message);
                        $('#editAgentModal').modal('hide');
                        $('#datatable1').DataTable().ajax.reload(null, false);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function () {
                    Swal.close();
                    toastr.error('Something went wrong. Please try again.');
                }
            });
        }
    });


    $(document).on('change', '.agent-status-toggle', function () {
        const id = $(this).data('id');
        const newStatus = $(this).is(':checked') ? 1 : 0;

        Swal.fire({
            title: 'Updating status...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false
        });

        $.post('<?= base_url('agents/update_status') ?>', {
            id: id,
            status: newStatus
        }, function (res) {
            Swal.close();
            if (res.status === 'success') {
                toastr.success(res.message);
            } else {
                toastr.error(res.message || 'Failed to update status');
            }
        }, 'json').fail(function () {
            Swal.close();
            toastr.error('Error updating status');
        });
    });









});
</script>
