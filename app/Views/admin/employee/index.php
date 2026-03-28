<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - Employee<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Overview<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                    <div class="row">
                        <div class="col-12 col-sm-12 col-lg-12">
                            <!-- CI4 Flash Messages -->
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Success</b>, <?= esc(session()->getFlashdata('success')) ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (session()->getFlashdata('fail')): ?>
                                <div class="alert alert-danger alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        <b>Failed</b>, <?= esc(session()->getFlashdata('fail')) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Statistics Cards -->
                            <div class="row">
                                <div class="col-xl-3 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Active</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_employees_active ?? 0) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle l-bg-green text-white">
                                                        <i class="fas fa-users"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Inactive</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_employees_inactive ?? 0) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle bg-warning text-white">
                                                        <i class="fas fa-users"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Suspended</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_employees_suspended ?? 0) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle bg-danger text-white">
                                                        <i class="fas fa-users"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-xl-3 col-lg-6">
                                    <div class="card">
                                        <div class="card-body card-type-3">
                                            <div class="row">
                                                <div class="col">
                                                    <h5 class="text-muted mb-0">Total</h5>
                                                    <span class="font-weight-bold mb-0"><?= number_format($count_employees_all ?? 0) ?></span>
                                                </div>
                                                <div class="col-auto">
                                                    <div class="card-circle bg-info text-white">
                                                        <i class="fas fa-users"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Employee Table -->
                            <div class="card">
                                <div class="card-header">
                                    <h4>Employee</h4>
                                    <div class="card-header-action">
                                        <a href="<?= site_url('employee/register') ?>" class="btn btn-primary">New Employee</a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-3">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">#</th>
                                                    <th>Photo</th>
                                                    <th>Name</th>
                                                    <th>Phone</th>
                                                    <th>Employee ID</th>
                                                    <th>Branch</th>
                                                    <th>Role</th>
                                                    <th>Salary</th>
                                                    <th>Registered date</th> 
                                                    <th>Status</th> 
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($employees) && is_array($employees)): ?>
                                                    <?php $count = 1; ?>
                                                    <?php foreach ($employees as $employee): ?>
                                                        <tr>
                                                            <td><?= $count++ ?></td>
                                                            <td>
                                                                <?php if (!empty($employee['employee_photo'])): ?>
                                                                    <img src="<?= esc($employee['employee_photo']) ?>" alt="Employee Photo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                                                <?php else: ?>
                                                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                                        <i class="fas fa-user"></i>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?= esc(ucwords($employee['employee_first_name'] . ' ' . $employee['employee_middle_name'] . ' ' . $employee['employee_last_name'])) ?></td>
                                                            <td><?= esc($employee['employee_phone_number']) ?></td>
                                                            <td><?= esc(strtoupper($employee['employee_staff_id'] ?? 'N/A')) ?></td>
                                                            <td><?= esc($employee['branch_name'] ?? 'N/A') ?></td>
                                                            <td><?= esc($employee['role_name'] ?? 'N/A') ?></td>
                                                            <td><?= '-' ?></td>
                                                            <td><?= date('d-m-Y H:i', strtotime($employee['employee_registered_date'] ?? date('Y-m-d H:i:s'))) ?></td>
                                                            <td>
                                                                <?php if (($employee['employee_status'] ?? '') == 'active'): ?>
                                                                    <div class="badge badge-success badge-shadow">Active</div>
                                                                <?php else: ?>
                                                                    <div class="badge badge-danger badge-shadow">Suspended</div>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <a href="<?= site_url('employee/profile/' . $employee['employee_id']) ?>" class="btn btn-icon btn-primary"
                                                                    data-toggle="tooltip" data-placement="bottom"
                                                                    title="View profile">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>

                                                                <a href="<?= site_url('employee/edit/' . $employee['employee_id']) ?>" class="btn btn-icon btn-info"
                                                                    data-toggle="tooltip" data-placement="bottom"
                                                                    title="Edit profile">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                
                                                                <?php if (($employee['employee_status'] ?? '') == 'active'): ?>
                                                                    <button class="btn btn-icon btn-danger suspendModal"
                                                                        data-toggle="tooltip" data-placement="bottom"
                                                                        title="Suspend"
                                                                        data-ids="<?= $employee['employee_id'] ?>"
                                                                        data-names="<?= esc(ucwords($employee['employee_first_name'].' '.$employee['employee_middle_name'])) ?>">
                                                                        <i class="fas fa-pause-circle"></i>
                                                                    </button>
                                                                <?php else: ?>
                                                                    <button class="btn btn-icon btn-warning reactivateModal"
                                                                        data-toggle="tooltip" data-placement="bottom"
                                                                        title="Reactivate"
                                                                        data-idr="<?= $employee['employee_id'] ?>"
                                                                        data-namer="<?= esc(ucwords($employee['employee_first_name'].' '.$employee['employee_middle_name'])) ?>"
                                                                        data-reasondate="<?= date('d-m-Y H:i', strtotime($employee['employee_suspended_date'] ?? date('Y-m-d H:i:s'))) ?>"
                                                                        data-reasonr="<?= esc($employee['employee_suspended_info'] ?? '') ?>">
                                                                        <i class="fas fa-redo"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td colspan="11" class="text-center">No employees found</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- Suspend Modal -->
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('employee') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title"><b class="text-danger">Suspend Employee</b> - <b id="employeesNames"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="employeesIds" name="employee_id">
                                        <textarea cols="30" rows="3" name="reason" class="form-control no-resize"
                                            required placeholder="Reason to suspend"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_employee">Suspend Employee</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reactivate Modal -->
                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('employee') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title"><b class="text-success">Reactivate Employee</b> - <b id="employeesNameReactivate"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="agenIdReactivate" name="employee_id">
                                        <textarea cols="30" rows="3" class="form-control no-resize"
                                            id="employeesSuspendReason" readonly></textarea><br>
                                        Suspended Date: <b id="employeesSuspendDate"></b>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_employee">Reactivate Employee</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
         <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
    <script>
        $(document).ready(function() {
            $('#table-3').DataTable();
            
            // Suspend modal
            $(document).on('click', '.suspendModal', function() {
                var employeeId = $(this).data('ids');
                var employeeName = $(this).data('names');
                $('#employeesIds').val(employeeId);
                $('#employeesNames').text(employeeName);
                $('#suspendModal').modal('show');
            });

            // Reactivate modal
            $(document).on('click', '.reactivateModal', function() {
                var employeeId = $(this).data('idr');
                var employeeName = $(this).data('namer');
                var suspendReason = $(this).data('reasonr');
                var suspendDate = $(this).data('reasondate');
                
                $('#agenIdReactivate').val(employeeId);
                $('#employeesNameReactivate').text(employeeName);
                $('#employeesSuspendReason').val(suspendReason);
                $('#employeesSuspendDate').text(suspendDate);
                $('#reactivateModal').modal('show');
            });
        });
    </script>
<?= $this->endSection() ?>