<?php

namespace App\Models;

use CodeIgniter\Model;

class Finance_Model extends Model
{
    protected $table = 'finances';
    protected $primaryKey = 'finance_id';
    protected $allowedFields = [
        'finance_student_id',
        'finance_category_id',
        'finance_second_accepted_user_id',
        'finance_first_accepted_user_id'
        // Add other fields from your finances table as needed
    ];
    protected $useTimestamps = false;
    
    // If you want to implement relationships manually
    public function getStudent($financeId)
    {
        $db = \Config\Database::connect();
        return $db->table('students')
                 ->where('student_id', $this->find($financeId)->finance_student_id)
                 ->get()
                 ->getRow();
    }
    
    public function getCategory($financeId)
    {
        $db = \Config\Database::connect();
        return $db->table('category')
                 ->where('category_id', $this->find($financeId)->finance_category_id)
                 ->get()
                 ->getRow();
    }
    
    public function getFirstAccepted($financeId)
    {
        $db = \Config\Database::connect();
        return $db->table('users')
                 ->where('user_id', $this->find($financeId)->finance_second_accepted_user_id)
                 ->get()
                 ->getRow();
    }
    
    public function getSecondAccepted($financeId)
    {
        $db = \Config\Database::connect();
        return $db->table('users')
                 ->where('user_id', $this->find($financeId)->finance_first_accepted_user_id)
                 ->get()
                 ->getRow();
    }
    
    // Alternative: Get finance with all relationships in one query
    public function getFinanceWithRelations($financeId)
    {
        $db = \Config\Database::connect();
        
        return $db->query("
            SELECT 
                f.*,
                s.*,
                c.*,
                u1.* as first_accepted_user,
                u2.* as second_accepted_user
            FROM 
                finances f
            LEFT JOIN students s ON f.finance_student_id = s.student_id
            LEFT JOIN category c ON f.finance_category_id = c.category_id
            LEFT JOIN users u1 ON f.finance_second_accepted_user_id = u1.user_id
            LEFT JOIN users u2 ON f.finance_first_accepted_user_id = u2.user_id
            WHERE 
                f.finance_id = ?
        ", [$financeId])->getRow();
    }
    
    // Get all finances with relationships
    public function getAllFinancesWithRelations()
    {
        $db = \Config\Database::connect();
        
        return $db->query("
            SELECT 
                f.*,
                s.student_name,
                c.category_name,
                u1.user_name as first_accepted_name,
                u2.user_name as second_accepted_name
            FROM 
                finances f
            LEFT JOIN students s ON f.finance_student_id = s.student_id
            LEFT JOIN category c ON f.finance_category_id = c.category_id
            LEFT JOIN users u1 ON f.finance_second_accepted_user_id = u1.user_id
            LEFT JOIN users u2 ON f.finance_first_accepted_user_id = u2.user_id
            ORDER BY f.finance_id DESC
        ")->getResult();
    }
}