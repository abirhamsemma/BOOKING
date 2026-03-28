<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item"><a href="<?= site_url('inventory/products') ?>">Products</a></li>
        <li class="breadcrumb-item active">View Product</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Product Details - <?= $product['product_name'] ?? 'N/A' ?></h4>
                <div class="card-header-action">
                    <a href="<?= site_url('inventory/products') ?>" class="btn btn-primary">Back to Products</a>
                </div>
            </div>
            <div class="card-body">
                <?php if ($product): ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Product Name:</strong></label>
                            <p><?= $product['product_name'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>SKU:</strong></label>
                            <p><?= $product['sku'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Category:</strong></label>
                            <p><?= $product['category'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Warehouse:</strong></label>
                            <p><?= $product['warehouse'] ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Current Stock:</strong></label>
                            <p>
                                <span class="badge bg-<?= 
                                    $product['current_stock'] <= $product['reorder_level'] ? 'danger' :
                                    ($product['current_stock'] <= ($product['reorder_level'] * 2) ? 'warning' : 'success')
                                ?>">
                                    <?= $product['current_stock'] ?>
                                </span>
                            </p>
                        </div>
                        <div class="form-group">
                            <label><strong>Reorder Level:</strong></label>
                            <p><?= $product['reorder_level'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Unit Cost:</strong></label>
                            <p>ETB <?= number_format($product['unit_cost'], 2) ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Status:</strong></label>
                            <p>
                                <span class="badge bg-<?= 
                                    $product['status'] == 'active' ? 'success' :
                                    ($product['status'] == 'low_stock' ? 'warning' : 'danger')
                                ?>">
                                    <?= ucfirst(str_replace('_', ' ', $product['status'])) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-danger">
                    Product not found!
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>