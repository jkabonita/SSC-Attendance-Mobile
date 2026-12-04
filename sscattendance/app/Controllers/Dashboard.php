<?php

namespace App\Controllers;

use App\Services\AttendanceService;
use InvalidArgumentException;

class Dashboard extends BaseController
{
    private function listing(?array $all = null): array
    {
        $all ??= (new AttendanceService())->officers();
        $page = max(1, (int) $this->request->getGet('page'));
        $pager = service('pager');
        $pager->store('default', $page, 10, count($all));
        return ['officers' => array_slice($all, ($page - 1) * 10, 10), 'pager' => $pager];
    }

    public function index()
    {
        $all = (new AttendanceService())->officers();
        $counts = array_count_values(array_filter(array_column($all, 'status')));
        return view('dashboard/index', $this->listing($all) + [
            'user_name' => session()->get('user_name'), 'user_email' => '',
            'officer_count' => count($all), 'present_today' => $counts['Present'] ?? 0,
            'absent_today' => $counts['Absent'] ?? 0, 'late_today' => $counts['Late'] ?? 0,
            'excused_today' => $counts['Excused'] ?? 0,
        ]);
    }

    public function getAttendanceStatus()
    {
        return $this->response->setJSON(['officers' => (new AttendanceService())->officers()]);
    }

    public function recordAttendance()
    {
        return view('dashboard/recordAttendance', $this->listing());
    }

    public function updateAttendance()
    {
        $id = filter_var($this->request->getPost('officer_id'), FILTER_VALIDATE_INT);
        $status = $this->request->getPost('status');
        if (!$id || !is_string($status)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Enter an officer ID and status.']);
        }
        try {
            (new AttendanceService())->record($id, $status);
            return $this->response->setJSON(['success' => true]);
        } catch (InvalidArgumentException $error) {
            return $this->response->setStatusCode(400)->setJSON(['error' => $error->getMessage()]);
        }
    }

    public function viewAttendance()
    {
        if ($this->request->is('post')) {
            return $this->clearAttendance();
        }
        return view('dashboard/viewAttendance', ['officers' => (new AttendanceService())->officers()]);
    }

    public function clearAttendance()
    {
        try {
            $ids = $this->request->getPost('attendance_ids');
            (new AttendanceService())->clear(is_array($ids) ? $ids : []);
            return redirect()->to('dashboard/viewAttendance')->with('success', 'Selected statuses for today cleared.');
        } catch (InvalidArgumentException $error) {
            return redirect()->to('dashboard/viewAttendance')->with('error', $error->getMessage());
        }
    }

}
