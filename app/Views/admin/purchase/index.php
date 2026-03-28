<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Purchase</title>
    
    <!-- General CSS Files -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/app.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/bootstrap-social/bootstrap-social.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/chocolat/dist/css/chocolat.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/dropzonejs/dropzone.css">
    <!-- Template CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/components.css">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/css/custom.css">
    <link rel='shortcut icon' type='image/x-icon' href='<?= base_url() ?>public/assets/admin/bundles/img/favicon.ico' />
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- Header -->
            <?= $this->include('admin/include/header') ?>
         
            <!-- Left Menu -->
            <?= $this->include('admin/include/left_menu') ?>

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Purchase</li>
                                </ol>
                            </nav>
                            
                            <!-- Flash Messages -->
                            <div class="card-body">
                                <?php if(session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                                <?php elseif(session()->getFlashdata('fail')): ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Purchase</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newInventoryPurchase">New Inventory Item Purchase</button>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Date</th>
                                                    <th>Branch</th>
                                                    <th>Item</th>
                                                    <th>Quantity</th>
                                                    <th>Description</th>
                                                    <th>Purchased By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($inventory_histories)): ?>
                                                    <?php $count = 0; ?>
                                                    <?php foreach ($inventory_histories as $inventory): ?>
                                                    <tr>
                                                        <td><?= ++$count ?></td>
                                                        <td><?= date('d-m-Y h:i:s', strtotime($inventory->inventory_history_created_date ?? '')) ?></td>
                                                        <td><?= ucwords($inventory->branch_name ?? 'Branch ID: ' . ($inventory->inventory_history_branch_id ?? '')) ?></td>
                                                        <td><?= $inventory->inventory_product_name ?? 'Product ID: ' . ($inventory->inventory_history_product_id ?? '') ?></td>
                                                        <td><?= $inventory->inventory_history_quantity ?? '' ?></td>
                                                        <td><?= $inventory->inventory_history_description ?? '' ?></td>
                                                        <td>User ID: <?= $inventory->inventory_history_used_id ?? '' ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center">No purchase records found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- New Inventory Purchase Modal -->
                <div class="modal fade" id="newInventoryPurchase" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('purchase') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">New Inventory Item Purchase</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <label>Inventory Item</label>
                                    <div class="form-group">
                                        <select class="form-control" name="inventory_history_product_id" required>
                                            <option value="">Select Inventory Item</option>
                                            <?php foreach ($inventory_products as $inventory_product): ?>
                                                <option value="<?= $inventory_product->inventory_product_id ?>">
                                                    <?= $inventory_product->inventory_product_name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label>Inventory Branch</label>
                                    <div class="form-group">
                                        <select class="form-control" name="inventory_history_branch_id" required>
                                            <option value="">Select Branch</option>
                                            <?php foreach ($branches as $branch): ?>
                                                <option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <label>Inventory Quantity</label>
                                    <div class="form-group">
                                        <input class="form-control" type="number" placeholder="Inventory Quantity" 
                                               name="inventory_history_quantity" min="1" required>
                                    </div>
                                    <label>Inventory Description</label>
                                    <div class="form-group">
                                        <input class="form-control" type="text" placeholder="Inventory Description" 
                                               name="inventory_history_description" required>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_inventory_purchase">
                                        Register Inventory
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- App Settings -->
                <?= $this->include('admin/include/app_setting') ?>
            </div>
            <!-- footer links -->
            <?= $this->include('admin/include/footer') ?>
        </div>
    </div>

    <!-- scripts customized as one -->
    <?= $this->include('admin/include/asset_js') ?>
    <script src="<?= base_url('assets/admin/bundles/datatables/datatables.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/jquery-ui/jquery-ui.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/bundles/js/page/datatables.js') ?>"></script>

</body>
</html>