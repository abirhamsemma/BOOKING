<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Course Material</title>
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
                                    <li class="breadcrumb-item active" aria-current="page">Course Material</li>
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
                                    <h4>Course Material</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newMaterial">New Course Material</button>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        #
                                                    </th>
                                                    <th>Course</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>File</th>
                                                    <th>File Type</th>
                                                    <th>Language</th>
                                                    <th>Status</th>
                                                    <th width="35%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if (!empty($course_materials)) {
                                                        $count = 0;
                                                        foreach ($course_materials as $course_material) {?>
                                                <tr>
                                                    <td><?php echo ++$count; ?></td>
                                                    <td><?php echo $course_material['material_course_name'] ?>  </td>
                                                    <td><?php echo ucwords($course_material['material_title']) ?>  </td>
                                                    <td><?php echo ucwords($course_material['material_description']) ?>  </td>
                                                    <td><center>
                                                        <?php if ($course_material['material_type'] == 'image') { ?>
                                                            <a href="<?php echo $course_material['material'] ?>" target="_blank">
                                                                <figure class="avatar mr-2 avatar-xl">
                                                                    <img src="<?php echo $course_material['material']?>" alt="...">
                                                                </figure>
                                                            </a>
                                                        <?php } else if ($course_material['material_type'] == 'video') { ?>
                                                            <video width="150vh" height="150vh" controls>
                                                                <source src="<?php echo $course_material['material'] ?>" type="video/mp4">
                                                                <source src="<?php echo $course_material['material'] ?>" type="video/ogg">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        <?php } else if ($course_material['material_type'] == 'document') { ?>
                                                            <a href="<?php echo $course_material['material'] ?>" target="_blank">
                                                                <figure class="avatar mr-2 avatar-xl">
                                                                    <img src="<?php echo base_url() ?>assets/front/images/doc.png" alt="...">
                                                                </figure>
                                                            </a>
                                                        <?php } ?></center>
                                                    </td>
                                                    <td><?php echo ucwords($course_material['material_type']) ?>  </td>
                                                    <td><?php echo str_replace(',',', ' ,$course_material['active_languages_name']) ?>  </td>
                                                    <td>
                                                        <?php if ($course_material['material_status'] == 'active') {?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else {?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php }?>
                                                    </td>
                                                    <td>
                                                        <?php if ($course_material['material_status'] == 'active') {?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?php echo $course_material['material_id']; ?>"
                                                            data-etitle="<?php echo $course_material['material_title']; ?>"
                                                            data-edescriprion="<?php echo $course_material['material_course_name']; ?>"
                                                            data-ecourseid="<?php echo $course_material['material_course_id']; ?>"
                                                            data-ematerial="<?php echo $course_material['material']; ?>"
                                                            data-elanguageid="<?php echo $course_material['active_languages_id']; ?>"
                                                            data-elanguagename="<?php echo $course_material['active_languages_name']; ?>"
                                                            data-elanguageactiveid="<?php echo $course_material['active_languages_id']; ?>"
                                                            data-elanguageactivename="<?php echo $course_material['active_languages_name']; ?>"
                                                            data-elanguageinactiveid="<?php echo $course_material['inactive_languages_id']; ?>"
                                                            data-elanguageinactivename="<?php echo $course_material['inactive_languages_name']; ?>"
                                                            >
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $course_material['material_id']; ?>"
                                                            data-sname="<?php echo $course_material['material_title']; ?>"
                                                            >
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php } else {?>
                                                          <button class="btn disabled btn-info"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Unable to Edit, Reactivate First" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $course_material['material_id']; ?>"
                                                            data-sname="<?php echo $course_material['material_title']; ?>"
                                                            >
                                                          <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate" role="button" type="button"
                                                            style="color: white"
                                                            data-rid="<?php echo $course_material['material_id']; ?>"
                                                            data-rname="<?php echo ucwords($course_material['material_title']); ?>"
                                                            >
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php }?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?php echo $course_material['material_id']; ?>"
                                                            data-dname="<?php echo $course_material['material_title']; ?>">
                                                            <i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <?php }
}?>
                                            </tbody>
                                        </table>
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
                            <form action="<?php echo base_url('admin_course_material') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Course Material</b> - <b
                                            id="sMaterialName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sMaterialId" name="material_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_course_material">Inactive
                                    Course Material</button>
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
                            <form action="<?php echo base_url('admin_course_material') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Course Material</b> - <b
                                            id="rMaterialName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rMaterialId" name="material_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_course_material">Reactivate
                                    Course Material</button>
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
                            <form action="<?php echo base_url('admin_course_material') ?>" method="POST" >
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Course Material</b> - <b
                                            id="dMaterialName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dMaterialId" name="material_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_course_material">Delete
                                    Material</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newMaterial" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <form action="<?php echo base_url('admin_course_material') ?>" method="post"  enctype="multipart/form-data">
                        <div class="modal-content">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>New Course Material</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Course Material(<b style="color:red">*</b>)</label>
                                            <input type="file" class="form-control" name="course_material" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Course Material Title(<b style="color:red">*</b>)</label>
                                            <input type="text" class="form-control" name="material_title" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Course(<b style="color:red">*</b>)</label>
                                            <select class="form-control" name="material_course_id" required>
                                                <option value="">Select Course</option> 
                                                <?php foreach ($courses as $course) { ?>
                                                    <option value="<?php echo $course->course_id ?>"><?php echo $course->course_name ?></option>;    
                                                    <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label>Language(<b style="color:red">*</b>)</label>
                                            <select class="form-control select2" name="material_languages[]" multiple="" style="width:100%, text-color:#646A70" required>
                                                <?php foreach ($languages as $language) { ?>
                                                <option value="<?php echo $language->language_id ?>"><?php echo $language->language_name ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Course Material Description</label>
                                            <textarea class="form-control" name="material_description" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_course_material">Register
                                    Course Material</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal fade" id="editModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <form action="<?php echo base_url('admin_course_material') ?>" method="post"  enctype="multipart/form-data">
                        <div class="modal-content">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>Edit Course Material</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label>Course Material</label>
                                            <input type="file" class="form-control" name="course_material" id="eMaterial">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Course Material Title(<b style="color:red">*</b>)</label>
                                            <input type="text" class="form-control" name="material_title" id="eMaterialTitle" required>
                                            <input type="hidden" id="eMaterialId" name="material_id">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Course(<b style="color:red">*</b>)</label>
                                            <select class="form-control" name="material_course_id" id="eMaterialCourseId" required>  
                                                <?php foreach ($courses as $course) { ?>
                                                    <option value="<?php echo $course->course_id ?>"><?php echo $course->course_name ?></option>;    
                                                    <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label>Language(<b style="color:red">*</b>)</label>
                                            <select class="form-control select2" name="material_languages[]" multiple="" style="width:100%, text-color:#646A70" id="editLanguage" required>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Course Material Description</label>
                                            <textarea class="form-control" name="material_description" id="eMaterialDescription" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_course_material">Edit
                                    Course Material</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </form>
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
    <script src="<?php echo base_url() ?>assets/admin/js/courseMaterial.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
	<script src="<?php echo base_url() ?>assets/admin/js/register.js" type="text/javascript"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
</body>


</html>