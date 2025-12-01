<?php /* attraction-list.php */ ?>

<div class="app-content">
  <div class="content-wrapper">
    <div class="container-fluid">

      <?php if (has_permission('attraction.create')): ?>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title">Add Attraction</h5>
            </div>
            <div class="card-body">
              <form class="row g-3" method="post" action="<?= base_url('attractions/save') ?>" id="attractionForm">
                <div class="col-md-6">
                  <label class="form-label">Attraction Name</label>
                  <input type="text" name="attraction_name" class="form-control" placeholder="Enter attraction name">
                  <br />
                  <label class="form-label">Description</label>
                  <textarea name="description" class="form-control" placeholder="Enter description"></textarea>
                </div>

                <div class="col-md-3">
                  <label class="form-label">Attraction Image</label>
                  <div id="customDropzone" class="dropzone-custom">
                    <img id="previewImage" src="" alt="Preview" />
                    <div class="dropzone-placeholder" id="dropzonePlaceholder">
                      <i class="fas fa-image"></i>
                      <p>Click or drop image</p>
                    </div>
                  </div>
                  <input type="file" id="featured_image" name="featured_image" style="display:none;">
                </div>

                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-primary">Save Attraction</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php if (has_permission('attraction.view')): ?>
      <div class="row">
        <div class="col">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title">Attractions</h5>
            </div>
            <div class="card-body">
              <table id="datatable1" class="display w-100">
                <thead>
                  <tr>
                    <th>No.</th>
                    <th>Attractions</th>
                    <th>Description</th>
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

<div class="modal fade" id="editAttractionModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editAttractionForm" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit_id">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Attraction</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <div class="col-md-6">
            <label>Attraction Name</label>
            <input type="text" name="attraction_name" id="edit_attraction_name" class="form-control">
            <br>
            <label>Description</label>
            <textarea name="description" id="edit_description" class="form-control"></textarea>
          </div>
          <div class="col-md-6">
            <label>Attraction Image</label>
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
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update Attraction</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function () {
  $('#attractionForm').validate({
    rules: { attraction_name: { required: true } },
    submitHandler: function (form) {
      const formData = new FormData(form);
      $.ajax({
        url: "<?= base_url('attractions/save') ?>",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function () {
          Swal.fire({ title: 'Saving...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        },
        success: function (res) {
          Swal.close();
          if (res.status === 'success') {
            toastr.success(res.message);
            form.reset();
            $('#previewImage').hide();
            $('#datatable1').DataTable().ajax.reload(null, false);
          } else {
            toastr.error(res.message || 'Failed to save attraction');
          }
        },
        error: function () {
          Swal.close();
          toastr.error('Something went wrong. Please try again.');
        }
      });
    }
  });

  $('#datatable1').DataTable({
    serverSide: true,
    processing: true,
    pageLength: 50,
    order: [[0, 'desc']],
    ajax: { url: "<?= base_url('attractions/get_attractions_data') ?>", type: "POST" },
    columns: [
      { data: 'no' },
      {
        data: 'image',
        orderable: false,
        render: function (image, type, row) {
          return `
            <div class="d-flex align-items-center">
              <img src="${image}" alt="${row.name}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; margin-right: 10px;">
              <span>${row.name}</span>
            </div>`;
        }
      },
      { data: 'description' },
      {
        data: 'id',
        orderable: false,
        render: function (id) {
          let buttons = '<div class="d-flex align-items-center gap-2">';
          <?php if (has_permission('attraction.edit')): ?>
          buttons += `<i class="fas fa-pen text-info edit-attraction" data-id="${id}" style="cursor:pointer;" title="Edit"></i>`;
          <?php endif; ?>
          <?php if (has_permission('attraction.delete')): ?>
          buttons += `<i class="fas fa-trash text-danger delete-attraction" data-id="${id}" style="cursor:pointer; margin-left: 12px;" title="Delete"></i>`;
          <?php endif; ?>
          buttons += '</div>';
          return buttons;
        }
      }
    ]
  });

  $(document).on('click', '.delete-attraction', function () {
    const id = $(this).data('id');
    Swal.fire({
      title: 'Are you sure?',
      text: "This attraction will be deleted!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!',
      reverseButtons: true
    }).then((result) => {
      if (result.isConfirmed) {
        $.post('<?= base_url("attractions/delete") ?>', { id }, function (res) {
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

  $(document).on('click', '.edit-attraction', function () {
    const id = $(this).data('id');
    $.post('<?= base_url("attractions/get_attraction") ?>', { id }, function (res) {
      if (res.status === 'success') {
        const a = res.data;
        $('#edit_id').val(a.id);
        $('#edit_attraction_name').val(a.name);
        $('#edit_description').val(a.description);
        if (a.image_url) {
          $('#editPreviewImage').attr('src', a.image_url).show();
          $('#editDropzonePlaceholder').hide();
        } else {
          $('#editPreviewImage').hide();
          $('#editDropzonePlaceholder').show();
        }
        $('#editAttractionModal').modal('show');
        setTimeout(() => {
          initImageDropzone('#editCustomDropzone', '#edit_featured_image', '#editPreviewImage', '#editDropzonePlaceholder');
        }, 300);
      } else {
        toastr.error(res.message || 'Failed to load attraction.');
      }
    }, 'json');
  });

  $('#editAttractionForm').validate({
    rules: { attraction_name: { required: true } },
    submitHandler: function (form) {
      const formData = new FormData(form);
      $.ajax({
        url: "<?= base_url('attractions/update') ?>",
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        beforeSend: function () {
          Swal.fire({ title: 'Updating...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        },
        success: function (res) {
          Swal.close();
          if (res.status === 'success') {
            toastr.success(res.message);
            $('#editAttractionModal').modal('hide');
            $('#datatable1').DataTable().ajax.reload(null, false);
          } else {
            toastr.error(res.message || 'Failed to update attraction');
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
</script>