<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Bank Accounts</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Bank Name</th>
                                <th>Account Number</th>
                                <th>Account Type</th>
                                <th>Balance</th>
                                <th>Currency</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bank_accounts as $account): ?>
                            <tr>
                                <td><?= $account['bank_name'] ?></td>
                                <td><?= $account['account_number'] ?></td>
                                <td><?= $account['account_type'] ?></td>
                                <td><strong><?= $account['currency'] ?> <?= $account['balance'] ?></strong></td>
                                <td><?= $account['currency'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Recent Transactions</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?= $transaction['date'] ?></td>
                                <td><?= $transaction['description'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $transaction['type'] === 'Credit' ? 'success' : 'danger' ?>">
                                        <?= $transaction['type'] ?>
                                    </span>
                                </td>
                                <td><strong>ETB <?= $transaction['amount'] ?></strong></td>
                                <td>ETB <?= $transaction['balance'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>