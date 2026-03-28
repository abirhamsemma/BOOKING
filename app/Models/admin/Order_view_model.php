<?php
namespace App\Models\admin;

use CodeIgniter\Model;

class Order_view_model extends Model
{
    protected $table = 'order_info';
    protected $primaryKey = 'order_id';
    protected $allowedFields = [];
    
    // Since this is a view, we don't typically allow writing operations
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
     * Get order by ID
     */
    public function getOrderById($order_id)
    {
        return $this->where('order_id', $order_id)->first();
    }

    /**
     * Get all orders with optional filters
     */
    public function getAllOrders($filters = [])
    {
        $builder = $this->db->table($this->table);
        
        if (!empty($filters)) {
            foreach ($filters as $field => $value) {
                $builder->where($field, $value);
            }
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Get today's orders
     */
    public function getTodaysOrders()
    {
        return $this->db->query("
            SELECT * FROM order_info 
            WHERE order_repair_date::date = CURRENT_DATE
            ORDER BY order_status = 'on_payment' DESC, order_repair_date ASC
        ")->getResultArray();
    }

    /**
     * Get orders by status
     */
    public function getOrdersByStatus($status)
    {
        return $this->where('order_status', $status)->findAll();
    }

    /**
     * Get orders for finance dashboard
     */
    public function getFinanceOrders()
    {
        return $this->db->query("
            SELECT * FROM order_info 
            WHERE (order_repair_date::date = CURRENT_DATE) OR (order_status != 'completed')
            ORDER BY order_status = 'dispatching', order_status = 'pending' DESC, 
                     order_status = 'active' DESC, order_repair_date ASC
        ")->getResultArray();
    }

    /**
     * Get orders with payment status
     */
    public function getOrdersWithPaymentStatus()
    {
        return $this->db->query("
            SELECT * FROM order_info 
            ORDER BY order_status = 'on_payment' DESC
        ")->getResultArray();
    }

    /**
     * Search orders by customer name or vehicle info
     */
    public function searchOrders($searchTerm)
    {
        return $this->db->query("
            SELECT * FROM order_info 
            WHERE customer_first_name ILIKE ? OR customer_middle_name ILIKE ? 
               OR vehicle_plate_no ILIKE ? OR vehicle_vin ILIKE ?
            ORDER BY order_repair_date DESC
        ", ["%{$searchTerm}%", "%{$searchTerm}%", "%{$searchTerm}%", "%{$searchTerm}%"])->getResultArray();
    }

    /**
     * Get orders statistics
     */
    public function getOrderStatistics()
    {
        return $this->db->query("
            SELECT 
                COUNT(*) as total_orders,
                COUNT(CASE WHEN order_status = 'completed' THEN 1 END) as completed_orders,
                COUNT(CASE WHEN order_status = 'pending' THEN 1 END) as pending_orders,
                COUNT(CASE WHEN order_status = 'active' THEN 1 END) as active_orders,
                COUNT(CASE WHEN order_status = 'on_payment' THEN 1 END) as payment_orders,
                COALESCE(SUM(order_amount), 0) as total_revenue
            FROM order_info
            WHERE order_repair_date::date = CURRENT_DATE
        ")->getRowArray();
    }
}