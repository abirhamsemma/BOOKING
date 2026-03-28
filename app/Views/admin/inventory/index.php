<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - inventory<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?= base_url('setting') ?>">Settings</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Inventory</li>
                                </ol>
                            </nav>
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
                                    <h4>Inventory</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#inventoryTransfer">Inventory Item Transfer</button>
                                    </div>&nbsp;&nbsp;&nbsp;
                                    <div class="card-header-action">
                                        <a href="<?= base_url('inventory_history') ?>" type="button" class="btn btn-primary">Inventory History</a>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Item</th>
                                                    <th>Branch</th>
                                                    <th>Quantity</th>
                                                    <th>Quantity Status</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                             <tbody>
                                                <?php 
                                                if (!empty($inventories)) {
                                                    $count = 0;
                                                    foreach ($inventories as $inventory): 
                                                        $count++;
                                                ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $inventory->inventory_product_name ?? '' ?></td>
                                                    <td><?= $inventory->branch_name ?? '' ?></td>
                                                    <td><?= $inventory->inventory_product_quantity . '&nbsp;(' . ($inventory->inventory_measurement_type_name ?? '') . ')&nbsp;' ?></td>
                                                    <td>
                                                        <?php if ($inventory->inventory_product_quantity > $inventory->inventory_product_notify_quantity): ?>
                                                            <button type="button" class="btn btn-success btn-icon icon-left">
                                                                <i class="fas fa-check"></i> Good In Stock <span class="badge badge-transparent">> <?= $inventory->inventory_product_notify_quantity ?></span>
                                                            </button>
                                                        <?php elseif ($inventory->inventory_product_quantity < $inventory->inventory_product_notify_quantity && $inventory->inventory_product_quantity > 0): ?>
                                                            <button type="button" class="btn btn-warning btn-icon icon-left">
                                                                <i class="fas fa-exclamation-triangle"></i> Warning, Refill Soon <span class="badge badge-transparent">> <?= $inventory->inventory_product_notify_quantity ?></span>
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-danger btn-icon icon-left">
                                                                <i class="fas fa-exclamation-circle"></i> Danger, Refill Now <span class="badge badge-transparent">> <?= $inventory->inventory_product_notify_quantity ?></span>
                                                            </button>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (($inventory->inventory_product_status ?? '') == 'active'): ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php else: ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php 
                                                    endforeach;
                                                } else {
                                                    echo '<tr><td colspan="6" class="text-center">No inventory data found</td></tr>';
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                 <!-- Inventory Transfer Modal -->
                <div class="modal fade" id="inventoryTransfer" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Inventory Transfer</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Inventory Branch From</label>
                                            <select class="form-control" name="inventory_history_branch_id" required>
                                                <option value="">Inventory Branch From</option>
                                                <?php foreach ($branchs as $branch): ?>
                                                <option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Branch To</label>
                                            <select class="form-control" name="inventory_history_reciever_branch_id" required>
                                                <option value="">Inventory Branch To</option>
                                                <?php foreach ($branchs as $branch): ?>
                                                <option value="<?= $branch->branch_id ?>"><?= $branch->branch_name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Inventory Item</label>
                                            <select class="form-control" name="inventory_history_product_id" required>
                                                <option value="">Select Inventory Item</option>
                                                <?php foreach ($inventory_products as $inventory_product): ?>
                                                <option value="<?= $inventory_product->inventory_product_id ?>"><?= $inventory_product->inventory_product_name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Inventory Quantity</label>
                                            <input class="form-control" type="number" placeholder="Inventory Quantity" name="inventory_history_quantity" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Inventory Description</label>
                                            <input class="form-control" type="text" placeholder="Inventory Description" name="inventory_history_description" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_inventory_transfer">Transfer Inventory</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<?= $this->endSection() ?>
