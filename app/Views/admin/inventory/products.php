<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Products & Stock</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Products & Stock Management</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
                        <i class="fas fa-plus"></i> Add Product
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
                            <option value="low_stock">Low Stock</option>
                            <option value="out_of_stock">Out of Stock</option>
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
                                <th>Current Stock</th>
                                <th>Reorder Level</th>
                                <th>Unit Cost</th>
                                <th>Status</th>
                                <th>Warehouse</th>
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
                                    </td>
                                    <td><?= $product['sku'] ?></td>
                                    <td><?= $product['category'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $product['current_stock'] <= $product['reorder_level'] ? 'danger' :
                                            ($product['current_stock'] <= ($product['reorder_level'] * 2) ? 'warning' : 'success')
                                        ?>">
                                            <?= $product['current_stock'] ?>
                                        </span>
                                    </td>
                                    <td><?= $product['reorder_level'] ?></td>
                                    <td>ETB <?= number_format($product['unit_cost'], 2) ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $product['status'] == 'active' ? 'success' :
                                            ($product['status'] == 'low_stock' ? 'warning' : 'danger')
                                        ?>">
                                            <?= ucfirst(str_replace('_', ' ', $product['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= $product['warehouse'] ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?= site_url('inventory/products/view/' . $product['product_id']) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button class="btn btn-sm btn-warning edit-product" data-id="<?= $product['product_id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-product" data-id="<?= $product['product_id'] ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">No products found</td>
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
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addProductForm" method="POST" action="<?= site_url('inventory/products/store') ?>">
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
                            <select class="form-control select2" name="category" required>
                                <option value="">Select Category</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['category_name'] ?>"><?= $category['category_name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Warehouse *</label>
                            <select class="form-control select2" name="warehouse" required>
                                <option value="">Select Warehouse</option>
                                <?php if (!empty($warehouses)): ?>
                                    <?php foreach ($warehouses as $warehouse): ?>
                                    <option value="<?= $warehouse['warehouse_name'] ?>"><?= $warehouse['warehouse_name'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label>Current Stock</label>
                            <input type="number" class="form-control" name="current_stock" value="0" min="0">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Reorder Level</label>
                            <input type="number" class="form-control" name="reorder_level" value="10" min="0">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Unit Cost (ETB)</label>
                            <input type="number" class="form-control" name="unit_cost" step="0.01" min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Product</button>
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
    $('#products-table').DataTable({
        "pageLength": 25,
        "order": [[0, "asc"]]
    });

    // Form submission
    $('#addProductForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#addProductModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error occurred while saving product');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>