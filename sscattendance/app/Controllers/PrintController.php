<?php

namespace App\Controllers;

use App\Models\OfficerModel;
use App\Models\AttendanceModel;
use App\Models\PrintHistoryModel;

class PrintController extends BaseController
{
    protected $officerModel;
    protected $attendanceModel;
    protected $printHistoryModel;

    public function __construct()
    {
        $this->officerModel = new OfficerModel();
        $this->attendanceModel = new AttendanceModel();
        $this->printHistoryModel = new PrintHistoryModel();
    }

    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/');
        }

        $data['officers'] = $this->officerModel->getOfficersWithAttendance();
        $data['admin'] = [
            'name' => session()->get('user_name'),
            'position' => session()->get('user_position')
        ];
        return view('print/attendance', $data);
    }

    public function printAttendance()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/');
        }

        $eventName = $this->request->getPost('event_name');
        if (!is_string($eventName) || trim($eventName) === '' || mb_strlen($eventName) > 255) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Enter an event name of 1–255 characters.']);
        }
        $eventName = trim($eventName);
        $data['officers'] = $this->officerModel->getOfficersWithAttendance();
        $data['event_name'] = $eventName;
        $data['admin'] = [
            'name' => session()->get('user_name'),
            'position' => session()->get('user_position')
        ];

        // Record print history
        $this->printHistoryModel->addPrintHistory($eventName);

        return view('print/attendance', $data);
    }

    public function history()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/');
        }

        $data['history'] = $this->printHistoryModel->getPrintHistory();
        return view('print/history', $data);
    }
}