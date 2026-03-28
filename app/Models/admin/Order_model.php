<?php
namespace App\Models\admin;

use CodeIgniter\Model;

class Order_model extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';
    protected $allowedFields = [
        'order_vehicle_assignment_id',
        'order_repair_date',
        'order_amount',
        'order_status',
        'order_services',
        'order_store_tools',
        'order_vehicle_kilometer',
        'order_vehicle_note',
        'order_duration',
        'order_end_time',
        'order_payment_type',
        'order_payment_sleep',
        'order_finance_id',
        'order_branch_id',
        'order_reception_id',
        'order_technician_id',
        'order_mechanic_id',
        'order_vehicle_status',
        'order_vehicle_fourth_r_shift_alignment',
        'order_vehicle_second_r_shift_alignment',
        'order_available_store_material',
        'order_all_store_material',
        'order_unavailable_store_material'
    ];
    
    protected $useTimestamps = false;
    protected $returnType = 'array';

    /**
     * Execute raw SQL query (for backward compatibility)
     */
    public function sql($query)
    {
        return $this->db->query($query)->getResult();
    }

    /**
     * Get validation rules
     */
    public function getRules()
    {
        return [
            'order_amount' => [
                'label' => 'Order Payment',
                'rules' => 'required'
            ],
            'order_duration' => [
                'label' => 'Order Duration',
                'rules' => 'required'
            ],
            'order_vehicle_status' => [
                'label' => 'Order Status',
                'rules' => 'trim'
            ],
            'order_vehicle_kilometer' => [
                'label' => 'Order Vehicle Kilometer',
                'rules' => 'required'
            ],
            'order_vehicle_fourth_r_shift_alignment' => [
                'label' => 'Fourth R Shift Alignment',
                'rules' => 'trim'
            ],
            'order_vehicle_second_r_shift_alignment' => [
                'label' => 'Second R Shift Alignment',
                'rules' => 'trim'
            ],
            'order_vehicle_note' => [
                'label' => 'Order Vehicle Note',
                'rules' => 'trim'
            ]
        ];
    }

    /**
     * Create new order with validation
     */
    public function createOrder($data)
    {
        $validation = \Config\Services::validation();
        $validation->setRules($this->getRules());
        
        if (!$validation->run($data)) {
            return [
                'success' => false,
                'errors' => $validation->getErrors()
            ];
        }

        try {
            $this->insert($data);
            return [
                'success' => true,
                'id' => $this->insertID()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'errors' => ['database' => $e->getMessage()]
            ];
        }
    }

    /**
     * Get orders by status
     */
    public function getOrdersByStatus($status)
    {
        return $this->where('order_status', $status)->findAll();
    }

    /**
     * Get today's orders
     */
    public function getTodaysOrders()
    {
        return $this->where('DATE(order_repair_date)', date('Y-m-d'))->findAll();
    }

    /**
     * Update order status
     */
    public function updateOrderStatus($order_id, $status)
    {
        return $this->update($order_id, ['order_status' => $status]);
    }

    /**
     * Convert array to PostgreSQL array format
     */
    public function toPgArray($array)
    {
        if (empty($array)) return '{}';
        return '{' . implode(',', $array) . '}';
    }
}