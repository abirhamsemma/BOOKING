<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Setting_vehicle_status_model extends Model
{
    protected $table            = 'setting_vehicle_status';
    protected $primaryKey       = 'setting_vehicle_status_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];
    protected $useTimestamps    = false;

    public function __construct()
    {
        parent::__construct();
    }
}