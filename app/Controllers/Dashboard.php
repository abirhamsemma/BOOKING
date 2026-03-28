<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Authentication function for logout
     * preview dashboard with
     * - total vehicles
     * - total customers
     * - total orders
     * - total revenue
     *
     * @return view
     */
    public function index()
    {
        // Check if user is logged in
        if (!session()->get('logged_in')) {
            return redirect()->to('/auth');
        }

        $data = [];
        
        // Get counts from database
        $data['total_vehicle'] = $this->db->table('vehicles')->countAll();
        $data['total_customer'] = $this->db->table('customers')->countAll();
        $data['total_order'] = $this->db->table('orders')->countAll();
        
        // Get total amount
        $totalAmountQuery = $this->db->query("
            SELECT 
                SUM(order_amount) as total_amount
            FROM 
                orders
        ");
        $totalAmountResult = $totalAmountQuery->getRow();
        $data['total_amount'] = $totalAmountResult->total_amount ?? 0;

        // Top 10 Recent Payments from order_info view - FIX: Return as arrays
        $financesQuery = $this->db->query("
            SELECT * FROM order_info 
            WHERE order_status = 'completed' 
            LIMIT 10
        ");
        $data['finances'] = $financesQuery->getResultArray(); // CHANGED: getResultArray() instead of getResult()

        // Additional stats
        $finance_unpaid = 0;
        $finance_total = 0;

        // Add user data for the view
        $data['user'] = [
            'name' => session()->get('user_full_name'),
            'role' => session()->get('user_role'),
            'branch' => session()->get('user_branch')
        ];

        // Add title
        $data['title'] = 'Booking - Dashboard';

        // Use your existing dashboard view
        return view('admin/dashboard/index', $data);
    }
}