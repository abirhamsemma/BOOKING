<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Recurring Transactions</h4>
            </div>
            <div class="card-body">
                <p>This feature is under development. Coming soon!</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>