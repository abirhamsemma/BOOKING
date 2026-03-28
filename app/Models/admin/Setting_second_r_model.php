<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Setting_second_r_model extends Model
{
    protected $table            = 'settings_second_r_alignment';
    protected $primaryKey       = 'settings_second_r_alignment_id';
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