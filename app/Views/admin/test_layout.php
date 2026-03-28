<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body">
        <h1>Layout Test</h1>
        <p>If you see this with full layout, layout system works!</p>
        <p>Current directory: <?= __DIR__ ?></p>
    </div>
</div>
<?= $this->endSection() ?>