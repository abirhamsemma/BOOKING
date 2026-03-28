<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Admin\Inventory_type_model;

class InventoryType extends BaseController
{
    protected $inventory_type_model;

    public function __construct()
    {
        $this->inventory_type_model = new Inventory_type_model();
        helper(['form', 'session']);
    }

    public function index()
    {
        $data = [];
        
        // Handle POST requests
        if ($this->request->getMethod() === 'post') {
            return $this->handlePostRequests();
        }

        // Get all inventory measurement types
        $data['inventory_types'] = $this->inventory_type_model
            ->orderBy('inventory_measurement_type_id', 'DESC')
            ->findAll();

        return view('admin/inventory_type/index', $data);
    }

    /**
     * Handle POST requests for measurement types
     */
    private function handlePostRequests()
    {
        $newType = $this->request->getPost('new_inventory_type');
        $editType = $this->request->getPost('edit_inventory_type');
        $suspendType = $this->request->getPost('suspend_inventory_type');
        $reactivateType = $this->request->getPost('reactivate_inventory_type');
        $deleteType = $this->request->getPost('delete_inventory_type');

        if ($newType !== null) {
            return $this->handleNewType();
        }

        if ($editType !== null) {
            return $this->handleEditType();
        }

        if ($suspendType !== null) {
            return $this->handleSuspendType();
        }

        if ($reactivateType !== null) {
            return $this->handleReactivateType();
        }

        if ($deleteType !== null) {
            return $this->handleDeleteType();
        }

        return redirect()->to('/inventory_type');
    }

    /**
     * Handle new measurement type creation
     */
   // In your InventoryType controller
private function handleNewType()
{
    $validationRules = $this->inventory_type_model->getRules();
    
    if (!$this->validate($validationRules)) {
        return redirect()->to('/inventory_type')
            ->with('fail', implode(', ', $this->validator->getErrors()))
            ->withInput();
    }

    $this->inventory_type_model->insert([
        'inventory_measurement_type_name' => $this->request->getPost('inventory_measurement_type_name'),
        'inventory_measurement_type_status' => 'active',
        'inventory_measurement_type_created_by' => session()->get('user_id'),
        'inventory_measurement_type_created_at' => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('/inventory_type')->with('success', 'New measurement type created successfully.');
}

private function handleEditType()
{
    $typeId = $this->request->getPost('inventory_measurement_type_id');
    $validationRules = $this->inventory_type_model->getEditRules($typeId);
    
    if (!$this->validate($validationRules)) {
        return redirect()->to('/inventory_type')
            ->with('fail', implode(', ', $this->validator->getErrors()))
            ->withInput();
    }

    $this->inventory_type_model->update($typeId, [
        'inventory_measurement_type_name' => $this->request->getPost('inventory_measurement_type_name')
    ]);

    return redirect()->to('/inventory_type')->with('success', 'Measurement type updated successfully.');
}

    /**
     * Handle suspend measurement type
     */
    private function handleSuspendType()
    {
        $typeId = $this->request->getPost('inventory_measurement_type_id');
        
        $this->inventory_type_model
            ->where('inventory_measurement_type_id', $typeId)
            ->set('inventory_measurement_type_status', 'inactive')
            ->update();

        return redirect()->to('/inventory_type')->with('success', 'Measurement type has been suspended.');
    }

    /**
     * Handle reactivate measurement type
     */
    private function handleReactivateType()
    {
        $typeId = $this->request->getPost('inventory_measurement_type_id');
        
        $this->inventory_type_model
            ->where('inventory_measurement_type_id', $typeId)
            ->set('inventory_measurement_type_status', 'active')
            ->update();

        return redirect()->to('/inventory_type')->with('success', 'Measurement type has been reactivated.');
    }

    /**
     * Handle delete measurement type
     */
    private function handleDeleteType()
    {
        $typeId = $this->request->getPost('inventory_measurement_type_id');
        
        // Check if type is being used in any products
        $db = \Config\Database::connect();
        $usageCount = $db->table('inventory_products')
            ->where('inventory_product_quantity_category', $typeId)
            ->countAllResults();

        if ($usageCount > 0) {
            return redirect()->to('/inventory_type')->with('fail', 'Cannot delete measurement type. It is being used in '.$usageCount.' inventory product(s).');
        }

        $this->inventory_type_model->delete($typeId);
        return redirect()->to('/inventory_type')->with('success', 'Measurement type has been deleted.');
    }

    /**
     * Get active measurement types for dropdown (API endpoint)
     */
    public function getActiveTypes()
    {
        $activeTypes = $this->inventory_type_model
            ->where('inventory_measurement_type_status', 'active')
            ->orderBy('inventory_measurement_type_name', 'ASC')
            ->findAll();

        return $this->response->setJSON($activeTypes);
    }

    /**
     * Check if measurement type name exists (for AJAX validation)
     */
    public function checkTypeName()
    {
        $name = $this->request->getPost('inventory_measurement_type_name');
        $typeId = $this->request->getPost('inventory_measurement_type_id');
        
        $query = $this->inventory_type_model->where('inventory_measurement_type_name', $name);
        
        if ($typeId) {
            $query->where('inventory_measurement_type_id !=', $typeId);
        }
        
        $exists = $query->countAllResults() > 0;
        
        return $this->response->setJSON(['exists' => $exists]);
    }
}