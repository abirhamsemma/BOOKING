<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - New Employee</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__)));?>
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.css">
    <link rel="stylesheet"
        href="<?php echo base_url() ?>assets/admin/assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <div class="main-wrapper main-wrapper-1">
            <div class="navbar-bg"></div>

            <!-- page header -->
            <?php require_once __ROOT__ . '/include/header.php';?>

            <?php require_once __ROOT__ . '/include/left_menu.php';?>

            <!-- Main Content -->
            <div class="main-content">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                          <?php if ($this->session->flashdata('success')) {?>
                              <div class="alert alert-success alert-dismissible show fade">
                                  <div class="alert-body">
                                      <button class="close" data-dismiss="alert">
                                          <span>×</span>
                                      </button>
                                      <b>Success</b>, <?php echo $this->session->flashdata('success'); ?>
                                  </div>
                              </div>
                              <?php } else if ($this->session->userdata('fail')) {?>
                              <div class="alert alert-danger alert-dismissible show fade">
                                  <div class="alert-body">
                                      <button class="close" data-dismiss="alert">
                                          <span>×</span>
                                      </button>
                                      <b>Failed</b>, <?php echo $this->session->flashdata('fail'); ?>
                                  </div>
                              </div>
                              <?php }?>
                            <div class="card">
                                <div class="card-header">
                                    <h4>Register New Employee</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row clearfix">
                                        <div class="card-body">
                                        <form id="wizard_with_validation" action="<?php echo base_url('employee/register') ?>" method="POST" enctype="multipart/form-data">
                                        <h3>Employee Information</h3>
                                        <fieldset>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label class="form-label">First name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_first_name" value="<?php echo set_value('employee_first_name') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                            <label class="form-label">Middle_name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_middle_name" value="<?php echo set_value('employee_middle_name') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Last_name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_last_name" value="<?php echo set_value('employee_last_name') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Mother Full Name(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_mother_full_name" value="<?php echo set_value('employee_mother_full_name') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Gender(<b style="color:red">*</b>)</label>
                                                <select class="form-control answer" name="employee_gender" required>
                                                    <option value="">Select Gender</option>   
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Phone number(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_phone_number" value="<?php echo set_value('employee_phone_number') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Email(<b style="color:red">*</b>)</label>
                                                <input type="text" class="form-control" name="employee_email" value="<?php echo set_value('employee_email') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Age(<b style="color:red">*</b>)</label>
                                                <input type="number" class="form-control" name="employee_age" value="<?php echo set_value('employee_age') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Branch(<b style="color:red">*</b>)</label>
                                                <select class="form-control answer" name="employee_branch_id" required>
                                                        <option value="">Select Employee Branch</option>   
                                                        <?php 
                                                            if(!empty($branches)) { 
                                                                foreach ($branches as $branch) { ?>
                                                                <option value="<?php echo $branch->branch_id ?>"><?php echo $branch->branch_name ?></option>   
                                                        <?php } } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Role(<b style="color:red">*</b>)</label>
                                                <select class="form-control answer" name="employee_role_id" required>
                                                        <option value="">Select Employee Role</option>   
                                                        <?php 
                                                            if(!empty($roles)) { 
                                                                foreach ($roles as $role) { ?>
                                                                <option value="<?php echo $role->role_id ?>"><?php echo $role->role_name ?></option>   
                                                        <?php } } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Salary Group(<b style="color:red">*</b>)</label>
                                                <select class="form-control answer" name="employee_salary_id" required>
                                                        <option value="">Select Employee Salary Group</option>   
                                                        <?php 
                                                            if(!empty($brands)) { 
                                                                foreach ($brands as $brand) { ?>
                                                                <option value="<?php echo $brand->setting_employee_brand_id ?>"><?php echo $brand->setting_employee_brand_name ?></option>   
                                                                <?php } } ?>
                                                        <option value="1">Mechanic Level 1</option>   
                                                        <option value="2">Mechanic Level 2</option>   
                                                        <option value="3">Accountant</option>   
                                                        <option value="4">Technician</option>   
                                                        <option value="5">Painter</option>   
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Employee Photo(<b style="color:red">*</b>)</label>
                                                <input type="file" class="form-control" name="employee_photo" value="<?php echo set_value('employee_photo') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Government Id photo Front(<b style="color:red">*</b>)</label>
                                                <input type="file" class="form-control" name="employee_government_id_photo_from" value="<?php echo set_value('employee_government_id_photo_from') ?>" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Government Id photo Back(<b style="color:red">*</b>)</label>
                                                <input type="file" class="form-control" name="employee_government_id_photo_back" value="<?php echo set_value('employee_government_id_photo_back') ?>" required>
                                            </div>
                                            
                                        </div>

                                        </fieldset>
                                        <h3>Education and Upload Information</h3>
                                        <fieldset>
                                            <div class="form-row">
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Higher Education certificate</label>
                                                    <input type="file" class="form-control" name="employee_higher_certificate" value="<?php echo set_value('employee_higher_certificate') ?>">
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">TVET certificate(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_tvet_certificate" value="<?php echo set_value('employee_tvet_certificate') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Grade 12 matric certificate</label>
                                                    <input type="file" class="form-control" name="employee_twelve_matric_certificate" value="<?php echo set_value('employee_twelve_matric_certificate') ?>">
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Preparatory certificate</label>
                                                    <input type="file" class="form-control" name="employee_preparatory_eleven_twelve_certificate" value="<?php echo set_value('employee_preparatory_eleven_twelve_certificate') ?>">
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Grade 10 matric certificate(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_ten_matric_certificate" value="<?php echo set_value('employee_ten_matric_certificate') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">High school certificate(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_highschool_nine_ten_certificate" value="<?php echo set_value('employee_highschool_nine_ten_certificate') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Grade 8 Ministry certificate(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_ministry_eight_certificate" value="<?php echo set_value('employee_ministry_eight_certificate') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Grade 8 certificate(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_eight_certificate" value="<?php echo set_value('employee_eight_certificate') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Work Agreement(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_agreement" value="<?php echo set_value('employee_agreement') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Surety Full Name(<b style="color:red">*</b>)</label>
                                                    <input type="text" class="form-control" name="employee_surety_full_name" value="<?php echo set_value('employee_surety_full_name') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Surety Document(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_surety_document" value="<?php echo set_value('employee_surety_document') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Surety Government Id photo Front(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_surety_govenment_id_photo_front" value="<?php echo set_value('employee_surety_govenment_id_photo_front') ?>" required>
                                                </div>
                                                <div class="form-group col-md-4">
                                                    <label class="form-label">Surety Government Id photo Back(<b style="color:red">*</b>)</label>
                                                    <input type="file" class="form-control" name="employee_surety_govenment_id_photo_back" value="<?php echo set_value('employee_surety_govenment_id_photo_back') ?>" required>
                                                </div>
                                            </div>
                                        </fieldset>
                                        </form>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?php require_once(__ROOT__.'/include/app_setting.php'); ?>
            </div>
            <!-- footer links -->
            <?php require_once __ROOT__ . '/include/footer.php';?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once __ROOT__ . '/include/asset_js.php';?>

    <script src="<?php echo base_url() ?>assets/admin/js/users/users.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/prism/prism.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js">
    </script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/cleave-js/dist/addons/cleave-phone.us.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/sweetalert/sweetalert.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/sweetalert.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-validation/dist/jquery.validate.min.js"></script>
    <!-- JS Libraies -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-steps/jquery.steps.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/form-wizard.js"></script>
    <!-- Template JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/scripts.js"></script>
    <!-- Custom JS File -->
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/custom.js"></script>
    <!-- custome page script for modals -->
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>