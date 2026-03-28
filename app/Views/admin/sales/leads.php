<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/select2/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item active">Leads & Opportunities</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Manage Leads & Opportunities</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#addLeadModal">
                        <i class="fas fa-plus"></i> Add New Lead
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-control select2" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="qualified">Qualified</option>
                            <option value="proposal">Proposal Sent</option>
                            <option value="negotiation">Negotiation</option>
                            <option value="closed_won">Closed Won</option>
                            <option value="closed_lost">Closed Lost</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control select2" id="sourceFilter">
                            <option value="">All Sources</option>
                            <option value="website">Website</option>
                            <option value="referral">Referral</option>
                            <option value="social_media">Social Media</option>
                            <option value="cold_call">Cold Call</option>
                            <option value="email">Email Campaign</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="searchLead" placeholder="Search leads...">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary btn-block" id="filterBtn">Apply Filters</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped" id="leads-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Lead Name</th>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Source</th>
                                <th>Status</th>
                                <th>Value</th>
                                <th>Assigned To</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($leads)): ?>
                                <?php foreach ($leads as $index => $lead): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div class="font-weight-600"><?= $lead['full_name'] ?></div>
                                        <div class="text-small text-muted"><?= $lead['title'] ?? 'N/A' ?></div>
                                    </td>
                                    <td><?= $lead['company'] ?? 'N/A' ?></td>
                                    <td>
                                        <div><?= $lead['phone'] ?></div>
                                        <div class="text-small"><?= $lead['email'] ?></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-info"><?= ucfirst(str_replace('_', ' ', $lead['lead_source'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= 
                                            $lead['status'] == 'new' ? 'secondary' :
                                            ($lead['status'] == 'contacted' ? 'primary' :
                                            ($lead['status'] == 'qualified' ? 'warning' :
                                            ($lead['status'] == 'proposal' ? 'info' :
                                            ($lead['status'] == 'negotiation' ? 'primary' :
                                            ($lead['status'] == 'closed_won' ? 'success' : 'danger')))))
                                        ?>">
                                            <?= ucfirst(str_replace('_', ' ', $lead['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= $lead['estimated_value'] ? 'ETB ' . number_format($lead['estimated_value'], 2) : 'N/A' ?></td>
                                    <td><?= $lead['assigned_to_name'] ?? 'Unassigned' ?></td>
                                    <td><?= date('M d, Y', strtotime($lead['created_at'])) ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-info view-lead" data-id="<?= $lead['lead_id'] ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-warning edit-lead" data-id="<?= $lead['lead_id'] ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger delete-lead" data-id="<?= $lead['lead_id'] ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" class="text-center">No leads found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Lead Modal -->
<div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLeadModalLabel">Add New Lead</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addLeadForm" method="POST" action="<?= site_url('sales/leads/store') ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Full Name *</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Title/Position</label>
                            <input type="text" class="form-control" name="title">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Company</label>
                            <input type="text" class="form-control" name="company">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Lead Source *</label>
                            <select class="form-control select2" name="lead_source" required>
                                <option value="">Select Source</option>
                                <option value="website">Website</option>
                                <option value="referral">Referral</option>
                                <option value="social_media">Social Media</option>
                                <option value="cold_call">Cold Call</option>
                                <option value="email">Email Campaign</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Phone *</label>
                            <input type="text" class="form-control" name="phone" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Status *</label>
                            <select class="form-control select2" name="status" required>
                                <option value="new">New</option>
                                <option value="contacted">Contacted</option>
                                <option value="qualified">Qualified</option>
                                <option value="proposal">Proposal Sent</option>
                                <option value="negotiation">Negotiation</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Estimated Value (ETB)</label>
                            <input type="number" class="form-control" name="estimated_value" step="0.01">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#leads-table').DataTable({
        "pageLength": 25,
        "order": [[8, "desc"]]
    });

    // Initialize Select2
    $('.select2').select2();

    // Filter functionality
    $('#filterBtn').click(function() {
        var status = $('#statusFilter').val();
        var source = $('#sourceFilter').val();
        var search = $('#searchLead').val();
        
        // Implement filter logic here
        console.log('Filtering:', {status, source, search});
    });

    // Form submission
    $('#addLeadForm').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#addLeadModal').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error occurred while saving lead');
            }
        });
    });

    // View lead details
    $('.view-lead').click(function() {
        var leadId = $(this).data('id');
        window.location.href = '<?= site_url('sales/leads/view/') ?>' + leadId;
    });

    // Edit lead
    $('.edit-lead').click(function() {
        var leadId = $(this).data('id');
        // Implement edit functionality
        console.log('Edit lead:', leadId);
    });

    // Delete lead
    $('.delete-lead').click(function() {
        var leadId = $(this).data('id');
        if (confirm('Are you sure you want to delete this lead?')) {
            // Implement delete functionality
            console.log('Delete lead:', leadId);
        }
    });
});
</script>
<?= $this->endSection() ?>