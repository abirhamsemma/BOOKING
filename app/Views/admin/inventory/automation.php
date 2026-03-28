<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Automation</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
        <div class="card">
            <div class="card-header">
                <h4>Automation Settings</h4>
            </div>
            <div class="card-body">
                <form id="automationSettingsForm">
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="autoReorder" name="auto_reorder" <?= $automationSettings['auto_reorder'] ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="autoReorder">Auto Reorder</label>
                            <small class="form-text text-muted">Automatically create purchase orders when stock reaches reorder level</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="lowStockAlert" name="low_stock_alert" <?= $automationSettings['low_stock_alert'] ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="lowStockAlert">Low Stock Alerts</label>
                            <small class="form-text text-muted">Send notifications when inventory levels are low</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="demandForecasting" name="demand_forecasting" <?= $automationSettings['demand_forecasting'] ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="demandForecasting">AI Demand Forecasting</label>
                            <small class="form-text text-muted">Use machine learning to predict future demand</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="safetyStock" name="safety_stock_calculation" <?= $automationSettings['safety_stock_calculation'] ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="safetyStock">Auto Safety Stock Calculation</label>
                            <small class="form-text text-muted">Automatically calculate and adjust safety stock levels</small>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </form>
            </div>
        </div>
        
        <!-- Automation Rules -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>Automation Rules</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addRuleModal">
                        <i class="fas fa-plus"></i> Add Rule
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Rule Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Condition</th>
                                <th>Action</th>
                                <th>Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($automationRules as $rule): ?>
                            <tr>
                                <td><?= $rule['rule_name'] ?></td>
                                <td><?= $rule['description'] ?></td>
                                <td>
                                    <span class="badge bg-<?= $rule['status'] == 'active' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($rule['status']) ?>
                                    </span>
                                </td>
                                <td><code><?= $rule['trigger_condition'] ?></code></td>
                                <td><?= $rule['action'] ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-info">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
        <!-- Automation Stats -->
        <div class="card">
            <div class="card-header">
                <h4>Automation Statistics</h4>
            </div>
            <div class="card-body">
                <div class="summary">
                    <div class="summary-item">
                        <h6>Auto Reorders This Month</h6>
                        <div class="media">
                            <div class="media-body">
                                <div class="summary-title">Completed</div>
                                <div class="summary-text text-success">24 orders</div>
                            </div>
                            <div class="media-right">
                                <div class="text-primary">85%</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-item">
                        <h6>Alerts Generated</h6>
                        <div class="media">
                            <div class="media-body">
                                <div class="summary-title">This Week</div>
                                <div class="summary-text text-warning">18 alerts</div>
                            </div>
                            <div class="media-right">
                                <div class="text-warning">12% ↑</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-item">
                        <h6>Cost Savings</h6>
                        <div class="media">
                            <div class="media-body">
                                <div class="summary-title">From Automation</div>
                                <div class="summary-text text-success">ETB 45,200</div>
                            </div>
                            <div class="media-right">
                                <div class="text-success">23%</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="summary-item">
                        <h6>System Uptime</h6>
                        <div class="media">
                            <div class="media-body">
                                <div class="summary-title">Automation Engine</div>
                                <div class="summary-text text-info">99.8%</div>
                            </div>
                            <div class="media-right">
                                <div class="text-info">✓</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h4>Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="<?= site_url('inventory/forecasting') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-chart-line text-primary"></i> Generate Demand Forecast
                    </a>
                    <a href="<?= site_url('inventory/replenishment') ?>" class="list-group-item list-group-item-action">
                        <i class="fas fa-sync-alt text-success"></i> Run Replenishment Analysis
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell text-warning"></i> Test Alert System
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <i class="fas fa-file-export text-info"></i> Export Automation Logs
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Rule Modal -->
<div class="modal fade" id="addRuleModal" tabindex="-1" aria-labelledby="addRuleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRuleModalLabel">Add Automation Rule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Rule Name</label>
                        <input type="text" class="form-control" placeholder="Enter rule name">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" rows="3" placeholder="Rule description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Trigger Condition</label>
                        <select class="form-control">
                            <option value="">Select Condition</option>
                            <option value="stock_low">Stock Below Reorder Level</option>
                            <option value="stock_critical">Stock Below Safety Stock</option>
                            <option value="demand_spike">Demand Spike Detected</option>
                            <option value="seasonal_trend">Seasonal Trend Match</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Action</label>
                        <select class="form-control">
                            <option value="">Select Action</option>
                            <option value="send_alert">Send Alert</option>
                            <option value="create_po">Create Purchase Order</option>
                            <option value="adjust_levels">Adjust Reorder Levels</option>
                            <option value="notify_manager">Notify Manager</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save Rule</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Save automation settings
    $('#automationSettingsForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: '<?= site_url('inventory/automation/settings') ?>',
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    showToast('success', 'Settings saved successfully!');
                } else {
                    showToast('error', 'Error saving settings: ' + response.message);
                }
            },
            error: function() {
                showToast('error', 'Error occurred while saving settings');
            }
        });
    });
    
    function showToast(type, message) {
        // Simple toast notification
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show`;
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
</script>
<?= $this->endSection() ?>