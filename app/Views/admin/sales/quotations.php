<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/select2/dist/css/select2.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item">Sales</div>
<div class="breadcrumb-item active">Quotations & Orders</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Quotations & Sales Orders</h4>
                <div class="card-header-action">
                    <div class="btn-group">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#addQuotationModal">
                            <i class="fas fa-plus"></i> New Quotation
                        </button>
                        <button class="btn btn-success" data-toggle="modal" data-target="#addOrderModal">
                            <i class="fas fa-shopping-cart"></i> New Order
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="quotations-tab" data-toggle="tab" href="#quotations" role="tab" aria-controls="quotations" aria-selected="true">Quotations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="orders-tab" data-toggle="tab" href="#orders" role="tab" aria-controls="orders" aria-selected="false">Sales Orders</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <!-- Quotations Tab -->
                    <div class="tab-pane fade show active" id="quotations" role="tabpanel" aria-labelledby="quotations-tab">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped" id="quotations-table">
                                <thead>
                                    <tr>
                                        <th>Quotation #</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Expiry Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($quotations)): ?>
                                        <?php foreach ($quotations as $quote): ?>
                                        <tr>
                                            <td><?= $quote['quotation_number'] ?></td>
                                            <td><?= $quote['customer_name'] ?></td>
                                            <td><?= date('M d, Y', strtotime($quote['quotation_date'])) ?></td>
                                            <td><?= date('M d, Y', strtotime($quote['expiry_date'])) ?></td>
                                            <td>ETB <?= number_format($quote['total_amount'], 2) ?></td>
                                            <td>
                                                <span class="badge badge-<?= 
                                                    $quote['status'] == 'draft' ? 'secondary' :
                                                    ($quote['status'] == 'sent' ? 'info' :
                                                    ($quote['status'] == 'accepted' ? 'success' :
                                                    ($quote['status'] == 'rejected' ? 'danger' : 'warning')))
                                                ?>">
                                                    <?= ucfirst($quote['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?= site_url('sales/quotations/view/' . $quote['quotation_id']) ?>" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('sales/quotations/print/' . $quote['quotation_id']) ?>" class="btn btn-sm btn-warning" target="_blank">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                    <?php if ($quote['status'] == 'accepted'): ?>
                                                    <button class="btn btn-sm btn-success convert-order" data-id="<?= $quote['quotation_id'] ?>">
                                                        <i class="fas fa-cart-plus"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No quotations found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Orders Tab -->
                    <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                        <div class="table-responsive mt-3">
                            <table class="table table-striped" id="orders-table">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Date</th>
                                        <th>Delivery Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($orders)): ?>
                                        <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td><?= $order['order_number'] ?></td>
                                            <td><?= $order['customer_name'] ?></td>
                                            <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                                            <td><?= $order['delivery_date'] ? date('M d, Y', strtotime($order['delivery_date'])) : 'N/A' ?></td>
                                            <td>ETB <?= number_format($order['total_amount'], 2) ?></td>
                                            <td>
                                                <span class="badge badge-<?= 
                                                    $order['status'] == 'draft' ? 'secondary' :
                                                    ($order['status'] == 'confirmed' ? 'info' :
                                                    ($order['status'] == 'processing' ? 'primary' :
                                                    ($order['status'] == 'shipped' ? 'warning' :
                                                    ($order['status'] == 'delivered' ? 'success' : 'danger'))))
                                                ?>">
                                                    <?= ucfirst($order['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="<?= site_url('sales/orders/view/' . $order['order_id']) ?>" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?= site_url('sales/orders/edit/' . $order['order_id']) ?>" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="<?= site_url('sales/invoices/create/' . $order['order_id']) ?>" class="btn btn-sm btn-success">
                                                        <i class="fas fa-file-invoice"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No orders found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Quotation Modal -->
<div class="modal fade" id="addQuotationModal" tabindex="-1" role="dialog" aria-labelledby="addQuotationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuotationModalLabel">Create New Quotation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addQuotationForm" method="POST" action="<?= site_url('sales/quotations/store') ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Customer *</label>
                            <select class="form-control select2" name="customer_id" required>
                                <option value="">Select Customer</option>
                                <?php if (!empty($customers)): ?>
                                    <?php foreach ($customers as $customer): ?>
                                    <option value="<?= $customer['customer_id'] ?>"><?= $customer['full_name'] ?> - <?= $customer['company'] ?? 'N/A' ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Quotation Date *</label>
                            <input type="date" class="form-control" name="quotation_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Expiry Date *</label>
                            <input type="date" class="form-control" name="expiry_date" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Validity (Days)</label>
                            <input type="number" class="form-control" name="validity_days" value="30" min="1">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Create Quotation</button>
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
    // Initialize DataTables
    $('#quotations-table').DataTable();
    $('#orders-table').DataTable();

    // Initialize Select2
    $('.select2').select2();

    // Set expiry date based on validity days
    $('input[name="validity_days"]').change(function() {
        var quotationDate = $('input[name="quotation_date"]').val();
        var validityDays = $(this).val();
        
        if (quotationDate && validityDays) {
            var expiryDate = new Date(quotationDate);
            expiryDate.setDate(expiryDate.getDate() + parseInt(validityDays));
            
            var formattedDate = expiryDate.toISOString().split('T')[0];
            $('input[name="expiry_date"]').val(formattedDate);
        }
    });

    // Convert quotation to order
    $('.convert-order').click(function() {
        var quotationId = $(this).data('id');
        if (confirm('Convert this quotation to sales order?')) {
            window.location.href = '<?= site_url('sales/quotations/convert/') ?>' + quotationId;
        }
    });
});
</script>
<?= $this->endSection() ?>