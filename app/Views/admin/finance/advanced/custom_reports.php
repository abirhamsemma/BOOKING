<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Report Templates</h4>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach($report_templates as $template): ?>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1"><?= $template['name'] ?></h6>
                            <small><?= $template['category'] ?></small>
                        </div>
                        <small class="text-muted">Last run: <?= $template['last_run'] ?></small>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h4>Create New Report</h4>
            </div>
            <div class="card-body">
                <form>
                    <div class="form-group">
                        <label>Report Name</label>
                        <input type="text" class="form-control" placeholder="Enter report name">
                    </div>
                    <div class="form-group">
                        <label>Report Type</label>
                        <select class="form-control">
                            <option>Financial Statement</option>
                            <option>Aging Report</option>
                            <option>Analytical Report</option>
                            <option>Custom Query</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date Range</label>
                        <select class="form-control">
                            <option>This Month</option>
                            <option>Last Month</option>
                            <option>This Quarter</option>
                            <option>Custom Range</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Create Report</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Report Builder</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Available Fields</h6>
                        <div class="list-group">
                            <div class="list-group-item draggable" draggable="true">Account Name</div>
                            <div class="list-group-item draggable" draggable="true">Amount</div>
                            <div class="list-group-item draggable" draggable="true">Date</div>
                            <div class="list-group-item draggable" draggable="true">Category</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Report Columns</h6>
                        <div id="reportColumns" class="border p-3 min-height-200">
                            <p class="text-muted text-center">Drag fields here to build your report</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h6>Preview</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Account</th>
                                    <th>Jan</th>
                                    <th>Feb</th>
                                    <th>Mar</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Sales Revenue</td>
                                    <td>ETB 120,000</td>
                                    <td>ETB 135,000</td>
                                    <td>ETB 150,000</td>
                                    <td>ETB 405,000</td>
                                </tr>
                                <tr>
                                    <td>Operating Expenses</td>
                                    <td>ETB 85,000</td>
                                    <td>ETB 92,000</td>
                                    <td>ETB 78,000</td>
                                    <td>ETB 255,000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3 text-right">
                    <button class="btn btn-success">Generate Report</button>
                    <button class="btn btn-primary">Save Template</button>
                    <button class="btn btn-info">Export to Excel</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>