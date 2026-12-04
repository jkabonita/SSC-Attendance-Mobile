<?php

namespace App\Models;

use App\Services\AttendanceService;
use CodeIgniter\Model;

class AttendanceModel extends Model
{
    protected $table = 'attendance';
    protected $allowedFields = ['officer_id', 'status', 'event_name', 'recorded_on', 'created_at'];
    protected $useTimestamps = false;

    public function getAttendanceStatus($officerId)
    {
        return $this->where('officer_id', $officerId)->where('recorded_on', date('Y-m-d'))->first();
    }

    public function updateAttendance($officerId, $status, $eventName = '')
    {
        (new AttendanceService())->record((int) $officerId, $status, $eventName);
        return true;
    }
}
