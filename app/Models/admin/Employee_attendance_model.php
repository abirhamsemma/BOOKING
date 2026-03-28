<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class Employee_Attendance_Model extends Model
{
    protected $table = 'employer_attendance';
    protected $primaryKey = 'employer_attendance_id';
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'employer_attendance_user_id',
        'employer_attendance_morning_attendance_status',
        'employer_attendance_morning_attendance_datetime',
        'employer_attendance_afternoon_attendance_status',
        'employer_attendance_afternoon_attendance_datetime',
        'employer_attendance_date'
    ];

    protected $useTimestamps = false;

    public function getUser()
    {
        return $this->belongsTo(User_Model::class, 'employer_attendance_user_id', 'user_id');
    }
}