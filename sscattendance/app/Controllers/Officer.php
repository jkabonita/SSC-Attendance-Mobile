<?php

namespace App\Controllers;

use App\Models\OfficerModel;
use App\Services\PhotoStorage;
use Config\Database;
use InvalidArgumentException;

class Officer extends BaseController
{
    public function index()
    {
        return view('officer/list', ['officers' => (new OfficerModel())->getAllOfficers()]);
    }

    private function save(?int $id = null)
    {
        $model = new OfficerModel();
        $officer = $id ? $model->find($id) : null;
        if ($id && !$officer) {
            return redirect()->to('officer')->with('error', 'Officer not found.');
        }
        if ($this->request->is('post')) {
            $data = array_intersect_key($this->request->getPost(), array_flip([
                'name', 'position', 'program_year_section', 'address', 'contact_number', 'birthdate', 'email',
            ]));
            if (($data['birthdate'] ?? null) === '') $data['birthdate'] = null;
            $file = $this->request->getFile('photo');
            try {
                if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) $data['photo'] = PhotoStorage::save($file);
            } catch (InvalidArgumentException $error) {
                return redirect()->back()->withInput()->with('error', $error->getMessage());
            }
            $result = $id ? $model->update($id, $data) : $model->insert($data);
            return $result ? redirect()->to('officer')->with('success', 'Officer saved.')
                : redirect()->back()->withInput()->with('error', implode(' ', $model->errors()));
        }
        return view($id ? 'officer/edit' : 'officer/add', ['officer' => $officer]);
    }

    public function add() { return $this->save(); }
    public function edit($id) { return $this->save((int) $id); }

    public function delete($id)
    {
        $db = Database::connect();
        if (!(new OfficerModel())->find($id)) {
            return redirect()->to('officer')->with('error', 'Officer not found.');
        }
        $db->transStart();
        $db->table('attendance')->where('officer_id', $id)->delete();
        $db->table('officers')->where('id', $id)->delete();
        $db->transComplete();
        return redirect()->to('officer')->with($db->transStatus() ? 'success' : 'error',
            $db->transStatus() ? 'Officer deleted.' : 'Unable to delete this officer.');
    }
}
