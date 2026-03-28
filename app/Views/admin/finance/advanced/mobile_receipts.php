<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Pending Receipts for Approval</h4>
            </div>
            <div class="card-body">
                <?php foreach($pending_receipts as $receipt): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5><?= $receipt['vendor'] ?></h5>
                                <p class="text-muted">Amount: ETB <?= $receipt['amount'] ?></p>
                                <p class="text-muted">Date: <?= $receipt['date'] ?></p>
                                <span class="badge badge-warning">Pending Approval</span>
                            </div>
                            <div class="col-md-4 text-right">
                                <select class="form-control mb-2">
                                    <?php foreach($expense_categories as $category): ?>
                                    <option><?= $category ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-success btn-sm">Approve</button>
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Upload New Receipt</h4>
            </div>
            <div class="card-body">
                <form id="receiptUploadForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Upload Receipt Image</label>
                        <input type="file" class="form-control" name="receipt" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Expense Category</label>
                        <select class="form-control" name="category">
                            <?php foreach($expense_categories as $category): ?>
                            <option><?= $category ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Process Receipt</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Mobile App Integration</h4>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fas fa-mobile-alt fa-3x text-primary"></i>
                </div>
                <h5>Booking Mobile App</h5>
                <p class="text-muted">Capture receipts on the go with our mobile app</p>
                
                <div class="mt-4">
                    <img src="/assets/img/qr-code.png" alt="QR Code" class="img-fluid mb-3" style="max-width: 150px;">
                    <p class="small text-muted">Scan to download mobile app</p>
                </div>

                <div class="list-group mt-4">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>This Month</span>
                        <span class="badge badge-success">ETB 25,480</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Receipts Processed</span>
                        <span class="badge badge-primary">45</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Auto-categorized</span>
                        <span class="badge badge-info">85%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>