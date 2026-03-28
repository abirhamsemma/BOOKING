<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Tax_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table           = 'setting_tax';
        $this->primary_key     = 'setting_tax_id';
    }

    /**
     * validation password before inserting user indatabase
     * - callback function
     *
     * @return bool
     */

    public $rules = array(
        'setting_tax_name'   => array(
            'field' => 'setting_tax_name',
            'label' => 'Tax Name',
            'rules' => 'required|max_length[32]',
        ),
        'setting_tax_percent'  => array(
            'field' => 'setting_tax_percent',
            'label' => 'Tax Percent',
            'rules' => 'required|max_length[32]',
        )

    );

    public $edit_rules = array(
        'setting_tax_name' => array(
            'field' => 'setting_tax_name',
            'label' => 'Tax Name',
            'rules' => 'required|callback_edit_tax_name'
        ),
        'setting_tax_percent' => array(
            'field' => 'setting_tax_percent',
            'label' => 'Tax Percent',
            'rules' => 'required'
        )
    );

}
