<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Connected Bank Accounts</h4>
            </div>
            <div class="card-body">
                <?php foreach($connected_banks as $bank): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5><?= $bank['bank_name'] ?></h5>
                                <p class="text-muted">Account: <?= $bank['account_number'] ?></p>
                                <div class="d-flex">
                                    <span class="badge badge-<?= $bank['status'] == 'connected' ? 'success' : 'warning' ?> mr-2">
                                        <?= ucfirst($bank['status']) ?>
                                    </span>
                                    <span class="text-muted">Last sync: <?= $bank['last_sync'] ?></span>
                                </div>
                            </div>
                            <div class="col-md-4 text-right">
                                <h5>ETB <?= $bank['balance'] ?></h5>
                                <p class="text-muted"><?= $bank['unreconciled'] ?> unreconciled</p>
                                <button class="btn btn-primary btn-sm sync-bank" data-bank-id="1">
                                    <i class="fas fa-sync-alt"></i> Sync Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="text-center mt-4">
                    <button class="btn btn-outline-primary">
                        <i class="fas fa-plus"></i> Connect New Bank Account
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Bank Reconciliation</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-success" style="width: 85%">85%</div>
                    </div>
                    <small class="text-muted">Auto-reconciled this month</small>
                </div>

                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Pending Matches</span>
                        <span class="badge badge-warning">7</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Unmatched Transactions</span>
                        <span class="badge badge-danger">3</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>This Month's Volume</span>
                        <span class="badge badge-success">ETB 245,000</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Supported Ethiopian Banks</h4>
            </div>
            <div class="card-body">
                <div class="list-unstyled">
                    <div class="media mb-3">
                        <div class="media-body">
                            <h6 class="mt-0">Commercial Bank of Ethiopia</h6>
                            <small class="text-success">✅ Fully Integrated</small>
                        </div>
                    </div>
                    <div class="media mb-3">
                        <div class="media-body">
                            <h6 class="mt-0">Awash Bank</h6>
                            <small class="text-warning">🔄 Coming Soon</small>
                        </div>
                    </div>
                    <div class="media">
                        <div class="media-body">
                            <h6 class="mt-0">Dashen Bank</h6>
                            <small class="text-success">✅ Fully Integrated</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>