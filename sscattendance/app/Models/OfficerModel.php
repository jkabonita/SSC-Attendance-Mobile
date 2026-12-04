<?php

namespace App\Models;

use App\Services\AttendanceService;
use CodeIgniter\Model;

class OfficerModel extends Model
{
    protected $table = 'officers';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name', 'position', 'program_year_section', 'address', 'contact_number', 'birthdate', 'email', 'photo'];
    protected $useTimestamps = false;
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[255]',
        'position' => 'required|max_length[255]',
        'program_year_section' => 'required|max_length[255]',
        'address' => 'permit_empty|max_length[255]',
        'contact_number' => 'permit_empty|max_length[15]',
        'birthdate' => 'permit_empty|valid_date[Y-m-d]',
        'email' => 'permit_empty|valid_email|max_length[100]',
    ];

    public function getAllOfficers() { return (new AttendanceService())->officers(); }
    public function getOfficersWithAttendance() { return $this->getAllOfficers(); }
    public function getOfficer($id) { return $this->find($id); }
    public function addOfficer($data) { return $this->insert($data); }
    public function updateOfficer($id, $data) { return $this->update($id, $data); }
    public function deleteOfficer($id) { return $this->delete($id); }
}
