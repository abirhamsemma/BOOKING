<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - inventory_type<?= $this->endSection() ?>

<?= $this->section('page_title') ?>inventory_type <?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style type="text/css">
        .image-upload > input[type=file] {
            display: none;
            cursor: pointer;
        }
        #more {display: none;}
</style>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
             <section class="section">
                <div class="row">
                    <div class="col-12">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?= site_url('setting') ?>">Settings</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Inventory Measurement Type</li>
                                </ol>
                            </nav>
                            
                            <!-- Flash Messages -->
                            <div class="card-body">
                                <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?= session()->getFlashdata('success') ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                                
                                <?php if (session()->getFlashdata('fail')): ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Inventory Measurement Types</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newInventorytype">New Measurement Type</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                   <div class="table-responsive">
              <table class="table table-striped" id="table-1">
                <thead>
                 <tr>
                <th class="text-center">#</th>
                <th>Measurement Type Name</th>
                <th>Created Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
           </thead>
            <tbody>
            <?php 
            if (!empty($inventory_types)) {
                $count = 0;
                foreach ($inventory_types as $type): 
            ?>
            <tr>
                <td class="text-center"><?= ++$count ?></td>
                <td><?= esc($type['inventory_measurement_type_name']) ?></td>
                <td>
                    <?php 
                    if (isset($type['inventory_measurement_type_created_at'])) {
                        echo date('d-m-Y', strtotime($type['inventory_measurement_type_created_at']));
                    } elseif (isset($type['inventory_measurement_type_created_date'])) {
                        echo date('d-m-Y', strtotime($type['inventory_measurement_type_created_date']));
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </td>
                <td>
                    <?php if ($type['inventory_measurement_type_status'] == 'active'): ?>
                    <div class="badge badge-success badge-shadow">Active</div>
                    <?php else: ?>
                    <div class="badge badge-warning badge-shadow">Suspended</div>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="btn-group btn-group-sm">
                        <?php if ($type['inventory_measurement_type_status'] == 'active'): ?>
                        <button class="btn btn-info editModal"
                                data-toggle="tooltip" title="Edit"
                                data-eid="<?= $type['inventory_measurement_type_id'] ?>"
                                data-ename="<?= esc($type['inventory_measurement_type_name']) ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-warning suspendModal"
                                data-toggle="tooltip" title="Suspend"
                                data-sid="<?= $type['inventory_measurement_type_id'] ?>"
                                data-sname="<?= esc($type['inventory_measurement_type_name']) ?>">
                            <i class="fas fa-pause-circle"></i>
                        </button>
                        <?php else: ?>
                        <button class="btn btn-info" disabled
                                data-toggle="tooltip" title="Unable to Edit, Reactivate First">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-success reactivateModal"
                                data-toggle="tooltip" title="Reactivate"
                                data-rid="<?= $type['inventory_measurement_type_id'] ?>"
                                data-rname="<?= esc(ucwords($type['inventory_measurement_type_name'])) ?>">
                            <i class="fas fa-redo"></i>
                        </button>
                        <?php endif; ?>
                        <button class="btn btn-danger deleteModal"
                                data-toggle="tooltip" title="Delete"
                                data-did="<?= $type['inventory_measurement_type_id'] ?>"
                                data-dname="<?= esc($type['inventory_measurement_type_name']) ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php 
                endforeach;
            } else {
            ?>
            <tr>
                <td colspan="5" class="text-center">No measurement types found.</td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>

                <!-- Suspend Modal -->
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('inventory_type') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">
                                        <b class="text-warning">Suspend Measurement Type</b> - 
                                        <b id="sInventorytypeName"></b>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="sInventorytypeId" name="inventory_measurement_type_id">
                                    <p>Are you sure you want to suspend this measurement type?</p>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-warning" name="suspend_inventory_type">
                                        Suspend Measurement Type
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reactivate Modal -->
                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('inventory_type') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">
                                        <b class="text-success">Reactivate Measurement Type</b> - 
                                        <b id="rInventorytypeName"></b>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rInventorytypeId" name="inventory_measurement_type_id">
                                    <p>Are you sure you want to reactivate this measurement type?</p>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-success" name="reactivate_inventory_type">
                                        Reactivate Measurement Type
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('inventory_type') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">
                                        <b class="text-danger">Delete Measurement Type</b> - 
                                        <b id="dInventorytypeName"></b>
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dInventorytypeId" name="inventory_measurement_type_id">
                                    <p class="text-danger"><strong>Warning:</strong> This action cannot be undone. Are you sure you want to delete this measurement type?</p>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-danger" name="delete_inventory_type">
                                        Delete Measurement Type
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- New Measurement Type Modal -->
                <div class="modal fade" id="newInventorytype" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('inventory_type') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">New Measurement Type</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Measurement Type Name</label>
                                        <input class="form-control" type="text" 
                                               placeholder="Enter measurement type name (e.g., Kilograms, Liters)" 
                                               name="inventory_measurement_type_name" required
                                               minlength="2" maxlength="100">
                                        <small class="form-text text-muted">
                                            Enter a unique name for the measurement type.
                                        </small>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_inventory_type">
                                        Register Measurement Type
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('inventory_type') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Edit Measurement Type</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Measurement Type Name</label>
                                        <input type="hidden" id="eInventorytypeId" name="inventory_measurement_type_id">
                                        <input class="form-control" type="text" id="eInventorytypeNameVal" 
                                               placeholder="Measurement Type Name" 
                                               name="inventory_measurement_type_name" required
                                               minlength="2" maxlength="100">
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_inventory_type">
                                        Update Measurement Type
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

             <?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded - initializing event listeners');
    
    // Edit Modal
    $(document).on('click', '.editModal', function() {
        console.log('Edit button clicked');
        const typeId = $(this).data('eid');
        const typeName = $(this).data('ename');
        
        $('#eInventorytypeId').val(typeId);
        $('#eInventorytypeNameVal').val(typeName);
        $('#editModal').modal('show');
    });

    // Suspend Modal
    $(document).on('click', '.suspendModal', function() {
        console.log('Suspend button clicked');
        const typeId = $(this).data('sid');
        const typeName = $(this).data('sname');
        
        $('#sInventorytypeId').val(typeId);
        $('#sInventorytypeName').text(typeName);
        $('#suspendModal').modal('show');
    });

    // Reactivate Modal
    $(document).on('click', '.reactivateModal', function() {
        console.log('Reactivate button clicked');
        const typeId = $(this).data('rid');
        const typeName = $(this).data('rname');
        
        $('#rInventorytypeId').val(typeId);
        $('#rInventorytypeName').text(typeName);
        $('#reactivateModal').modal('show');
    });

    // Delete Modal
    $(document).on('click', '.deleteModal', function() {
        console.log('Delete button clicked');
        const typeId = $(this).data('did');
        const typeName = $(this).data('dname');
        
        $('#dInventorytypeId').val(typeId);
        $('#dInventorytypeName').text(typeName);
        $('#deleteModal').modal('show');
    });

    // Initialize DataTable with proper configuration
    if ($('#table-1').length) {
        $('#table-1').DataTable({
            "pageLength": 10,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
                { 
                    "targets": [0], // # column
                    "orderable": false,
                    "searchable": false,
                    "width": "50px"
                },
                { 
                    "targets": [4], // Action column
                    "orderable": false,
                    "searchable": false,
                    "width": "150px"
                },
                { 
                    "targets": [2, 3], // Date and Status columns
                    "width": "120px"
                }
            ],
            "order": [[1, 'asc']], // Order by name column
            "language": {
                "emptyTable": "No measurement types found",
                "zeroRecords": "No matching measurement types found"
            }
        });
    }

    // Clear form when new modal is closed
    $('#newInventorytype').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });

    // Clear form when edit modal is closed
    $('#editModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });
});
</script>

<?= $this->endSection() ?>

