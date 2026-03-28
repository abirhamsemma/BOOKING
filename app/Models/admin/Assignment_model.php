<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Assignment_model extends Model
{
    protected $table = 'customer_vehicle_assignments';
    protected $primaryKey = 'customer_car_assignment_id';
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'customer_car_assignment_vehicle_id', 
        'customer_car_assignment_customer_id',
        'customer_car_assignment_registered_user_id',
        'customer_car_assignment_registered_branch_id',
        'customer_car_assignment_assigned_staus'
    ];
    protected $useTimestamps = false;
}