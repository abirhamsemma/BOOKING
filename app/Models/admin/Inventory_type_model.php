<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Inventory_type_model extends Model
{
    protected $table = 'inventory_measurement_types';
    protected $primaryKey = 'inventory_measurement_type_id';
    protected $allowedFields = [
        'inventory_measurement_type_name',
        'inventory_measurement_type_status',
        'inventory_measurement_type_created_by',
        'inventory_measurement_type_created_at'
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    // Validation rules for creating new type
    protected $validationRules = [
        'inventory_measurement_type_name' => 'required|min_length[2]|max_length[100]|is_unique[inventory_measurement_types.inventory_measurement_type_name]'
    ];

    // Validation messages
    protected $validationMessages = [
        'inventory_measurement_type_name' => [
            'is_unique' => 'This measurement type name already exists. Please choose a different name.'
        ]
    ];

    /**
     * Get validation rules for creating new type
     */
    public function getRules()
    {
        return [
            'inventory_measurement_type_name' => [
                'label' => 'Inventory Type',
                'rules' => 'required|min_length[2]|max_length[100]|is_unique[inventory_measurement_types.inventory_measurement_type_name]',
                'errors' => [
                    'is_unique' => 'This measurement type name already exists. Please choose a different name.'
                ]
            ]
        ];
    }

    /**
     * Get validation rules for editing type
     */
    public function getEditRules($id = null)
    {
        return [
            'inventory_measurement_type_name' => [
                'label' => 'Inventory Type',
                'rules' => "required|min_length[2]|max_length[100]|is_unique[inventory_measurement_types.inventory_measurement_type_name,inventory_measurement_type_id,{$id}]",
                'errors' => [
                    'is_unique' => 'This measurement type name already exists. Please choose a different name.'
                ]
            ]
        ];
    }

    /**
     * Check if type name already exists (for custom validation)
     */
    public function checkInventoryType($name)
    {
        $exists = $this->where('inventory_measurement_type_name', $name)
                      ->countAllResults();
        
        return $exists === 0;
    }

    /**
     * Check if type name exists when editing (excluding current ID)
     */
    public function editInventoryType($name, $id)
    {
        $exists = $this->where('inventory_measurement_type_name', $name)
                      ->where('inventory_measurement_type_id !=', $id)
                      ->countAllResults();
        
        return $exists === 0;
    }

    /**
     * Get all active measurement types
     */
    public function getActiveTypes()
    {
        return $this->where('inventory_measurement_type_status', 'active')
                   ->orderBy('inventory_measurement_type_name', 'ASC')
                   ->findAll();
    }

    /**
     * Check if measurement type is being used in any products
     */
    public function isTypeUsed($typeId)
    {
        $db = \Config\Database::connect();
        return $db->table('inventory_products')
                 ->where('inventory_product_quantity_category', $typeId)
                 ->countAllResults() > 0;
    }

    /**
     * Get type by name
     */
    public function getTypeByName($name)
    {
        return $this->where('inventory_measurement_type_name', $name)->first();
    }

    /**
     * Soft delete - set status to inactive
     */
    public function softDelete($id)
    {
        return $this->update($id, ['inventory_measurement_type_status' => 'inactive']);
    }

    /**
     * Reactivate type
     */
    public function reactivate($id)
    {
        return $this->update($id, ['inventory_measurement_type_status' => 'active']);
    }
}