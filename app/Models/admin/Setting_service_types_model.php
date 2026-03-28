<?php
defined('BASEPATH') or exit('No direct script access allowed');
class setting_service_types_model extends MY_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->table = 'setting_service_types';
        $this->primary_key = 'setting_service_service_type_id';

    }

}
