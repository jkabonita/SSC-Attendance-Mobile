<?php

namespace App\Models;

use CodeIgniter\Model;

class PrintHistoryModel extends Model
{
    protected $table = 'print_history';
    protected $primaryKey = 'id';
    protected $allowedFields = ['event_name', 'print_date'];
    protected $useTimestamps = false;

    public function getPrintHistory()
    {
        return $this->orderBy('print_date', 'DESC')->findAll();
    }

    public function addPrintHistory($eventName)
    {
        return $this->insert([
            'event_name' => $eventName,
            'print_date' => date('Y-m-d H:i:s')
        ]);
    }
}