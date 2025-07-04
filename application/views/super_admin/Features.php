<?php include "header.php"; ?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Features (Permissions)</h4>
                        </div>
                        <div class="card-body">
                            <div class="listjs-table" id="featuresList">
                                <div class="row g-4 mb-3">
                                    <div class="col-sm-auto d-flex gap-2">
                                        <div>
                                            <button type="button" class="btn btn-info add-btn" data-bs-toggle="modal"
                                                id="create-feature-btn" data-bs-target="#showFeatureModal"><i
                                                    class="ri-add-line align-bottom me-1"></i> Add
                                                Feature</button>
                                        </div>
                                        </div>
                                </div>

                                <div class="table-responsive table-card mt-3 mb-1">
                                    <table class="table align-middle table-nowrap" id="featuresTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col">ID</th>
                                                <th  data-sort="feature_name">Feature Name</th>
                                                <th  data-sort="status">Status</th>
                                                <th  data-sort="created_at">Created At</th>
                                                <th  data-sort="action">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">
                                            <?php if (isset($features) && !empty($features)): ?>
                                                <?php foreach ($features as $feature): ?>
                                                    <tr>
                                                        <td><?= $feature->id; ?></td>
                                                        <td class="feature_name"><?= $feature->feature_name; ?></td>
                                                        <td class="status"><?= $feature->status; ?></td>
                                                        <td class="created_at"><?= $feature->created_at; ?></td>
                                                        <td>
                                                            <div class="d-flex gap-2">
                                                                <div class="edit">
                                                                    <button class="btn btn-sm btn-info edit-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#showFeatureModal"
                                                                        data-feature-id="<?= $feature->id; ?>"
                                                                        data-feature-name="<?= htmlspecialchars($feature->feature_name); ?>"
                                                                        data-feature-status="<?= htmlspecialchars($feature->status); ?>">Edit</button>
                                                                </div>
                                                                <div class="remove">
                                                                    <button class="btn btn-sm btn-danger remove-item-btn"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#deleteFeatureModal"
                                                                        data-feature-id="<?= $feature->id; ?>">Delete</button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No features found</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="showFeatureModal" tabindex="-1" aria-labelledby="featureModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light p-3">
                    <h5 class="modal-title" id="featureModalLabel">Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="feature-form" action="" method="post" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="feature_id" value="">

                        <div class="mb-3">
                            <label for="feature_name" class="form-label">Feature Name</label>
                            <input type="text" id="feature_name" name="feature_name" class="form-control"
                                placeholder="Enter Feature Name" required />
                        </div>

                        <div class="mb-3">
                            <label for="feature_status" class="form-label">Status</label>
                            <select class="form-select" id="feature_status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="feature_submit_btn">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade zoomIn" id="deleteFeatureModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Feature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Are you Sure?</h4>
                            <p class="text-muted mx-4 mb-0">Are you sure you want to remove this feature?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="confirmDeleteFeature" class="btn w-sm btn-danger">Yes, Delete It!</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const featureForm = document.getElementById('feature-form');
            const featureIdInput = document.getElementById('feature_id');
            const featureNameInput = document.getElementById('feature_name');
            const featureStatusSelect = document.getElementById('feature_status');
            const featureModalLabel = document.getElementById('featureModalLabel');
            const featureSubmitBtn = document.getElementById('feature_submit_btn');

            // --- Add Feature ---
            document.getElementById('create-feature-btn').addEventListener('click', function () {
                featureModalLabel.textContent = 'Add New Feature';
                featureForm.action = '<?= base_url('FeatureController/create') ?>'; // Correct function for create
                featureIdInput.value = ''; // Ensure ID is empty for new record
                featureNameInput.value = '';
                featureStatusSelect.value = ''; // Reset select
                featureSubmitBtn.textContent = 'Add Feature';
            });

            // --- Edit Feature ---
            document.querySelectorAll('#featuresTable .edit-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    featureModalLabel.textContent = 'Edit Feature';
                    const featureId = this.getAttribute('data-feature-id');
                    const featureName = this.getAttribute('data-feature-name');
                    const featureStatus = this.getAttribute('data-feature-status');

                    featureForm.action = '<?= base_url('FeatureController/update/') ?>' + featureId; // Correct function for update with ID
                    featureIdInput.value = featureId;
                    featureNameInput.value = featureName;
                    featureStatusSelect.value = featureStatus;
                    featureSubmitBtn.textContent = 'Update Feature';
                });
            });

            // --- Single Delete Feature ---
            let featureToDeleteId = null;
            document.querySelectorAll('#featuresTable .remove-item-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    featureToDeleteId = this.getAttribute('data-feature-id');
                    // The modal is shown by Bootstrap's data-bs-toggle and data-bs-target attributes
                });
            });

            document.getElementById('confirmDeleteFeature').addEventListener('click', function () {
                if (featureToDeleteId) {
                    window.location.href = '<?= base_url('FeatureController/delete/') ?>' + featureToDeleteId; // Correct function for delete with ID
                }
            });
        });
    </script>

<?php include "footer.php"; ?>