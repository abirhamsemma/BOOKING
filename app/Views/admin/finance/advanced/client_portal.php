<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Client Portal - Active Clients</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Balance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($clients as $client): ?>
                            <tr>
                                <td><?= $client['name'] ?></td>
                                <td><?= $client['email'] ?></td>
                                <td>
                                    <span class="badge badge-success"><?= $client['status'] ?></span>
                                </td>
                                <td><?= $client['last_login'] ?></td>
                                <td>ETB <?= $client['outstanding_balance'] ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary">View</button>
                                    <button class="btn btn-sm btn-info">Send Reminder</button>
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
                <h4>Recent Invoices</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_invoices as $invoice): ?>
                            <tr>
                                <td><?= $invoice['invoice_no'] ?></td>
                                <td><?= $invoice['client'] ?></td>
                                <td>ETB <?= $invoice['amount'] ?></td>
                                <td><?= $invoice['due_date'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $invoice['status'] == 'paid' ? 'success' : 'warning' ?>">
                                        <?= $invoice['status'] ?>
                                    </span>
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
                <h4>Portal Statistics</h4>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Active Clients</span>
                        <span class="badge badge-primary"><?= count($clients) ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Pending Invoices</span>
                        <span class="badge badge-warning">3</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>This Month's Payments</span>
                        <span class="badge badge-success">ETB 85,000</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between">
                        <span>Portal Usage</span>
                        <span class="badge badge-info">78%</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary">Send Bulk Reminders</button>
                    <button class="btn btn-success">Generate Client Statements</button>
                    <button class="btn btn-info">Portal Settings</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>