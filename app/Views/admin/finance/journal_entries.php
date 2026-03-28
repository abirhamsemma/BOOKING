<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Journal Entries</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Entry
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Entry No</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Debit Account</th>
                                <th>Credit Account</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                            <tr>
                                <td><strong><?= $entry['entry_no'] ?></strong></td>
                                <td><?= $entry['date'] ?></td>
                                <td><?= $entry['description'] ?></td>
                                <td><?= $entry['debit_account'] ?></td>
                                <td><?= $entry['credit_account'] ?></td>
                                <td><strong>ETB <?= $entry['amount'] ?></strong></td>
                                <td>
                                    <span class="badge badge-<?= $entry['status'] === 'Posted' ? 'success' : 'warning' ?>">
                                        <?= $entry['status'] ?>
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