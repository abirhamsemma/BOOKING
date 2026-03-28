<?php

namespace App\Models\Admin;

use CodeIgniter\Model;

class SettingGeneralModel extends Model
{
    protected $table            = 'setting_general';
    protected $primaryKey       = 'setting_general_id';
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'setting_general_amount',
        'setting_general_percent',
        'setting_general_reminder',
        'setting_general_oil_reminder'
    ];
    protected $useTimestamps    = false;
}