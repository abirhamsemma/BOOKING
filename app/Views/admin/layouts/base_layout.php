<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Booking - Dashboard') ?></title>
    <?= $this->include('admin/layouts/asset_link') ?>
    
    <!-- Page-specific CSS -->
    <?= $this->renderSection('styles') ?>
</head>


<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
        <div class="navbar-bg"></div>

        <!-- Header -->
        <?= $this->include('admin/layouts/header') ?>

        <!-- Sidebar -->
        <?= $this->include('admin/layouts/left_menu') ?>

        <!-- Main Content -->
        <div class="main-content">
            <section class="section">
                <?php if (isset($page_title) || $this->section('breadcrumb')): ?>
                <div class="section-header">
                    <h1><?= esc($page_title ?? 'Page Title') ?></h1>
                    <?php if (trim($this->renderSection('breadcrumb')) !== ''): ?>
                    <div class="section-header-breadcrumb">
                        <?= $this->renderSection('breadcrumb') ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Main Content Section -->
                <?= $this->renderSection('content') ?>

            </section>
            
            <!-- App Settings -->
            <?= $this->include('admin/layouts/app_setting') ?>
        </div>

        <!-- Footer -->
        <?= $this->include('admin/layouts/footer') ?>
    </div>
  </div>

  <!-- Include JS Assets -->
  <?= $this->include('admin/layouts/asset_js') ?>
  <!-- Page-specific JS -->
  <?= $this->renderSection('scripts') ?>
</body>
</html>