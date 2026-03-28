<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - user<?= $this->endSection() ?>

<?= $this->section('page_title') ?> users<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
               
<section class="section">
                    <div class="row">
                        <div class="col-12">
                            <!-- ALERTS SECTION - ADDED AT THE TOP -->
                            <div class="alert-container">
                                <?php if (session()->getFlashdata('success')): ?>
                                    <div class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-check-circle fa-lg me-3"></i>
                                                <div>
                                                    <h5 class="alert-title">Success!</h5>
                                                    <?= session()->getFlashdata('success') ?>
                                                </div>
                                            </div>
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                        </div>
                                    </div>
                                <?php elseif (session()->getFlashdata('fail')): ?>
                                    <div class="alert alert-danger alert-dismissible show fade">
                                        <div class="alert-body">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
                                                <div>
                                                    <h5 class="alert-title">Failed!</h5>
                                                    <?= session()->getFlashdata('fail') ?>
                                                </div>
                                            </div>
                                            <button class="close" data-dismiss="alert">
                                                <span>×</span>
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h4>Users</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newAgentLevel">
                                            <i class="fas fa-plus"></i> New User
                                        </button>
                                    </div>
                                </div>

                                <!-- Search and Filter Section -->
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="searchInput" placeholder="Search users...">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-primary" type="button" onclick="searchUsers()">
                                                            <i class="fas fa-search"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <select class="form-control" id="statusFilter" onchange="filterUsers()">
                                                    <option value="">All Status</option>
                                                    <option value="active">Active</option>
                                                    <option value="suspended">Suspended</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <select class="form-control" id="roleFilter" onchange="filterUsers()">
                                                    <option value="">All Roles</option>
                                                    <?php if (!empty($roles)): ?>
                                                        <?php foreach ($roles as $role): ?>
                                                            <option value="<?= esc($role['role_name']) ?>"><?= esc($role['role_name']) ?></option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <button class="btn btn-outline-secondary btn-block" onclick="clearFilters()">
                                                    <i class="fas fa-times"></i> Clear Filters
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-12">
                                            <div id="filterResults" class="text-muted"></div>
                                        </div>
                                    </div>

                                <div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped" id="userTable">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Company ID</th>
                    <th>Branch</th>
                    <th>Created Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php $count = 0; ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= ++$count ?></td>
                            <td><?= esc(($user['user_first_name'] ?? '') . ' ' . ($user['user_middle_name'] ?? '') . ' ' . ($user['user_last_name'] ?? '')) ?></td>
                            <td><?= esc($user['user_phone'] ?? 'N/A') ?></td>
                            <td><?= esc($user['user_username'] ?? 'N/A') ?></td>
                            <td><?= esc($user['role_name'] ?? 'Unknown') ?></td>
                            <td><?= esc($user['user_company_id_no'] ?? 'N/A') ?></td>
                            <td><?= esc($user['branch_name'] ?? 'Unknown') ?></td>
                            <td>
                                <?php if (!empty($user['user_registered_date'])): ?>
                                    <?= date('d-m-Y, H:i', strtotime($user['user_registered_date'])) ?>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (($user['user_status'] ?? 'active') == 'active'): ?>
                                    <div class="badge badge-success badge-shadow">Active</div>
                                <?php else: ?>
                                    <div class="badge badge-danger badge-shadow">Suspended</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-icon btn-info editModal" data-toggle="tooltip" data-placement="bottom" data-original-title="Edit" 
                                            data-ide="<?= esc($user['user_id'] ?? '') ?>"
                                            data-firstname="<?= esc($user['user_first_name'] ?? '') ?>"
                                            data-middlename="<?= esc($user['user_middle_name'] ?? '') ?>"
                                            data-lastname="<?= esc($user['user_last_name'] ?? '') ?>"
                                            data-username="<?= esc($user['user_username'] ?? '') ?>"
                                            data-userphone="<?= esc($user['user_phone'] ?? '') ?>"
                                            data-usercompanyid="<?= esc($user['user_company_id_no'] ?? '') ?>"
                                            data-useremail="<?= esc($user['user_email'] ?? '') ?>"
                                            data-userrole="<?= esc($user['user_role_id'] ?? '') ?>"
                                            data-userbranch="<?= esc($user['user_branch_id'] ?? '') ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if (($user['user_status'] ?? 'active') == 'active'): ?>
                                        <button class="btn btn-icon btn-danger suspendModal" data-toggle="tooltip" data-placement="bottom" data-original-title="Suspend" 
                                                data-ids="<?= esc($user['user_id'] ?? '') ?>"
                                                data-names="<?= esc(($user['user_first_name'] ?? '') . ' ' . ($user['user_middle_name'] ?? '')) ?>">
                                            <i class="fas fa-pause-circle"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-icon btn-warning reactivateModal" data-toggle="tooltip" data-placement="bottom" data-original-title="Reactivate" 
                                                data-idr="<?= esc($user['user_id'] ?? '') ?>"
                                                data-namer="<?= esc(($user['user_first_name'] ?? '') . ' ' . ($user['user_middle_name'] ?? '')) ?>"
                                                data-reasonr="<?= esc($user['user_suspend_reason'] ?? '') ?>">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-icon btn-dark changePasswordModal" data-toggle="tooltip" data-placement="bottom" data-original-title="Change Password" 
                                            data-idc="<?= esc($user['user_id'] ?? '') ?>"
                                            data-namec="<?= esc(($user['user_first_name'] ?? '') . ' ' . ($user['user_middle_name'] ?? '')) ?>">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" class="text-center">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

                                    <!-- Pagination -->
                                    <div class="row mt-3">
                                        <div class="col-sm-12 col-md-5">
                                            <div class="dataTables_info" id="userTableInfo" role="status" aria-live="polite">
                                                Showing <?= count($users) ?> entries
                                            </div>
                                        </div>
                                        <div class="col-sm-12 col-md-7">
                                            <div class="float-right">
                                                <nav>
                                                    <ul class="pagination">
                                                        <li class="page-item disabled">
                                                            <a class="page-link" href="#" aria-label="Previous">
                                                                <span aria-hidden="true">«</span>
                                                                <span class="sr-only">Previous</span>
                                                            </a>
                                                        </li>
                                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                                        <li class="page-item">
                                                            <a class="page-link" href="#" aria-label="Next">
                                                                <span aria-hidden="true">»</span>
                                                                <span class="sr-only">Next</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- MODALS -->
                <!-- New User Modal -->
                <div class="modal fade" id="newAgentLevel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('users/create_user') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">New User</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>First Name *</label>
                                            <input type="text" class="form-control" name="first_name" id="first_name" placeholder="First Name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Middle Name *</label>
                                            <input type="text" class="form-control" name="middle_name" placeholder="Middle Name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Last Name *</label>
                                            <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Email</label>
                                            <input type="email" class="form-control" name="email" placeholder="Email">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Phone *</label>
                                            <input type="text" class="form-control" name="phone" placeholder="Phone" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Role *</label>
                                            <select name="role" class="form-control" required>
                                                <option value="">Select role</option>
                                                <?php if (!empty($roles)): ?>
                                                    <?php foreach ($roles as $role): ?>
                                                        <option value="<?= esc($role['role_id']) ?>"><?= esc($role['role_name']) ?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Company ID number</label>
                                            <input type="text" name="user_company_id_no" class="form-control" placeholder="Company ID Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>User Branch *</label>
                                            <select name="user_branch_id" class="form-control" required>
                                                <option value="">Select User Branch</option>
                                                <?php if (!empty($branches)): ?>
                                                    <?php foreach ($branches as $branch): ?>
                                                        <option value="<?= esc($branch['branch_id']) ?>"><?= esc($branch['branch_name']) ?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Username *</label>
                                            <input type="text" class="form-control" name="username" id="username" placeholder="Username" readonly required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Password *</label>
                                            <input type="text" name="password" class="form-control" value="<?= esc($rand_pass ?? 'default123') ?>" readonly required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary">Register User</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit User Modal -->
                <div class="modal fade" id="editUserModalUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('users/update_user') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Edit User</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>First Name *</label>
                                            <input type="hidden" id="ide" class="form-control" name="user_id">
                                            <input type="text" id="firstNameUser" class="form-control" name="first_name" placeholder="First Name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Middle Name *</label>
                                            <input type="text" id="middleNameUser" class="form-control" name="middle_name" placeholder="Middle Name" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Last Name *</label>
                                            <input type="text" id="lastNameUser" class="form-control" name="last_name" placeholder="Last Name" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>Email</label>
                                            <input type="email" id="userEmailUser" class="form-control" name="email" placeholder="Email">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Phone *</label>
                                            <input type="text" id="userPhoneUser" class="form-control" name="phone" placeholder="Phone" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Role *</label>
                                            <select name="role" class="form-control" id="selectedRole" required>
                                                <option value="">Select Role</option>
                                                <?php if (!empty($roles)): ?>
                                                    <?php foreach ($roles as $role): ?>
                                                        <option value="<?= esc($role['role_id']) ?>"><?= esc($role['role_name']) ?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label>User Branch *</label>
                                            <select name="user_branch_id" class="form-control" id="selectedBranch" required>
                                                <option value="">Select Branch</option>
                                                <?php if (!empty($branches)): ?>
                                                    <?php foreach ($branches as $branch): ?>
                                                        <option value="<?= esc($branch['branch_id']) ?>"><?= esc($branch['branch_name']) ?></option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Company ID number</label>
                                            <input type="text" id="userIdNumber" name="user_company_id_no" class="form-control" placeholder="Company ID Number">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Username</label>
                                            <input type="text" id="userNameUser" class="form-control" placeholder="Username" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary">Update User</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Suspend User Modal -->
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('users/suspend_user') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Suspend user</b> - <b id="userNames"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="userIds" name="user_id">
                                        <label>Reason for Suspension *</label>
                                        <textarea cols="30" rows="3" name="reason" class="form-control no-resize" required placeholder="Enter reason for suspension"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-danger">Suspend User</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reactivate User Modal -->
                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('users/reactivate_user') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate user</b> - <b id="userNameReactivate"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="agenIdReactivate" name="user_id">
                                        <label>Previous Suspension Reason</label>
                                        <textarea cols="30" rows="3" class="form-control no-resize" id="userSuspendReason" readonly></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-warning">Reactivate User</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Change Password Modal -->
                <div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?= site_url('users/change_user_password') ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Reset password</b> - <b id="userPassName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" id="userPassResetId" name="user_id">
                                        <label>New Password *</label>
                                        <input type="text" class="form-control" name="password" value="<?= esc($rand_pass ?? 'default123') ?>" readonly required>
                                        <small class="form-text text-muted">This will be the user's new password</small>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary">Reset Password</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

         <?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Search and Filter functionality
    function searchUsers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#userTable tbody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        updateFilterResults(visibleCount);
    }

    function filterUsers() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
        
        const rows = document.querySelectorAll('#userTable tbody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const cells = row.getElementsByTagName('td');
            const rowText = row.textContent.toLowerCase();
            const statusCell = cells[8].textContent.toLowerCase(); // Status column
            const roleCell = cells[4].textContent.toLowerCase();   // Role column
            
            // Check all filters
            const matchesSearch = searchTerm === '' || rowText.includes(searchTerm);
            const matchesStatus = statusFilter === '' || statusCell.includes(statusFilter);
            const matchesRole = roleFilter === '' || roleCell.includes(roleFilter);
            
            if (matchesSearch && matchesStatus && matchesRole) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        updateFilterResults(visibleCount);
    }

    function clearFilters() {
        document.getElementById('searchInput').value = '';
        document.getElementById('statusFilter').value = '';
        document.getElementById('roleFilter').value = '';
        
        // Show all rows
        const rows = document.querySelectorAll('#userTable tbody tr');
        rows.forEach(row => {
            row.style.display = '';
        });
        
        updateFilterResults(rows.length);
    }

    function updateFilterResults(count) {
        const total = document.querySelectorAll('#userTable tbody tr').length;
        document.getElementById('filterResults').textContent = `Showing ${count} of ${total} users`;
        document.getElementById('userTableInfo').textContent = `Showing ${count} entries`;
    }

    // Auto-hide alerts after 5 seconds
    $(document).ready(function() {
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        }, 5000);

        // Manual dismiss
        $('.alert .close').click(function() {
            $(this).closest('.alert').fadeOut('slow', function() {
                $(this).remove();
            });
        });

        // Initialize search and filter
        const totalUsers = document.querySelectorAll('#userTable tbody tr').length;
        updateFilterResults(totalUsers);
        
        document.getElementById('searchInput').addEventListener('keyup', searchUsers);
    });
</script>

<?= $this->endSection() ?>
