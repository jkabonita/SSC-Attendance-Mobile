<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\OfficerModel;
use App\Models\SettingsModel;
use App\Services\AttendanceService;
use App\Services\PhotoStorage;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
use InvalidArgumentException;

class Dashboard extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $service = new AttendanceService();
        $officers = $service->officers();
        $counts = array_fill_keys(AttendanceService::STATUSES, 0);
        foreach ($officers as $officer) {
            if (isset($counts[$officer['status'] ?? ''])) {
                $counts[$officer['status']]++;
            }
        }
        $user = service('apiAuth')->user;
        return $this->respond([
            'user_name' => $user['name'], 'user_email' => $user['email'],
            'user_position' => $user['position'], 'officer_count' => count($officers),
            'present_today' => $counts['Present'], 'absent_today' => $counts['Absent'],
            'late_today' => $counts['Late'], 'excused_today' => $counts['Excused'],
            'officers' => $officers, 'date' => $service->today(),
        ] + self::publicSettings());
    }

    public static function publicSettings(): array
    {
        $settings = array_column((new SettingsModel())->findAll(), 'value', 'key');
        $logo = $settings['logo'] ?? '';
        return ['system_name' => $settings['system_name'] ?? 'SSC Attendance System',
                'logo' => $logo ? base_url($logo) : null];
    }

    public function settings()
    {
        return $this->respond(self::publicSettings());
    }

    public function recordAttendance()
    {
        $data = $this->request->getJSON(true);
        if (!is_array($data) || !is_int($data['officer_id'] ?? null)
            || !is_string($data['status'] ?? null) || !is_string($data['event_name'] ?? '')) {
            return $this->fail('Provide an officer ID and attendance status.', 400);
        }
        try {
            (new AttendanceService())->record($data['officer_id'], $data['status'], $data['event_name'] ?? '');
            return $this->respond(['success' => true]);
        } catch (InvalidArgumentException $error) {
            return $this->fail($error->getMessage(), 400);
        }
    }

    public function viewAttendance()
    {
        $day = $this->request->getGet('date');
        if ($day !== null && (!is_string($day) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $day)
            || date('Y-m-d', strtotime($day)) !== $day)) {
            return $this->fail('Use a date in YYYY-MM-DD format.', 400);
        }
        return $this->respond(['officers' => (new AttendanceService())->officers($day)]);
    }

    public function clearAttendance()
    {
        $data = $this->request->getJSON(true);
        if (!is_array($data) || !is_array($data['officer_ids'] ?? null)) {
            return $this->fail('Select officer IDs to clear.', 400);
        }
        try {
            (new AttendanceService())->clear($data['officer_ids']);
            return $this->respond(['success' => true, 'message' => 'Selected statuses for today were cleared.']);
        } catch (InvalidArgumentException $error) {
            return $this->fail($error->getMessage(), 400);
        }
    }

    public function getOfficers()
    {
        return $this->respond(['officers' => (new AttendanceService())->officers()]);
    }

    public function getOfficer($id)
    {
        $officer = (new OfficerModel())->find($id);
        return $officer ? $this->respond(['officer' => $officer]) : $this->failNotFound('Officer not found.');
    }

    private function officerData(): ?array
    {
        $data = $this->request->getJSON(true);
        if (!is_array($data)) {
            return null;
        }
        $allowed = ['name', 'position', 'program_year_section', 'address', 'contact_number', 'birthdate', 'email'];
        $data = array_intersect_key($data, array_flip($allowed));
        foreach ($data as &$value) {
            if (!is_string($value) && $value !== null) {
                return null;
            }
            $value = $value === null ? null : trim($value);
        }
        if (($data['birthdate'] ?? null) === '') $data['birthdate'] = null;
        return $data;
    }

    public function addOfficer()
    {
        $data = $this->officerData();
        $model = new OfficerModel();
        if ($data === null || !$model->insert($data)) {
            return $this->failValidationErrors($model->errors() ?: ['message' => 'Provide valid officer details.']);
        }
        return $this->respondCreated(['success' => true, 'officer' => $model->find($model->getInsertID())]);
    }

    public function editOfficer($id)
    {
        $model = new OfficerModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Officer not found.');
        }
        $data = $this->officerData();
        if ($data === null || $data === [] || !$model->update($id, $data)) {
            return $this->failValidationErrors($model->errors() ?: ['message' => 'Provide valid officer details.']);
        }
        return $this->respond(['success' => true, 'officer' => $model->find($id)]);
    }

    public function deleteOfficer($id)
    {
        $model = new OfficerModel();
        if (!$model->find($id)) {
            return $this->failNotFound('Officer not found.');
        }
        $db = Database::connect();
        $db->transStart();
        $db->table('attendance')->where('officer_id', $id)->delete();
        $model->delete($id);
        $db->transComplete();
        return $db->transStatus() ? $this->respond(['success' => true]) : $this->failServerError();
    }

    public function upload()
    {
        $photo = $this->request->getFile('photo');
        $officerId = $this->request->getPost('officer_id');
        $model = new OfficerModel();
        if (!is_string($officerId) || !ctype_digit($officerId) || !$model->find($officerId)) {
            return $this->failNotFound('Officer not found.');
        }
        if (!$photo) {
            return $this->fail('Choose a JPEG, PNG, or WebP image under 5 MB.', 400);
        }
        try {
            $name = PhotoStorage::save($photo);
        } catch (InvalidArgumentException $error) {
            return $this->fail($error->getMessage(), 400);
        }
        $model->skipValidation(true)->update($officerId, ['photo' => $name]);
        return $this->respond(['success' => true, 'photo' => base_url('uploads/' . $name)]);
    }
}
