<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Stock Movements</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Stock Movements & Transfers</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adjustStockModal">
                            <i class="fas fa-adjust"></i> Adjust Stock
                        </button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#transferStockModal">
                            <i class="fas fa-exchange-alt"></i> Transfer Stock
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="movements-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Quantity</th>
                                <th>Reference</th>
                                <th>Date</th>
                                <th>Warehouse</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($movements)): ?>
                                <?php foreach ($movements as $index => $movement): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= $movement['product_name'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $movement['type'] == 'inbound' ? 'success' : 
                                            ($movement['type'] == 'outbound' ? 'warning' : 'info')
                                        ?>">
                                            <?= ucfirst($movement['type']) ?>
                                        </span>
                                    </td>
                                    <td class="<?= $movement['quantity'] > 0 ? 'text-success' : 'text-danger' ?>">
                                        <?= $movement['quantity'] > 0 ? '+' . $movement['quantity'] : $movement['quantity'] ?>
                                    </td>
                                    <td><?= $movement['reference'] ?></td>
                                    <td><?= date('M d, Y', strtotime($movement['date'])) ?></td>
                                    <td><?= $movement['warehouse'] ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info view-movement" data-id="<?= $movement['movement_id'] ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No movements found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<div class="modal fade" id="adjustStockModal" tabindex="-1" aria-labelledby="adjustStockModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adjustStockModalLabel">Stock Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="adjustStockForm" method="POST" action="<?= site_url('inventory/movements/adjust') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product *</label>
                        <select class="form-control select2" name="product_id" required>
                            <option value="">Select Product</option>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                <option value="<?= $product['product_id'] ?>"><?= $product['product_name'] ?> (<?= $product['sku'] ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Adjustment Type *</label>
                        <select class="form-control" name="adjustment_type" required>
                            <option value="in">Stock In (Add)</option>
                            <option value="out">Stock Out (Remove)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="number" class="form-control" name="quantity" required min="1">
                    </div>
                    <div class="form-group">
                        <label>Reason *</label>
                        <textarea class="form-control" name="reason" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Adjust Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Transfer Stock Modal -->
<div class="modal fade" id="transferStockModal" tabindex="-1" aria-labelledby="transferStockModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferStockModalLabel">Stock Transfer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="transferStockForm" method="POST" action="<?= site_url('inventory/movements/transfer') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Product *</label>
                        <select class="form-control select2" name="product_id" required>
                            <option value="">Select Product</option>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $product): ?>
                                <option value="<?= $product['product_id'] ?>"><?= $product['product_name'] ?> (<?= $product['sku'] ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>From Warehouse *</label>
                        <select class="form-control" name="from_warehouse" required>
                            <option value="">Select Warehouse</option>
                            <?php if (!empty($warehouses)): ?>
                                <?php foreach ($warehouses as $warehouse): ?>
                                <option value="<?= $warehouse['warehouse_id'] ?>"><?= $warehouse['warehouse_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>To Warehouse *</label>
                        <select class="form-control" name="to_warehouse" required>
                            <option value="">Select Warehouse</option>
                            <?php if (!empty($warehouses)): ?>
                                <?php foreach ($warehouses as $warehouse): ?>
                                <option value="<?= $warehouse['warehouse_id'] ?>"><?= $warehouse['warehouse_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Quantity *</label>
                        <input type="number" class="form-control" name="quantity" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Transfer Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2();

    // Initialize DataTable
    $('#movements-table').DataTable({
        "pageLength": 25,
        "order": [[5, "desc"]]
    });

    // Form submissions
    $('#adjustStockForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#adjustStockModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error occurred while adjusting stock');
            }
        });
    });

    $('#transferStockForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#transferStockModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error occurred while transferring stock');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>