<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Payment Gateway Integrations</h4>
            </div>
            <div class="card-body">
                <?php foreach($gateways as $gateway): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5><?= $gateway['name'] ?></h5>
                                <div class="row mt-3">
                                    <div class="col-6">
                                        <small class="text-muted">Transaction Fee</small>
                                        <p class="mb-0"><?= $gateway['transaction_fee'] ?></p>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Daily Limit</small>
                                        <p class="mb-0">ETB <?= $gateway['daily_limit'] ?></p>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span class="badge badge-<?= $gateway['status'] == 'connected' ? 'success' : 'warning' ?>">
                                        <?= $gateway['status'] ?>
                                    </span>
                                    <small class="text-muted ml-2">Recent volume: ETB <?= $gateway['recent_volume'] ?></small>
                                </div>
                            </div>
                            <div class="col-md-4 text-right">
                                <?php if($gateway['status'] == 'connected'): ?>
                                <button class="btn btn-success btn-sm">Configure</button>
                                <button class="btn btn-info btn-sm">Test</button>
                                <?php else: ?>
                                <button class="btn btn-primary btn-sm">Connect</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Recent Payments</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_payments as $payment): ?>
                            <tr>
                                <td><?= $payment['date'] ?></td>
                                <td><?= $payment['client'] ?></td>
                                <td>ETB <?= $payment['amount'] ?></td>
                                <td><?= $payment['method'] ?></td>
                                <td>
                                    <span class="badge badge-success"><?= $payment['status'] ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Payment Statistics</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="progress-circle" data-percent="75">
                        <span class="progress-circle-value">75%</span>
                    </div>
                    <p class="text-muted">Online Payment Adoption</p>
                </div>

                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>This Month's Volume</span>
                        <span class="badge badge-primary">ETB 125,000</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Successful Transactions</span>
                        <span class="badge badge-success">98%</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Average Processing Time</span>
                        <span class="badge badge-info">2.3s</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Payment Methods Used</span>
                        <span class="badge badge-warning">3</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Setup New Gateway</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group">
                        <label>Gateway Provider</label>
                        <select class="form-control">
                            <option>CBE Birr</option>
                            <option>HelloCash</option>
                            <option>M-Birr</option>
                            <option>Bank Transfer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>API Key</label>
                        <input type="text" class="form-control" placeholder="Enter API key">
                    </div>
                    <div class="form-group">
                        <label>Secret Key</label>
                        <input type="password" class="form-control" placeholder="Enter secret key">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Connect Gateway</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>