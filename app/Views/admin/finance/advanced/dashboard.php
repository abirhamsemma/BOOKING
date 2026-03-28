<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Advanced Finance Dashboard</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Statistics Cards -->
                    <div class="col-lg-3 col-md-6">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-primary">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Auto-Reconciled</h4>
                                </div>
                                <div class="card-body">
                                    <?= $stats['auto_reconciled']['count'] ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-success">
                                <i class="fas fa-redo"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Recurring Templates</h4>
                                </div>
                                <div class="card-body">
                                    <?= $stats['recurring_saved']['count'] ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-warning">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Mobile Receipts</h4>
                                </div>
                                <div class="card-body">
                                    <?= $stats['mobile_receipts']['count'] ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card card-statistic-1">
                            <div class="card-icon bg-danger">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div class="card-wrap">
                                <div class="card-header">
                                    <h4>Tax Filings</h4>
                                </div>
                                <div class="card-body">
                                    <?= $stats['tax_filings']['count'] ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feature Cards -->
                <div class="row mt-4">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-university text-primary"></i> Bank Feeds</h5>
                            </div>
                            <div class="card-body">
                                <p>Automated bank reconciliation with Ethiopian banks</p>
                                <?php foreach($bank_accounts as $bank): ?>
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?= $bank['bank_name'] ?></span>
                                    <span class="badge badge-<?= $bank['status'] == 'connected' ? 'success' : 'warning' ?>">
                                        <?= $bank['status'] ?>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                                <a href="<?= site_url('finance/advanced/bank-feeds') ?>" class="btn btn-primary btn-sm mt-2">Manage</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-redo text-success"></i> Recurring Transactions</h5>
                            </div>
                            <div class="card-body">
                                <p>Automate repeating invoices and expenses</p>
                                <div class="progress mb-2">
                                    <div class="progress-bar bg-success" style="width: 75%">75% Automated</div>
                                </div>
                                <small class="text-muted">23 active templates saving 15 hours/month</small>
                                <a href="<?= site_url('finance/advanced/recurring') ?>" class="btn btn-success btn-sm mt-2">Configure</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-users text-info"></i> Client Portal</h5>
                            </div>
                            <div class="card-body">
                                <p>Self-service portal for your customers</p>
                                <div class="d-flex justify-content-between">
                                    <span>Active Clients</span>
                                    <strong>45</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Pending Invoices</span>
                                    <strong>12</strong>
                                </div>
                                <a href="<?= site_url('finance/advanced/client-portal') ?>" class="btn btn-info btn-sm mt-2">View Portal</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-mobile-alt text-warning"></i> Mobile Receipts</h5>
                            </div>
                            <div class="card-body">
                                <p>Capture expenses on the go with mobile app</p>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Pending Approval</span>
                                    <span class="badge badge-warning">8 receipts</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>This Month</span>
                                    <span class="badge badge-success">ETB 15,240</span>
                                </div>
                                <a href="<?= site_url('finance/advanced/mobile-receipts') ?>" class="btn btn-warning btn-sm mt-2">Manage Receipts</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-file-invoice-dollar text-danger"></i> Tax E-Filing</h5>
                            </div>
                            <div class="card-body">
                                <p>Direct integration with Ethiopian Tax Authority</p>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>VAT Filing</span>
                                    <span class="badge badge-success">Due: 15th</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Income Tax</span>
                                    <span class="badge badge-info">Current</span>
                                </div>
                                <a href="<?= site_url('finance/advanced/tax-efiling') ?>" class="btn btn-danger btn-sm mt-2">File Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>