<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Warehouses</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Warehouse Management</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addWarehouseModal">
                        <i class="fas fa-plus"></i> Add Warehouse
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if (!empty($warehouses)): ?>
                        <?php foreach ($warehouses as $warehouse): ?>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h4><?= $warehouse['warehouse_name'] ?></h4>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Location:</strong> <?= $warehouse['location'] ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Manager:</strong> <?= $warehouse['manager'] ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Capacity:</strong> <?= $warehouse['capacity'] ?> units
                                    </div>
                                    <div class="mb-3">
                                        <strong>Current Usage:</strong> 
                                        <div class="progress mb-2">
                                            <div class="progress-bar bg-<?= 
                                                ($warehouse['current_usage'] / $warehouse['capacity'] * 100) > 80 ? 'danger' :
                                                (($warehouse['current_usage'] / $warehouse['capacity'] * 100) > 60 ? 'warning' : 'success')
                                            ?>" style="width: <?= ($warehouse['current_usage'] / $warehouse['capacity'] * 100) ?>%">
                                            </div>
                                        </div>
                                        <small><?= $warehouse['current_usage'] ?> / <?= $warehouse['capacity'] ?> units (<?= number_format($warehouse['current_usage'] / $warehouse['capacity'] * 100, 1) ?>%)</small>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Status:</strong>
                                        <span class="badge bg-<?= $warehouse['status'] == 'active' ? 'success' : 'secondary' ?>">
                                            <?= ucfirst($warehouse['status']) ?>
                                        </span>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-sm btn-info">View Details</button>
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-center">No warehouses found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Warehouse Modal -->
<div class="modal fade" id="addWarehouseModal" tabindex="-1" aria-labelledby="addWarehouseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addWarehouseModalLabel">Add New Warehouse</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addWarehouseForm" method="POST" action="<?= site_url('inventory/warehouses/store') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Warehouse Name *</label>
                        <input type="text" class="form-control" name="warehouse_name" required>
                    </div>
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                    <div class="form-group">
                        <label>Manager *</label>
                        <input type="text" class="form-control" name="manager" required>
                    </div>
                    <div class="form-group">
                        <label>Capacity (units) *</label>
                        <input type="number" class="form-control" name="capacity" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Warehouse</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#addWarehouseForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#addWarehouseModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error occurred while saving warehouse');
            }
        });
    });
});
</script>
<?= $this->endSection() ?>