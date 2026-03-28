<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Auto Replenishment</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Automated Stock Replenishment</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" id="generateReplenishment">
                        <i class="fas fa-sync-alt"></i> Generate Suggestions
                    </button>
                    <button class="btn btn-success" id="createPurchaseOrders">
                        <i class="fas fa-file-invoice"></i> Create Purchase Orders
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Replenishment Suggestions -->
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="selectAll">
                                        <label class="custom-control-label" for="selectAll"></label>
                                    </div>
                                </th>
                                <th>Product</th>
                                <th>Current Stock</th>
                                <th>Reorder Level</th>
                                <th>Suggested Qty</th>
                                <th>Reason</th>
                                <th>Urgency</th>
                                <th>Estimated Cost</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($replenishmentSuggestions as $index => $suggestion): ?>
                            <tr>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input select-item" id="item<?= $index ?>">
                                        <label class="custom-control-label" for="item<?= $index ?>"></label>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= $suggestion['product_name'] ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $suggestion['current_stock'] <= $suggestion['reorder_level'] ? 'danger' : 'warning' ?>">
                                        <?= $suggestion['current_stock'] ?>
                                    </span>
                                </td>
                                <td><?= $suggestion['reorder_level'] ?></td>
                                <td>
                                    <div class="input-group input-group-sm" style="width: 120px;">
                                        <input type="number" class="form-control" value="<?= $suggestion['suggested_quantity'] ?>">
                                    </div>
                                </td>
                                <td><?= $suggestion['reason'] ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $suggestion['urgency'] == 'high' ? 'danger' : 
                                        ($suggestion['urgency'] == 'medium' ? 'warning' : 'info')
                                    ?>">
                                        <?= ucfirst($suggestion['urgency']) ?>
                                    </span>
                                </td>
                                <td>ETB <?= number_format($suggestion['suggested_quantity'] * 15000, 2) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning" title="Adjust Quantity">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-success" title="Create PO">
                                            <i class="fas fa-file-invoice-dollar"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Summary Section -->
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Items</h4>
                                </div>
                                <div class="card-body">
                                    <?= count($replenishmentSuggestions) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>High Urgency</h4>
                                </div>
                                <div class="card-body">
                                    <?= count(array_filter($replenishmentSuggestions, fn($item) => $item['urgency'] == 'high')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Total Cost</h4>
                                </div>
                                <div class="card-body">
                                    ETB <?= number_format(array_sum(array_map(fn($item) => $item['suggested_quantity'] * 15000, $replenishmentSuggestions)), 2) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-