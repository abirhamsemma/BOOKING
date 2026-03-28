<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Tax Rates</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tax Type</th>
                                <th>Rate</th>
                                <th>Applicable To</th>
                                <th>Filing Frequency</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tax_rates as $rate): ?>
                            <tr>
                                <td><strong><?= $rate['tax_type'] ?></strong></td>
                                <td><span class="badge badge-primary"><?= $rate['rate'] ?></span></td>
                                <td><?= $rate['applicable_to'] ?></td>
                                <td><?= $rate['filing_frequency'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Tax Returns</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Return Period</th>
                                <th>Tax Type</th>
                                <th>Filing Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tax_returns as $return): ?>
                            <tr>
                                <td><?= $return['return_period'] ?></td>
                                <td><?= $return['tax_type'] ?></td>
                                <td><?= $return['filing_date'] ?></td>
                                <td><strong>ETB <?= $return['amount'] ?></strong></td>
                                <td>
                                    <span class="badge badge-<?= $return['status'] === 'Paid' ? 'success' : 'warning' ?>">
                                        <?= $return['status'] ?>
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