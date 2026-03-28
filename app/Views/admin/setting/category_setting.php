<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Category</title>
    <?php define('__ROOT__', dirname(dirname(__FILE__)));?>
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/prism/prism.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/bundles/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/css/register.css" rel="stylesheet" type="text/css" />
    <?php require_once __ROOT__ . '/include/asset_link.php';?>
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
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard') ?>">Home</a></li>
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('setting') ?>">Settings</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Category</li>
                                </ol>
                            </nav>
                            <div class="card-body">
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
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4>Help Text</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                    <label for="inputPassword5">Password</label>
                                    <input type="password" id="inputPassword5" class="form-control"
                                        aria-describedby="passwordHelpBlock">
                                    <small id="passwordHelpBlock" class="form-text text-muted">
                                        Your password must be 8-20 characters long, contain letters and numbers, and must not contain
                                        spaces, special characters, or emoji.
                                    </small>
                                    </div>
                                    <div class="form-inline">
                                    <div class="form-group">
                                        <label for="inputPassword6">Password</label>
                                        <input type="password" id="inputPassword6" class="form-control mx-sm-3"
                                        aria-describedby="passwordHelpInline">
                                        <small id="passwordHelpInline" class="text-muted">
                                        Must be 8-20 characters long.
                                        </small>
                                    </div>
                                    </div>
                                </div>
                                </div>
                        </div>
                    </div>
                </section>
                <div class="modal fade" id="suspendModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('category_setting') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Category</b> - <b
                                            id="sCategoryName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sCategoryId" name="category_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_category">Inactive
                                        Category</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="reactivateModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('category_setting') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Category</b> - <b
                                            id="rCategoryName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rCategoryId" name="category_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_category">Reactivate
                                        Category</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('category_setting') ?>" method="POST" >
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Category</b> - <b
                                            id="dCategoryName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dCategoryId" name="category_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_category">Delete
                                        Category</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newCategory" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('category_setting') ?>" method="POST"  enctype="multipart/form-data">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>New Category</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-3"></diV>
                                        <div class="form-group col-md-6">
                                            <center>
                                                <label>Category Photo (<b style="color:red">*</b>)</label>
                                                <div class="image-upload">
                                                    <img id="newImage" style="width:40%; margin-top:5px;" src="<?php echo base_url() ?>assets/admin/bundles/img/user.jpg" alt="image" class="img-responsive" data-rotate="90" />
                                                    <br>
                                                    <br>
                                                    <label for="driver-file" class="btn btn-outline-info m-btn m-btn--icon m-btn--outline-2x m-btn--pill">
                                                        <i class="fa flaticon-download"></i><i class="icon-upload text-center"> Upload &nbsp;&nbsp;</i></label>
                                                    <input type="file" id="driver-file" name="new_image" accept="image/*" onchange="showNewImage(this)" class="form-control" required/>
                                                </div>
                                            </center>
                                        </div>
                                        <div class="form-group col-md-3"></diV>
                                        <div class="form-group col-md-6">
                                            <label>Category Name(<b style="color:red">*</b>)</label>
                                            <input class="form-control" type="text" placeholder="Category name" name="category_name" required>
                                        </div>
                                        <!-- <div class="form-group col-md-6"> -->
                                        <div class="form-group col-md-6">
                                            <label>Courses(<b style="color:red">*</b>)</label>
                                            <select class="form-control select2" name="category_courses[]" multiple="" style="width:100%, text-color:#646A70" required>
                                                <?php foreach ($courses as $course) { ?>
                                                <option value="<?php echo $course->course_id ?>"><?php echo $course->course_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <!-- </div> -->
                                        <div class="form-group col-md-6">
                                            <label>Category Price(<b style="color:red">*</b>)</label>
                                            <input class="form-control" type="text" placeholder="Category price" name="category_price" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Category Duration (Days)(<b style="color:red">*</b>)</label>
                                            <input class="form-control" type="text" placeholder="category courses" name="category_duration_days" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_category">Register
                                    Category</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('category_setting') ?>" method="POST"  enctype="multipart/form-data">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel">Edit Category</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                <div class="form-row">
                                        <div class="form-group col-md-3"></diV>
                                        <div class="form-group col-md-6">
                                            <center>
                                                <label>Category Photo</label>
                                                <div class="image-upload">
                                                    <img id="editImage" style="width:40%; margin-top:5px;" alt="image" class="img-responsive eCategoryImage" data-rotate="90" />
                                                    <br>
                                                    <br>
                                                    <label for="edit-image" class="btn btn-outline-info m-btn m-btn--icon m-btn--outline-2x m-btn--pill">
                                                        <i class="fa flaticon-download"></i><i class="icon-upload text-center"> Upload &nbsp;&nbsp;</i></label>
                                                    <input type="file" id="edit-image" name="new_image" accept="image/*" onchange="showEditImage(this)" class="form-control" />
                                                </div>
                                            </center>
                                        </div>
                                        <div class="form-group col-md-3"></diV>
                                        <div class="form-group col-md-6">
                                            <label>Category Name</label>
                                            <input type="hidden" id="eCategoryId" name="category_id">
                                            <input class="form-control" id="eCategoryNameVal" type="text" placeholder="Category name" name="category_name" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Courses(<b style="color:red">*</b>)</label>
                                            <select id="editCourse" class="form-control select2" name="category_courses[]" multiple="" style="width:100%, text-color:#646A70" required>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Category Price</label>
                                            <input class="form-control" id="eCategoryPrice" type="text" placeholder="Category price" name="category_price" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Category Duration (Days)</label>
                                            <input class="form-control" id="eCategoryDays" type="text" placeholder="category courses" name="category_duration_days" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_category">Edit
                                        Category</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php require_once __ROOT__ . '/include/app_setting.php';?>
            </div>
            <!-- footer links -->
            <?php require_once __ROOT__ . '/include/footer.php';?>

        </div>
    </div>

    <!-- scripts customized as one -->
    <?php require_once __ROOT__ . '/include/asset_js.php';?>
    <script src="<?php echo base_url() ?>assets/admin/js/settings/categories.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
	<script src="<?php echo base_url() ?>assets/admin/js/register.js" type="text/javascript"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>


</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>