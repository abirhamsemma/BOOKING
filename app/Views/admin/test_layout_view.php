<!-- File: app/Views/test_layout_view.php -->
<?= $this->extend('layouts/test_layout') ?>

<?= $this->section('content') ?>
    <h2>✅ Layout Test Successful!</h2>
    <p>If you see this, the layout extension is WORKING!</p>
    <p>This green bordered area is the content section.</p>
    <p>Current time: <?= date('H:i:s') ?></p>
<?= $this->endSection() ?>