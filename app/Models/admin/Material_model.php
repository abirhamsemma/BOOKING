<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Material_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'materials';
        $this->primary_key = 'material_id';
    }

}