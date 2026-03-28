<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Tax Returns Status</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tax Period</th>
                                <th>Tax Type</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tax_returns as $return): ?>
                            <tr>
                                <td><?= $return['period'] ?></td>
                                <td><?= $return['type'] ?></td>
                                <td><?= $return['due_date'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $return['status'] == 'filed' ? 'success' : 'warning' ?>">
                                        <?= $return['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($return['status'] == 'pending'): ?>
                                    <button class="btn btn-primary btn-sm">Prepare Return</button>
                                    <?php else: ?>
                                    <button class="btn btn-info btn-sm">View Filed</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>VAT Return - February 2024</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>VAT Collected</h6>
                        <table class="table table-bordered">
                            <tr>
                                <td>Standard Rate (15%)</td>
                                <td class="text-right">ETB 45,000.00</td>
                            </tr>
                            <tr>
                                <td>Zero Rate</td>
                                <td class="text-right">ETB 0.00</td>
                            </tr>
                            <tr class="table-primary">
                                <td><strong>Total VAT Collected</strong></td>
                                <td class="text-right"><strong>ETB 45,000.00</strong></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>VAT Paid</h6>
                        <table class="table table-bordered">
                            <tr>
                                <td>Input VAT</td>
                                <td class="text-right">ETB 22,500.00</td>
                            </tr>
                            <tr>
                                <td>Capital Goods</td>
                                <td class="text-right">ETB 5,000.00</td>
                            </tr>
                            <tr class="table-info">
                                <td><strong>Total VAT Payable</strong></td>
                                <td class="text-right"><strong>ETB 17,500.00</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <button class="btn btn-success btn-lg">File VAT Return</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Ethiopian Tax Authority</h4>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fas fa-landmark fa-3x text-danger"></i>
                </div>
                <h5>Direct E-Filing</h5>
                <p class="text-muted">Seamless integration with Ethiopian Revenue and Customs Authority</p>
                
                <div class="list-group mt-4">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Connection Status</span>
                        <span class="badge badge-success"><?= $filing_status['connection_status'] ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Last Filing</span>
                        <span><?= $filing_status['last_filing_date'] ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Next Due Date</span>
                        <span class="badge badge-warning"><?= $filing_status['next_deadline'] ?></span>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-outline-primary btn-block">Tax Authority Portal</button>
                    <button class="btn btn-outline-info btn-block">Filing History</button>
                    <button class="btn btn-outline-success btn-block">Download Certificates</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>