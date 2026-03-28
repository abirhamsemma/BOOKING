<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/select2/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item active">Pricing & Catalog</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Product Pricing & Catalog</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addProductModal">
                        <i class="fas fa-plus"></i> Add Product
                    </button>
                    <button class="btn btn-success" data-toggle="modal" data-target="#priceListModal">
                        <i class="fas fa-list"></i> Manage Price Lists
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-control select2" id="categoryFilter">
                            <option value="">All Categories</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['category_id'] ?>"><?= $category['category_name'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control select2" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="searchProduct" placeholder="Search products...">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary btn-block" id="filterBtn">Apply Filters</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped" id="products-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $index => $product): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div class="font-weight-600"><?= $product['product_name'] ?></div>
                                        <div class="text-small text-muted"><?= $product['description'] ?></div>
                                    </td>
                                    <td><?= $product['sku'] ?></td>
                                    <td><?= $product['category_name'] ?></td>
                                    <td>ETB <?= number_format($product['cost_price'], 2) ?></td>
                                    <td>
                                        <div class="font-weight-600">ETB <?= number_format($product['selling_price'], 2) ?></div>
                                        <div class="text-small text-muted">
                                            Margin: <?= $product['cost_price'] > 0 ? number_format((($product['selling_price'] - $product['cost_price']) / $product['cost_price']) * 100, 2) : 0 ?>%
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= 
                                            $product['current_stock'] <= $product['reorder_level'] ? 'danger' :
                                            ($product['current_stock'] <= ($product['reorder_level'] * 2) ? 'warning' : 'success')
                                        ?>">
                                            <?= $product['current_stock'] ?? 0 ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $product['is_active'] ? 'success' : 'danger' ?>">
                                            <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-info view-product" data-id="<?= $product['product_id'] ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning edit-product" data-id="<?= $product['product_id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary manage-pricing" data-id="<?= $product['product_id'] ?>">
                                                <i class="fas fa-tags"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center">No products found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1" role="dialog" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addProductForm" method="POST" action="<?= site_url('sales/pricing/store_product') ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Product Name *</label>
                            <input type="text" class="form-control" name="product_name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>SKU *</label>
                            <input type="text" class="form-control" name="sku" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Category *</label>
                            <select class="form-control select2" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['category_id'] ?>"><?= $category['category_name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Unit of Measure</label>
                            <input type="text" class="form-control" name="unit_of_measure" value="PCS">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label>Cost Price (ETB) *</label>
                            <input type="number" class="form-control" name="cost_price" step="0.01" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Selling Price (ETB) *</label>
                            <input type="number" class="form-control" name="selling_price" step="0.01" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Reorder Level</label>
                            <input type="number" class="form-control" name="reorder_level" value="10">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Price List Modal -->
<div class="modal fade" id="priceListModal" tabindex="-1" role="dialog" aria-labelledby="priceListModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="priceListModalLabel">Manage Price Lists</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Price List</th>
                                <th>Description</th>
                                <th>Currency</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Standard</td>
                                <td>Default pricing for all customers</td>
                                <td>ETB</td>
                                <td><span class="badge badge-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Wholesale</td>
                                <td>Pricing for wholesale customers</td>
                                <td>ETB</td>
                                <td><span class="badge badge-success">Active</span></td>
                                <td>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Add Price List</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#products-table').DataTable({
        "pageLength": 25
    });

    // Initialize Select2
    $('.select2').select2();

    // Calculate margin when prices change
    $('input[name="cost_price"], input[name="selling_price"]').on('input', function() {
        var costPrice = parseFloat($('input[name="cost_price"]').val()) || 0;
        var sellingPrice = parseFloat($('input[name="selling_price"]').val()) || 0;
        
        if (costPrice > 0 && sellingPrice > 0) {
            var margin = ((sellingPrice - costPrice) / costPrice) * 100;
            // You can display this somewhere if needed
            console.log('Margin:', margin.toFixed(2) + '%');
        }
    });
});
</script>
<?= $this->endSection() ?>