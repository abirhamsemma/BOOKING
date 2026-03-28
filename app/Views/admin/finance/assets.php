<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Fixed Assets</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Asset ID</th>
                                <th>Asset Name</th>
                                <th>Purchase Date</th>
                                <th>Purchase Cost</th>
                                <th>Current Value</th>
                                <th>Depreciation Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($assets as $asset): ?>
                            <tr>
                                <td><strong><?= $asset['asset_id'] ?></strong></td>
                                <td><?= $asset['asset_name'] ?></td>
                                <td><?= $asset['purchase_date'] ?></td>
                                <td>ETB <?= $asset['purchase_cost'] ?></td>
                                <td><strong>ETB <?= $asset['current_value'] ?></strong></td>
                                <td><?= $asset['depreciation_method'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Depreciation Schedule</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Asset Name</th>
                                <th>Period</th>
                                <th>Depreciation Amount</th>
                                <th>Accumulated Depreciation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($depreciation as $dep): ?>
                            <tr>
                                <td><?= $dep['asset_name'] ?></td>
                                <td><?= $dep['period'] ?></td>
                                <td>ETB <?= $dep['depreciation_amount'] ?></td>
                                <td>ETB <?= $dep['accumulated_depreciation'] ?></td>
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