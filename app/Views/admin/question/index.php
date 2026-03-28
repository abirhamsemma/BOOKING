<!DOCTYPE html>
<html lang="en">


<!-- index.html  21 Nov 2019 03:44:50 GMT -->

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Booking - Question Bank</title>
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
                                    <li class="breadcrumb-item active" aria-current="page">Question Bank</li>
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
                                    <h4>Question</h4>
                                    <div class="card-header-action">
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#importQuestion">Import Question (CSV)</button>
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#newQuestion">New Question</button>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="table-1" translate="no">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">
                                                        #
                                                    </th>
                                                    <th width="30%">Question</th>
                                                    <th>Question <br>Image</th>
                                                    <th width="10%">Chooses</th>
                                                    <th>Answer</th>
                                                    <th>Language</th>
                                                    <th>Course</th>
                                                    <th>Status</th>
                                                    <th width="25%">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    if (!empty($questions)) {
                                                        $count = 0;
                                                        foreach ($questions as $question) {?>
                                                <tr>
                                                    <td><?php echo ++$count; ?></td>
                                                    <td><?php echo $question['question'] ?>  </td>
                                                    <td>
                                                        <?php if ($question['question_image']) { ?>
                                                            <figure class="avatar mr-2 avatar-xl">
                                                                <img src="<?php echo $question['question_image']?>" alt="...">
                                                            </figure>
                                                        <?php } else { ?>
                                                            -
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        1.&nbsp;<?php echo $question['question_choose_one'] ?>
                                                        2.&nbsp;<?php echo $question['question_choose_two'] ?>
                                                        <?php if(!empty($question['question_choose_three'])) { ?>
                                                        3.&nbsp;<?php echo $question['question_choose_three'] ?>
                                                        <?php } ?>
                                                        <?php if(!empty($question['question_choose_four'])) { ?>
                                                        4.&nbsp;<?php echo $question['question_choose_four'] ?>
                                                        <?php } ?>
                                                        <?php if(!empty($question['question_choose_five'])) { ?>
                                                        5.&nbsp;<?php echo $question['question_choose_five'] ?>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $question['question_answer'].'. '.$question['question_answer_name'] ?></td>
                                                    <td><?php echo $question['language_name'] ?>  </td>
                                                    <td><?php echo $question['course_name'] ?>  </td>
                                                    <td>
                                                        <?php if ($question['question_status'] == 'active') {?>
                                                        <div class="badge badge-success badge-shadow">Active</div>
                                                        <?php } else {?>
                                                        <div class="badge badge-warning badge-shadow">Suspended</div>
                                                        <?php }?>
                                                    </td>
                                                    <td>
                                                        <?php if ($question['question_status'] == 'active') {?>
                                                          <button class="btn btn-icon btn-info editModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Edit" role="button" type="button"
                                                            style="color: white"
                                                            data-eid="<?php echo $question['question_id']; ?>"
                                                            data-equestion="<?php echo $question['question']; ?>"
                                                            data-echooseone = "<?php echo $question['question_choose_one'] ?>"
                                                            data-echoosetwo = "<?php echo $question['question_choose_two'] ?>"
                                                            data-echoosethree = "<?php echo $question['question_choose_three'] ?>"
                                                            data-echoosefour = "<?php echo $question['question_choose_four'] ?>"
                                                            data-echoosefive = "<?php echo $question['question_choose_five'] ?>"
                                                            data-ecourseid = "<?php echo $question['question_course_id'] ?>"
                                                            data-elanguageid = "<?php echo $question['question_language_id'] ?>"
                                                            data-eanswer = "<?php echo $question['question_answer'] ?>"
                                                            data-eanswername = "<?php echo $question['question_answer_name'] ?>"
                                                            data-equestionimage = "<?php echo $question['question_image'] ?>"
                                                            data-ecoursename = "<?php echo $question['course_name'] ?>"
                                                            data-elanguagename = "<?php echo $question['language_name'] ?>"
                                                            data-eallcoursename = "<?php echo $question['all_course_name'] ?>"
                                                            data-eallcourseid = "<?php echo $question['all_course_id'] ?>"
                                                            data-ealllanguagename = "<?php echo $question['all_language_name'] ?>"
                                                            data-ealllanguageid = "<?php echo $question['all_language_id'] ?>"
                                                            data-baseurlimage = "<?php echo $question['base_url_image'] ?>"
                                                            >
                                                            <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning suspendModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-sid="<?php echo $question['question_id']; ?>"
                                                            data-sname="<?php echo $question['question']; ?>">
                                                            <i class="fas fa-pause-circle"></i></button>
                                                        <?php } else {?>
                                                          <button class="btn disabled btn-info"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Unable to Edit, Reactivate First" role="button" type="button"
                                                            style="color: white">
                                                          <i class="fas fa-edit"></i></button>
                                                        <button class="btn btn-icon btn-warning reactivateModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Reactivate" role="button" type="button"
                                                            style="color: white"
                                                            data-rid="<?php echo $question['question_id']; ?>"
                                                            data-rname="<?php echo ucwords($question['question']); ?>">
                                                            <i class="fas fa-redo"></i></button>
                                                        <?php }?>
                                                        <button class="btn btn-icon btn-danger deleteModal"
                                                            data-toggle="tooltip" data-placement="bottom"
                                                            data-original-title="Suspend" role="button" type="button"
                                                            style="color: white"
                                                            data-did="<?php echo $question['question_id']; ?>"
                                                            data-dname="<?php echo $question['question']; ?>">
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
                            <form action="<?php echo base_url('admin_questions') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"><b class="text-warning">Suspend Question</b> - <b
                                            id="sQuestionName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                      <input type="hidden" id="sQuestionId" name="question_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="suspend_question">Inactive
                                    Question</button>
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
                            <form action="<?php echo base_url('admin_questions') ?>" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-success">Reactivate Question</b> - <b
                                            id="rQuestionName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="rQuestionId" name="question_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="reactivate_question">Reactivate
                                    Question</button>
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
                            <form action="<?php echo base_url('admin_questions') ?>" method="POST" >
                                <div class="modal-header">
                                    <h5 class="modal-title danger" id="exampleModalLabel"><b class="text-danger">Delete Question</b> - <b
                                            id="dQuestionName"></b></h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" id="dQuestionId" name="question_id">
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="delete_question">Delete
                                    Question</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="newQuestion" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('admin_questions') ?>" method="POST"  enctype="multipart/form-data">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>New Question</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <center>
                                                <label>Question Image </label>
                                                <div class="image-upload">
                                                    <img id="newImage" style="width:40%; margin-top:5px;" src="<?php echo base_url() ?>assets/admin/bundles/img/add_image.png" alt="image" class="img-responsive" data-rotate="90" />
                                                    <br>
                                                    <br>
                                                    <label for="driver-file" class="btn btn-sm btn-outline-info m-btn m-btn--icon m-btn--outline-2x m-btn--pill">
                                                        <i class="fa fa-upload"></i><i class="icon-upload text-center"> Upload &nbsp;&nbsp;</i></label>
                                                    <input type="file" id="driver-file" name="new_image" accept="image/*" onchange="showNewImage(this)" class="form-control"/>
                                                </div>
                                            </center>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label>Course</label>
                                                    <select class="form-control" name="question_course_id" required>
                                                        <option value="">Select question course</option>    
                                                        <?php foreach ($courses as $course) { ?>
                                                            <option value="<?php echo $course->course_id ?>"><?php echo $course->course_name ?></option>;    
                                                            <?php } ?>
                                                        </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                        <label>Language</label>
                                                        <select class="form-control" name="question_language_id" required>
                                                            <option value="">Select question language</option>    
                                                            <?php foreach ($languages as $language) { ?>
                                                            <option value=<?php echo $language->language_id ?>><?php echo $language->language_name ?></option>;    
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Question</label>
                                                    <textarea class="form-control" name="question" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 1</label>
                                            <input type="text" class="form-control" id="c1" name="question_choose_one" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 2</label>
                                            <input type="text" class="form-control" id="c2" name="question_choose_two" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 3</label>
                                            <input type="text" class="form-control" id="c3" name="question_choose_three">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 4</label>
                                            <input type="text" class="form-control" id="c4" name="question_choose_four">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 5</label>
                                            <input type="text" class="form-control" id="c5" name="question_choose_five">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Answer</label>
                                            <select class="form-control answer" name="question_answer" id="qAnswer" required>
                                                <option value="">Select question answer</option>    
                                                <option value="1">Choose 1</option>
                                                <option value="2">Choose 2</option>
                                                <option value="3">Choose 3</option>
                                                <option value="4">Choose 4</option>
                                                <option value="5">Choose 5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="new_question">Register
                                    Question</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="importQuestion" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form action="<?php echo base_url('csv_import') ?>" method="POST"  enctype="multipart/form-data">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>Import Question</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="form-group col-md-12">
                                                    <h6>Before importing please read this rules:</h6>
                                                    <!-- <hr> -->
                                                    <label><u>1. CSV Format</u></label><br>
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th style="border: 1px solid black;" scope="col">question</th>
                                                                <th style="border: 1px solid black;" scope="col">choose_one</th>
                                                                <th style="border: 1px solid black;" scope="col">choose_two</th>
                                                                <th style="border: 1px solid black;" scope="col">choose_three</th>
                                                                <th style="border: 1px solid black;" scope="col">choose_four</th>
                                                                <th style="border: 1px solid black;" scope="col">choose_five</th>
                                                                <!-- <th style="border: 1px solid black;" scope="col">image</th> -->
                                                                <th style="border: 1px solid black;" scope="col">course</th>
                                                                <th style="border: 1px solid black;" scope="col">language</th>
                                                                <th style="border: 1px solid black;" scope="col">answer</th>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                    <label><u>2. CSV description for language and course</u></label><br>
                                                    <b>1. language:</b>
                                                    <?php 
                                                        if(!empty($languages)) {
                                                        $count = 0;
                                                        foreach ($languages as $language) { ?>
                                                        Use <b><?php echo $language->language_id ?></b> for <b><?php echo $language->language_name ?></b>,
                                                    <?php } } ?><br>           
                                                    <b>2. Course:</b>
                                                    <?php 
                                                        if(!empty($courses)) {
                                                        $count = 0;
                                                        foreach ($courses as $course) { ?>
                                                        Use <b><?php echo $course->course_id ?></b> for <b><?php echo $course->course_name ?></b>,
                                                    <?php } } ?>  
                                                    <hr>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>CSV Questions</label><br>
                                                    <input type="file" class="form-control" name="bulk_question" accept=".csv, .xlsx, text/csv, text/xlsx, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="csv_question">Register
                                    Question</button>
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
                        <form action="<?php echo base_url('admin_questions') ?>" method="POST"  enctype="multipart/form-data">
                                <div class="modal-header">
                                <h4 class="modal-title danger" id="exampleModalLabel"><b>Edit Question</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <center>
                                                <label>Question Image </label>
                                                <div class="image-upload">
                                                    <!-- if empty check -->
                                                    <img id="editImage" class="eQuestionImage" style="width:40%; margin-top:5px;" src="<?php echo base_url() ?>assets/admin/bundles/img/add_image.png" alt="image" class="img-responsive" data-rotate="90" />
                                                    <br>
                                                    <br>
                                                    <label for="edit-file" class="btn btn-sm btn-outline-info m-btn m-btn--icon m-btn--outline-2x m-btn--pill">
                                                        <i class="fa fa-upload"></i><i class="icon-upload text-center"> Upload &nbsp;&nbsp;</i></label>
                                                    <input type="file" id="edit-file" name="new_image" accept="image/*" onchange="showEditImage(this)" class="form-control"/>
                                                </div>
                                            </center>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <input type="hidden" id="qId" name="question_id">
                                                    <label>Course</label>
                                                    <select class="form-control" name="question_course_id" id="editCourse" required> </select>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label>Language</label>
                                                    <select class="form-control" name="question_language_id" id="editLanguage" required></select>
                                                </div>
                                                <div class="form-group col-md-12">
                                                    <label>Question</label>
                                                    <textarea class="form-control" name="question" id="question" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 1</label>
                                            <input type="text" class="form-control" name="question_choose_one" id="chooseOne" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 2</label>
                                            <input type="text" class="form-control" name="question_choose_two" id="chooseTwo" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 3</label>
                                            <input type="text" class="form-control" name="question_choose_three" id="chooseThree" >
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 4</label>
                                            <input type="text" class="form-control" name="question_choose_four" id="chooseFour">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Choose 5</label>
                                            <input type="text" class="form-control" name="question_choose_five" id="chooseFive">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label>Answer</label>
                                            <select class="form-control" name="question_answer" id="answer" required>
                                                <option value="1">Choose 1</option>
                                                <option value="2">Choose 2</option>
                                                <option value="3">Choose 3</option>
                                                <option value="4">Choose 4</option>
                                                <option value="5">Choose 5</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer bg-whitesmoke br">
                                    <button type="submit" class="btn btn-primary" name="edit_question">Edit
                                    Question</button>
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
    <script src="<?php echo base_url() ?>assets/admin/js/questions.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/datatables.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/jquery-ui/jquery-ui.min.js"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/js/page/datatables.js"></script>
	<script src="<?php echo base_url() ?>assets/admin/js/register.js" type="text/javascript"></script>
    <script src="<?php echo base_url() ?>assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>


</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->

</html>