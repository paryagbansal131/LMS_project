<?php include "header.php"; ?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Site Image Settings</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                <li class="breadcrumb-item active">Site Images</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Manage Site Appearance Images</h5>
                            <p class="text-muted mb-0">Upload and update your site's logo, animation icon, and favicon.
                            </p>
                        </div>
                        <div class="card-body">
                            <div class="row gy-4">

                                <div class="col-md-4">
                                    <h6 class="mb-3">Site Logo</h6>
                                    <form action="<?= base_url('AdminController/upload_site_image') ?>" method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="setting_type" value="site_logo">
                                        <input type="hidden" name="field_name" value="site_logo_path">
                                        <div class="mb-3">
                                            <label for="siteLogoUpload" class="form-label">Upload New Logo</label>
                                            <input class="form-control" type="file" id="siteLogoUpload" name="site_logo"
                                                accept="image/png, image/jpeg, image/gif, image/svg+xml" required>
                                            <div class="form-text">
                                                Allowed types: PNG, JPG, GIF, SVG. Max size: 2MB. Recommended: Upto
                                                2000x2000px.
                                                <br>Ideal for header: e.g., 200x50px or 160x40px.
                                            </div>
                                        </div>
                                        <?php if (!empty($settings->site_logo_path)): ?>
                                            <div class="mb-3">
                                                <label class="form-label">Current Logo:</label><br>
                                                <img src="<?= base_url($settings->site_logo_path) ?>"
                                                    alt="Current Site Logo" class="img-thumbnail"
                                                    style="max-width: 150px; height: auto;">
                                                <small class="text-muted d-block mt-1">Path:
                                                    <?= html_escape($settings->site_logo_path) ?></small>
                                            </div>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-primary">Update Logo</button>
                                    </form>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-3">Animation Icon / Loader</h6>
                                    <form action="<?= base_url('AdminController/upload_site_image') ?>" method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="setting_type" value="animation_icon">
                                        <input type="hidden" name="field_name" value="animation_icon_path">
                                        <div class="mb-3">
                                            <label for="animationIconUpload" class="form-label">Upload New Icon</label>
                                            <input class="form-control" type="file" id="animationIconUpload"
                                                name="animation_icon" accept="image/gif, image/png, image/svg+xml"
                                                required>
                                            <div class="form-text">
                                                Allowed types: GIF, PNG, SVG. Max size: 2MB. Recommended: 64x64px or
                                                128x128px.
                                            </div>
                                        </div>
                                        <?php if (!empty($settings->animation_icon_path)): ?>
                                            <div class="mb-3">
                                                <label class="form-label">Current Icon:</label><br>
                                                <img src="<?= base_url($settings->animation_icon_path) ?>"
                                                    alt="Current Animation Icon" class="img-thumbnail"
                                                    style="max-width: 80px; height: auto;">
                                                <small class="text-muted d-block mt-1">Path:
                                                    <?= html_escape($settings->animation_icon_path) ?></small>
                                            </div>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-primary">Update Icon</button>
                                    </form>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-3">Favicon</h6>
                                    <form action="<?= base_url('AdminController/upload_site_image') ?>" method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="setting_type" value="favicon">
                                        <input type="hidden" name="field_name" value="favicon_path">
                                        <div class="mb-3">
                                            <label for="faviconUpload" class="form-label">Upload New Favicon</label>
                                            <input class="form-control" type="file" id="faviconUpload" name="favicon"
                                                accept="image/x-icon, image/png, image/gif, image/svg+xml" required>
                                            <div class="form-text">
                                                Allowed types: ICO, PNG, GIF, SVG. Max size: 2MB. Recommended: 32x32px
                                                or 16x16px.
                                            </div>
                                        </div>
                                        <?php if (!empty($settings->favicon_path)): ?>
                                            <div class="mb-3">
                                                <label class="form-label">Current Favicon:</label><br>
                                                <img src="<?= base_url($settings->favicon_path) ?>" alt="Current Favicon"
                                                    class="img-thumbnail" style="max-width: 50px; height: auto;">
                                                <small class="text-muted d-block mt-1">Path:
                                                    <?= html_escape($settings->favicon_path) ?></small>
                                            </div>
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-primary">Update Favicon</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div><?php include "footer.php"; ?>



<style>
    /* Custom CSS to fit the theme */
    .card {
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .card-header {
        background-color: #ffffff;
        border-bottom: 1px solid #e9ecef;
        padding: 1.5rem 1.5rem;
    }

    .card-title {
        margin-bottom: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .form-label {
        font-weight: 500;
    }

    .form-text {
        font-size: 0.85em;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    .img-thumbnail {
        border: 1px solid #dee2e6;
        border-radius: 0.25rem;
        padding: 0.25rem;
        background-color: #fff;
    }
</style>