<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Budget vs Actual</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Account</th>
                                <th>Budget Amount</th>
                                <th>Actual Spent</th>
                                <th>Variance</th>
                                <th>Variance %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($budgets as $budget): ?>
                            <tr>
                                <td><?= $budget['department'] ?></td>
                                <td><?= $budget['account'] ?></td>
                                <td>ETB <?= $budget['budget_amount'] ?></td>
                                <td>ETB <?= $budget['actual_spent'] ?></td>
                                <td>
                                    <span class="text-<?= strpos($budget['variance'], '-') !== false ? 'success' : 'danger' ?>">
                                        ETB <?= $budget['variance'] ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-<?= strpos($budget['variance_percent'], '-') !== false ? 'success' : 'danger' ?>">
                                        <?= $budget['variance_percent'] ?>
                                    </span>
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
                <h4>Budget Summary</h4>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Total Budget</h5>
                                <h3 class="text-primary">ETB <?= $variance['total_budget'] ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Actual Spent</h5>
                                <h3 class="text-info">ETB <?= $variance['total_actual'] ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Variance</h5>
                                <h3 class="text-success">ETB <?= $variance['total_variance'] ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5>Variance %</h5>
                                <h3 class="text-success"><?= $variance['variance_percent'] ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>