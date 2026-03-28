<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Branch_model extends Model
{
    protected $table            = 'branchs';  // Correct table name
    protected $primaryKey       = 'branch_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'branch_name',
        'branch_country',
        'branch_region', 
        'branch_city',
        'branch_specific_location',
        'branch_registered_date',
        'branch_registered_user_id',
        'branch_status'
    ];
    protected $useTimestamps    = false;
}