<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Chart of Accounts</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Account Code</th>
                                <th>Account Name</th>
                                <th>Type</th>
                                <th>Balance</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($accounts as $account): ?>
                            <tr>
                                <td><strong><?= $account['account_code'] ?></strong></td>
                                <td><?= $account['account_name'] ?></td>
                                <td>
                                    <span class="badge badge-<?= 
                                        $account['account_type'] === 'Assets' ? 'success' : 
                                        ($account['account_type'] === 'Liabilities' ? 'danger' : 
                                        ($account['account_type'] === 'Equity' ? 'primary' : 'warning'))
                                    ?>">
                                        <?= $account['account_type'] ?>
                                    </span>
                                </td>
                                <td><strong>ETB <?= $account['balance'] ?></strong></td>
                                <td>
                                    <span class="badge badge-<?= $account['status'] === 'Active' ? 'success' : 'secondary' ?>">
                                        <?= $account['status'] ?>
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
</div>
<?= $this->endSection() ?>