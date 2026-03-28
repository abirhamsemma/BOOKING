<?php
namespace App\Models\admin;

use CodeIgniter\Model;

class Role_model extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'role_id';
    protected $allowedFields = ['role_name', 'role_status', 'role_service_type'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}