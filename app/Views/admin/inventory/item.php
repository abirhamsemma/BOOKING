<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - inventory_item<?= $this->endSection() ?>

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
                                    <li class="breadcrumb-item active" aria-current="page">Inventory Item</li>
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
                                    <h4>Inventory Item</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newInventoryItem">New Inventory Item</button>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Item</th>
                                                    <th>Item Description</th>
                                                    <th>Quantity category</th>
                                                    <th>Notify Quantity</th>
                                                    <th>Price (Single)</th>
                                                    <th>Created Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                if (!empty($inventory_products)) {
                                                    $count = 0;
                                                    foreach ($inventory_products as $inventory_product): 
                                                        $count++;
                                                ?>
                                                <tr>
                                                    <td><?= $count ?></td>
                                                    <td><?= $inventory_product->inventory_product_name ?></td>
                                                    <td><?= $inventory_product->inventory_product_description ?></td>
                                                    <td><?= $inventory_product->inventory_measurement_type_name ?? '' ?></td>
                                                    <td><?= 'Below '. $inventory_product->inventory_product_notify_quantity . ' (' . ($inventory_product->inventory_measurement_type_name ?? '') . ')' ?></td>
                                                    <td><?= $inventory_product->inventory_product_price ?></td>
                                                    <td><?= date('d-m-Y', strtotime($inventory_product->inventory_product_created_date)) ?></td>
                                                    <td>
                                                        <?php if ($inventory_product->inventory_product_status == 'active'): ?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php else: ?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($inventory_product->inventory_product_status == 'active'): ?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?= $inventory_product->inventory_product_id ?>"
                                                            data-ename="<?= $inventory_product->inventory_product_name ?>"
                                                            data-equantity="<?= $inventory_product->inventory_product_quantity_category ?>"
                                                            data-edescription="<?= $inventory_product->inventory_product_description ?>"
                                                            data-enotify="<?= $inventory_product->inventory_product_notify_quantity ?>"
                                                            data-eprice="<?= $inventory_product->inventory_product_price ?>">
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?= $inventory_product->inventory_product_id ?>"
                                                            data-sname="<?= $inventory_product->inventory_product_name ?>">
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php else: ?>
                                                          <button class="btn disabled btn-info"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Unable to Edit, Reactivate First" role="button" type="button"
                                                            style="color: white">
                                                          <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate" role="button" type="button"
                                                            style="color: white"
                                                            data-rid="<?= $inventory_product->inventory_product_id ?>"
                                                            data-rname="<?= ucwords($inventory_product->inventory_product_name) ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php endif; ?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Delete" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?= $inventory_product->inventory_product_id ?>"
                                                            data-dname="<?= $inventory_product->inventory_product_name ?>">
                                                            <i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <?php 
                                                    endforeach;
                                                } else {
                                                    echo '<tr><td colspan="9" class="text-center">No inventory items found</td></tr>';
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

                <!-- Suspend Modal -->
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory_item') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Inventory Item</b> - <b
                                            id="sInventoryItemName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sInventoryItemId" name="inventory_product_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_inventory">Inactive Inventory Item</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reactivate Modal -->
                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory_item') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Inventory Item</b> - <b
                                            id="rInventoryItemName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rInventoryItemId" name="inventory_product_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_inventory">Reactivate Inventory Item</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory_item') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Inventory Item</b> - <b
                                            id="dInventoryItemName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dInventoryItemId" name="inventory_product_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_inventory">Delete Inventory Item</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Inventory Item Modal -->
                <div class="modal fade" id="newInventoryItem" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory_item') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">New Inventory Item</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Inventory Product Name</label>
                                            <input class="form-control" type="text" placeholder="Inventory Product Name" name="inventory_product_name" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Quantity Category</label>
                                            <select class="form-control" name="inventory_product_quantity_category" required>
                                                <option value="">Select Quantity category</option>
                                                <?php foreach ($inventories as $inventory): ?>
                                                <option value="<?= $inventory->inventory_measurement_type_id ?>"><?= $inventory->inventory_measurement_type_name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Notify Quantity</label>
                                            <input class="form-control" type="number" placeholder="Inventory Notify Quantity" name="inventory_product_notify_quantity" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Price(Single)</label>
                                            <input class="form-control" type="number" placeholder="Inventory Price(Single)" name="inventory_product_price" required>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Inventory Item Description</label>
                                            <input class="form-control" type="text" placeholder="Inventory Item Description" name="inventory_product_description" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_inventory">Register Inventory Item</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= base_url('inventory_item') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Edit Inventory Item</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Inventory Item Name</label>
                                            <input type="hidden" id="eInventoryItemId" name="inventory_product_id">
                                            <input class="form-control" type="text" id="eInventoryItemNameVal" placeholder="Inventory Item Name" name="inventory_product_name" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Quantity Category</label>
                                            <select class="form-control" id="eInventoryQuantityId" name="inventory_product_quantity_category" required>
                                                <?php foreach ($inventories as $inventory): ?>
                                                <option value="<?= $inventory->inventory_measurement_type_id ?>"><?= $inventory->inventory_measurement_type_name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Notify Quantity</label>
                                            <input class="form-control" id="eInventoryNotifyId" type="number" placeholder="Inventory Notify Quantity" name="inventory_product_notify_quantity" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Price(Single)</label>
                                            <input class="form-control" id="eInventoryPriceId" type="number" placeholder="Inventory Price(Single)" name="inventory_product_price" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Inventory Item Description</label>
                                            <input class="form-control" id="eInventoryDescriptionId" type="text" placeholder="Inventory Item Description" name="inventory_product_description" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_inventory">Edit Inventory Item</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
  <script>
        $(document).ready(function() {
            // Suspend Modal
            $('.suspendModal').click(function() {
                var id = $(this).data('sid');
                var name = $(this).data('sname');
                $('#sInventoryItemId').val(id);
                $('#sInventoryItemName').text(name);
                $('#suspendModal').modal('show');
            });

            // Reactivate Modal
            $('.reactivateModal').click(function() {
                var id = $(this).data('rid');
                var name = $(this).data('rname');
                $('#rInventoryItemId').val(id);
                $('#rInventoryItemName').text(name);
                $('#reactivateModal').modal('show');
            });

            // Delete Modal
            $('.deleteModal').click(function() {
                var id = $(this).data('did');
                var name = $(this).data('dname');
                $('#dInventoryItemId').val(id);
                $('#dInventoryItemName').text(name);
                $('#deleteModal').modal('show');
            });

            // Edit Modal
            $('.editModal').click(function() {
                var id = $(this).data('eid');
                var name = $(this).data('ename');
                var quantity = $(this).data('equantity');
                var description = $(this).data('edescription');
                var notify = $(this).data('enotify');
                var price = $(this).data('eprice');
                
                $('#eInventoryItemId').val(id);
                $('#eInventoryItemNameVal').val(name);
                $('#eInventoryQuantityId').val(quantity);
                $('#eInventoryDescriptionId').val(description);
                $('#eInventoryNotifyId').val(notify);
                $('#eInventoryPriceId').val(price);
                
                $('#editModal').modal('show');
            });
        });
    </script>
<?= $this->endSection() ?>

 