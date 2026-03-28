<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>Booking - profile<?= $this->endSection() ?>

<?= $this->section('page_title') ?>profile <?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>×</span>
                            </button>
                            <b>Success</b>, <?= session()->getFlashdata('success') ?>
                        </div>
                    </div>
                <?php elseif (session()->getFlashdata('fail')): ?>
                    <div class="alert alert-danger alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>×</span>
                            </button>
                            <b>Failed</b>, <?= session()->getFlashdata('fail') ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-lg-10"></div>
                    <div class="col-lg-2">
                        <a href="<?= site_url('users/edit_profile/' . $user['user_id']) ?>" class="btn btn-primary">Edit Profile</a>
                    </div>
                </div>
                
                <section class="section">
                    <div class="section-body">
                        <div class="row mt-sm-4">
                            <div class="col-12 col-md-12 col-lg-1"></div>
                            <div class="col-12 col-md-12 col-lg-10">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Personal Info</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="py-10">
                                            <p class="clearfix">
                                                <span class="float-left">Full name</span>
                                                <span class="float-right text-muted">
                                                    <?= ucwords($user['user_first_name'] . ' ' . $user['user_middle_name'] . ' ' . $user['user_last_name']) ?>
                                                </span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Phone</span>
                                                <span class="float-right text-muted"><?= $user['user_phone'] ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Email</span>
                                                <span class="float-right text-muted"><?= $user['user_email'] ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Username</span>
                                                <span class="float-right text-muted"><?= $user['user_username'] ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">User Role</span>
                                                <span class="float-right text-muted"><?= $user['role_name'] ?? 'N/A' ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Branch</span>
                                                <span class="float-right text-muted"><?= $user['branch_name'] ?? 'N/A' ?></span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">Registered date</span>
                                                <span class="float-right text-muted">
                                                    <?= date('d-m-Y', strtotime($user['user_registered_date'])) ?>
                                                </span>
                                            </p>
                                            <p class="clearfix">
                                                <span class="float-left">User Status</span>
                                                <?php if ($user['user_status'] == 'active'): ?>
                                                    <span class="badge badge-success badge-shadow float-right">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger badge-shadow float-right">Suspended</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<?= $this->endSection() ?>