<?php
$active_menu = $active_menu ?? 'analytics';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('analytics') ?>">AI Analytics</a></div>
<div class="breadcrumb-item active"><?= $page_title ?></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .document-card { transition: transform 0.2s; border-left: 4px solid; }
    .document-card:hover { transform: translateY(-3px); }
    .status-processed { border-left-color: #28a745; }
    .status-processing { border-left-color: #ffc107; }
    .status-pending { border-left-color: #6c757d; }
    .confidence-high { color: #28a745; }
    .confidence-medium { color: #ffc107; }
    .confidence-low { color: #dc3545; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Document Processing Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Total Processed</h4>
                        </div>
                        <div class="card-body">
                            <?= $processing_stats['total_processed'] ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Accuracy Rate</h4>
                        </div>
                        <div class="card-body">
                            <?= $processing_stats['accuracy_rate'] ?>%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Avg Processing Time</h4>
                        </div>
                        <div class="card-body">
                            <?= $processing_stats['average_processing_time'] ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Monthly Savings</h4>
                        </div>
                        <div class="card-body">
                            <?= $processing_stats['savings_per_month'] ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Document List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Recent Documents</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload Documents
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php foreach ($documents as $doc): ?>
                        <div class="document-card card mb-3 status-<?= strtolower($doc['status']) ?>">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h6><?= $doc['document_name'] ?></h6>
                                        <p class="text-muted small mb-0">Type: <?= $doc['type'] ?> • Uploaded: <?= $doc['upload_date'] ?></p>
                                    </div>
                                    <div class="text-right">
                                        <span class="badge badge-<?= 
                                            $doc['status'] === 'Processed' ? 'success' : 
                                            ($doc['status'] === 'Processing' ? 'warning' : 'secondary')
                                        ?> mb-2">
                                            <?= $doc['status'] ?>
                                        </span>
                                        <div>
                                            <span class="badge confidence-<?= 
                                                $doc['confidence'] >= 90 ? 'high' : 
                                                ($doc['confidence'] >= 80 ? 'medium' : 'low')
                                            ?>">
                                                Confidence: <?= $doc['confidence'] ?>%
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <small class="text-muted d-block">Extracted Data:</small>
                                    <strong><?= $doc['extracted_data'] ?></strong>
                                </div>

                                <div class="btn-group w-100">
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit Data
                                    </button>
                                    <button class="btn btn-info btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </button>
                                    <button class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Verify
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Processing Tools -->
            <div class="col-md-4">
                <!-- Upload Area -->
                <div class="card">
                    <div class="card-header">
                        <h4>Upload Documents</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Select Document Type</label>
                            <select class="form-control">
                                <option>Invoice</option>
                                <option>Receipt</option>
                                <option>Contract</option>
                                <option>Report</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Upload Files</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="documentUpload" multiple>
                                <label class="custom-file-label" for="documentUpload">Choose files</label>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-block">
                            <i class="fas fa-upload"></i> Process Documents
                        </button>
                    </div>
                </div>

                <!-- Processing Stats -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Processing Statistics</h4>
                    </div>
                    <div class="card-body">
                        <div class="list-unstyled list-unstyled-border">
                            <div class="media">
                                <div class="media-icon"><i class="fas fa-file-invoice"></i></div>
                                <div class="media-body">
                                    <h6>Invoices Processed</h6>
                                    <div class="text-muted">89 documents</div>
                                </div>
                            </div>
                            <div class="media">
                                <div class="media-icon"><i class="fas fa-receipt"></i></div>
                                <div class="media-body">
                                    <h6>Receipts Processed</h6>
                                    <div class="text-muted">45 documents</div>
                                </div>
                            </div>
                            <div class="media">
                                <div class="media-icon"><i class="fas fa-file-contract"></i></div>
                                <div class="media-body">
                                    <h6>Contracts Processed</h6>
                                    <div class="text-muted">22 documents</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // File upload name display
    document.getElementById('documentUpload').addEventListener('change', function(e) {
        var fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file';
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>
<?= $this->endSection() ?>