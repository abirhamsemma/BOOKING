<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Question_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'questions';
        $this->primary_key = 'question_id';
        $this->has_one['language'] = array('foreign_model' => 'admin/Language_model', 'foreign_table' => 'languages', 'foreign_key' => 'language_id', 'local_key' => 'question_language_id');
        $this->has_one['course'] = array('foreign_model' => 'admin/Course_model', 'foreign_table' => 'courses', 'foreign_key' => 'course_id', 'local_key' => 'question_course_id');
    }


    /**
     * validation rules before insert new question
     * 
     *
     * @return bool
     */

    public $rules = array(
        'question' => array(
            'field' => 'question',
            'label' => 'Question',
            'rules' => 'trim|required|callback_check_question'
        ),
        'question_choose_one' => array(
            'field' => 'question_choose_one',
            'label' => 'Question choose one',
            'rules' => 'trim|required'
        ),
        'question_choose_two' => array(
            'field' => 'question_choose_two',
            'label' => 'Question choose two',
            'rules' => 'trim|required'
        ),
        'question_choose_three' => array(
            'field' => 'question_choose_three',
            'label' => 'Question choose three',
            'rules' => 'trim'
        ),
        'question_choose_four' => array(
            'field' => 'question_choose_four',
            'label' => 'Question choose four',
            'rules' => 'trim'
        ),
        'question_choose_five' => array(
            'field' => 'question_choose_five',
            'label' => 'Question choose five',
            'rules' => 'trim'
        ),
        'question_course_id' => array(
            'field' => 'question_course_id',
            'label' => 'Question course',
            'rules' => 'trim|required'
        ),
        'question_language_id' => array(
            'field' => 'question_language_id',
            'label' => 'Question language',
            'rules' => 'trim|required'
        ),
        'question_answer' => array(
            'field' => 'question_answer',
            'label' => 'Question answer',
            'rules' => 'trim|required'
        )
    );


    public $edit_rules = array(
        'question' => array(
            'field' => 'question',
            'label' => 'Question',
            'rules' => 'trim|required|callback_edit_question'
        ),
        'question_choose_one' => array(
            'field' => 'question_choose_one',
            'label' => 'Question choose one',
            'rules' => 'trim|required'
        ),
        'question_choose_two' => array(
            'field' => 'question_choose_two',
            'label' => 'Question choose two',
            'rules' => 'trim|required'
        ),
        'question_choose_three' => array(
            'field' => 'question_choose_three',
            'label' => 'Question choose three',
            'rules' => 'trim'
        ),
        'question_choose_four' => array(
            'field' => 'question_choose_four',
            'label' => 'Question choose four',
            'rules' => 'trim'
        ),
        'question_choose_five' => array(
            'field' => 'question_choose_five',
            'label' => 'Question choose five',
            'rules' => 'trim'
        ),
        'question_course_id' => array(
            'field' => 'question_course_id',
            'label' => 'Question course',
            'rules' => 'trim|required'
        ),
        'question_language_id' => array(
            'field' => 'question_language_id',
            'label' => 'Question language',
            'rules' => 'trim|required'
        ),
        'question_answer' => array(
            'field' => 'question_answer',
            'label' => 'Question answer',
            'rules' => 'trim|required'
        )
    );
}
