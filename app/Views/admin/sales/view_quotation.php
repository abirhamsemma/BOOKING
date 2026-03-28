<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item"><a href="<?= site_url('sales/quotations') ?>">Quotations</a></div>
<div class="breadcrumb-item active">View Quotation</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Quotation Details - <?= $quotation['quotation_number'] ?? 'N/A' ?></h4>
                <div class="card-header-action">
                    <a href="<?= site_url('sales/quotations') ?>" class="btn btn-primary">Back to Quotations</a>
                    <a href="#" class="btn btn-warning"><i class="fas fa-print"></i> Print</a>
                </div>
            </div>
            <div class="card-body">
                <?php if ($quotation): ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Quotation Number:</strong></label>
                            <p><?= $quotation['quotation_number'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Customer:</strong></label>
                            <p><?= $quotation['customer_name'] ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Quotation Date:</strong></label>
                            <p><?= date('M d, Y', strtotime($quotation['quotation_date'])) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label><strong>Expiry Date:</strong></label>
                            <p><?= date('M d, Y', strtotime($quotation['expiry_date'])) ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Total Amount:</strong></label>
                            <p class="font-weight-bold">ETB <?= number_format($quotation['total_amount'], 2) ?></p>
                        </div>
                        <div class="form-group">
                            <label><strong>Status:</strong></label>
                            <p>
                                <span class="badge badge-<?= 
                                    $quotation['status'] == 'draft' ? 'secondary' :
                                    ($quotation['status'] == 'sent' ? 'info' :
                                    ($quotation['status'] == 'accepted' ? 'success' :
                                    ($quotation['status'] == 'rejected' ? 'danger' : 'warning')))
                                ?>">
                                    <?= ucfirst($quotation['status']) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Quotation Items (Sample) -->
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Quotation Items</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Sample Product</td>
                                        <td>Product description</td>
                                        <td>1</td>
                                        <td>ETB <?= number_format($quotation['total_amount'], 2) ?></td>
                                        <td>ETB <?= number_format($quotation['total_amount'], 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-danger">
                    Quotation not found!
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>