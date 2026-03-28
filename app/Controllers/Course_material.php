<?php
defined('BASEPATH') or exit('No direct script access allowed');
    class Course_material extends MY_Controller
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
            $this->load->helper('array');
            $this->load->library('form_validation', 'session');
            $this->load->model([
                'admin/course_model', 
                'admin/course_material_model', 
                'admin/language_model' 
            ]);
        }


        /**
         * Authuntication function for logout
         * preview dashboard with
         * - total agents
         * - total client transacting with agents
         * - total revenue transacting with agents and client
         *
         * @return  
         */

        public function index()
        {
            if (($this->input->post('new_course_material') !== null) || ($this->input->post('edit_course_material') !== null) || 
            ($this->input->post('suspend_course_material') !== null) || ($this->input->post('reactivate_course_material') !== null) ||
            ($this->input->post('delete_course_material') !== null)) {
                if ($this->input->post('new_course_material') !== null) {
                    $check_course_materials = $this->course_material_model->from_form($this->course_material_model->rules);
                    // print_r($this->input->post());die;
                    if (!$check_course_materials) {
                        $data['error'] = $this->form_validation->error_array();
                        $this->session->set_flashdata('fail', validation_errors());
                    } else {
                        $languages = implode(',',$this->input->post('material_languages'));
                        // image upload
                        $materials=basename($_FILES['course_material']['name']);
                        // print_r($material);die;
                        if ($materials) {
                            $materials=str_replace(' ', '|', $materials);
                            $type = explode(".", $materials);
                            $type = $type[count($type)-1];
                            
                            $file_type = $this->_upload_file_type($type);
                            if ($file_type == 'none') {
                                $this->session->set_flashdata('fail', 'Unsupported file type to upload please try again using other format.');
                                redirect('admin_course_material');
                            }
                            if ($_FILES['course_material']["size"] > 256000000) {
                                $this->session->set_flashdata('fail', 'Upload size is maximum than the allowed size. Please upload files below 256 MB or 0.25 GB');
                                redirect('admin_course_material');
                            }
                            $material="uploads/materials/".uniqid(rand()).".".$type;
                            move_uploaded_file($_FILES['course_material']['tmp_name'], $material);
                            $material = base_url($material);

                            $check_course_materials->insert([
                                'material' => $material,
                                'material_type' => $file_type,
                                'material_languages' => $languages
                            ]);
                        } else {
                            $check_course_materials->insert();
                        }
                        $this->session->set_flashdata('success', 'New Course material has been created succesfully.');
                    }
                }

                if ($this->input->post('edit_course_material') !== null) {
                    $check_course_materials = $this->course_material_model->from_form($this->course_material_model->edit_rules);
                    if (!$check_course_materials) {
                        $data['error'] = $this->form_validation->error_array();
                        $this->session->set_flashdata('fail', $data['error']);
                    } else {
                        $languages = implode(',',$this->input->post('material_languages'));
                        // image upload
                        $materials=basename($_FILES['course_material']['name']);
                        if (!empty($materials)) {
                            $materials=str_replace(' ', '|', $materials);
                            $type = explode(".", $materials);
                            $type = $type[count($type)-1];
                            
                            $file_type = $this->_upload_file_type($type);
                            if ($file_type == 'none') {
                                $this->session->set_flashdata('fail', 'Unsupported file type to upload please try again using other format.');
                                redirect('admin_course_material');
                            }
                            if ($_FILES['course_material']["size"] > 256000000) {
                                $this->session->set_flashdata('fail', 'Upload size is maximum than the allowed size. Please upload files below 256 MB or 0.25 GB');
                                redirect('admin_course_material');
                            }
                            $material="uploads/materials/".uniqid(rand()).".".$type;
                            move_uploaded_file($_FILES['course_material']['tmp_name'], $material);
                            $material = base_url($material);

                            $this->course_material_model->where(['material_id' => $this->input->post('material_id')])->update([
                                'material' => $material,
                                'material_type' => $file_type,
                                'material_languages' => $languages
                            ]);
                        } else {
                            $this->course_material_model->where(['material_id' => $this->input->post('material_id')])->update([
                                'material_languages' => $languages
                            ]);
                        }
                        $this->session->set_flashdata('success', 'New Course material has been created succesfully.');
                    }
                }

                if ($this->input->post('suspend_course_material') !== null) {
                    $this->course_material_model->where(['material_id' => $this->input->post('material_id')])->update([
                        'material_status' => 'inactive',
                    ]);
                    $this->session->set_flashdata('success', 'Material had been inactive.');
                }

                if ($this->input->post('delete_course_material') !== null) {
                    // check if there is any data associated with it before deleting it, exam, material or etc
                    //  SOFT DELETE, TRASH, COMPLETELY DELETE - Move it to trash


                    $this->course_material_model->where(['material_id' => $this->input->post('material_id')])->delete();

                    $this->session->set_flashdata('success', 'Material had been Deleted.');
                }

                if ($this->input->post('reactivate_course_material') !== null) {
                    $this->course_material_model->where(['material_id' => $this->input->post('material_id')])->update([
                        'material_status' => 'active',
                    ]);
                    $this->session->set_flashdata('success', 'Material had been reactivated.');
                }
                redirect('admin_course_material');
            }

            $data['courses'] = $this->course_model->fields('course_id, course_name')->where(['course_status' => 'active'])->order_by('course_id', 'asc')->get_all();
            $data['languages'] = $this->language_model->where(['language_status' => 'active'])->order_by('language_id', 'asc')->get_all();

            $data['course_materials']  =    [];
            $course_materials  =    $this->course_material_model->order_by('material_id', 'desc')->with_course()->get_all();
            
                if(!empty($course_materials)) { foreach ($course_materials as $key => $course_material) {
                    $all_active_languages = $this->get_languages();
                    $get_language = explode(',', $course_material->material_languages);
                    $language_ids = [];
                    $language_names = [];
                    foreach ($get_language as $key => $language) {
                        $all_languages = $this->language_model->where(['language_id'=> $language, 'language_status' => 'active'])->get(); 
                        $active_languages = $this->get_languages($language);
                        $language_names[$key] = $active_languages['language_name']; 
                        $language_ids[$key] = $active_languages['language_id']; 
                        $search = array_search($active_languages['language_id'], $all_active_languages['language_id']); 
                        unset($language_ids['language_id'][$search]);
                        unset($language_names['language_name'][$search]);
                    }
                    // print_r($active_languages);die;
                    $languages_name = implode(',',$language_names);
                    $languages_id = implode(',',$language_ids);
                    $inactive_languages_id = implode(',',$all_active_languages['language_id']);
                    $inactive_languages_name = implode(',',$all_active_languages['language_name']);
                    $all_course_material = [
                        'material_id' => $course_material->material_id,
                        'material_title' => $course_material->material_title,
                        'material' => $course_material->material,
                        'material_type' => $course_material->material_type,
                        'material_status' => $course_material->material_status,
                        'material_description' => $course_material->material_description,
                        'material_course_name' => $course_material->course->course_name,
                        'material_course_id' => $course_material->material_course_id,
                        'material_languages' => $course_material->material_languages,
                        'material_date_time' => date('d-m-Y H:i', strtotime($course_material->material_date_time)),
                        'active_languages_id'       => $languages_id,
                        'active_languages_name'     => $languages_name,
                        'inactive_languages_id'     => $inactive_languages_id,
                        'inactive_languages_name'   => $inactive_languages_name,
                        // 'base_url_image' => base_url().'assets/admin/bundles/img/add_image.png'
                    ];
                    array_push($data['course_materials'], $all_course_material);
                } 
            }

            $this->load->view('admin/course_material/index', $data);
        }


        /**
         * Callback function of course
         * callback check if course already have agent level on registration
         *
         * @param [string] $value
         * @return bool 
         */
        public function check_material_title($value) {
            $exists = $this->course_material_model->where('material_title', $value)->count_rows();
            if ($exists) {
                $this->form_validation->set_message('check_material_title', 'Material title already exists, please change and try again!');
                return false;
            }
            return true;
        }

            /**
         * Callback function of course
         * callback check if course already have agent level on edit
         *
         * @param [string] $value
         * @return bool 
         */
        public function edit_material_title($str)
        {
            $id    = $this->input->post('material_id');
            $material_title = $this->input->post('material_title');
            if (!empty($material_title)) {
                $check_course_material = $this->course_material_model->where(array(
                    'material_title' => $material_title,
                    'material_id!=' => $id
                ))->count_rows();

                if ($check_course_material) {
                    $this->form_validation->set_message('edit_material_title', ' {field} already existed');
                    return false;
                } else {
                    return true;
                }
            }
        }

        private function _upload_file_type($type)
        {
            $type = strtolower($type);
            $upload_type = 'none';
            if($type == 'png' || $type == 'jpeg' || $type == 'gif' || $type == 'TIFF'){
                $upload_type = 'image';
            } else if($type == 'mp4' || $type == 'mp3' || $type == 'webm' || $type == 'mov' || $type == 'mkv' || $type == 'wmv' || $type == 'avi'){
                $upload_type = 'video';
            } else if($type == 'pdf' || $type == 'doc' || $type == 'pptx' || $type == 'ppt' || $type == 'mkv' || $type == 'wmv' || $type == 'avi'){
                $upload_type = 'document';
            } 
            return $upload_type;
        }

        private function get_languages($language_id = null)
        {
            $languages_id = [];
            $languages_name = [];
            if ($language_id){
                $all_languages = $this->language_model->where(['language_id'=> $language_id, 'language_status' => 'active'])->order_by('language_id', 'desc')->get(); 
                $languages_id = $all_languages->language_id; 
                $languages_name = $all_languages->language_name; 
            } else {
                $all_languages = $this->language_model->where(['language_status' => 'active'])->order_by('language_id', 'desc')->get_all(); 
                foreach ($all_languages as $key => $language) {
                    $languages_id[$key] = $language->language_id; 
                    $languages_name[$key] = $language->language_name; 
                }
            }
            return [
                'language_id' => $languages_id,
                'language_name' => $languages_name
            ];
        }
        
    }

?>