<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Inventory_model extends Model
{
    protected $table            = 'inventory';
    protected $primaryKey       = 'inventory_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'inventory_product_id',
        'inventory_branch_id', 
        'inventory_product_quantity'
    ];
    protected $useTimestamps    = false;

    // CI4 Relationships
    public function product()
    {
        return $this->belongsTo('App\Models\Admin\Inventory_product_model', 'inventory_product_id', 'inventory_product_id');
    }

    public function branch()
    {
        return $this->belongsTo('App\Models\Admin\Branch_model', 'inventory_branch_id', 'branch_id');
    }
}