<?php

namespace App\Controllers;

use App\Models\SettingsModel;
use CodeIgniter\Controller;

class Settings extends Controller
{
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('login'));
        }
        // Password verification
        if (!session()->get('settings_verified')) {
            return view('settings/verify');
        }
        $settingsModel = new SettingsModel();
        $systemName = $settingsModel->getSetting('system_name') ?? '';
        $logo = $settingsModel->getSetting('logo') ?? '';
        return view('settings/index', [
            'system_name' => $systemName,
            'logo' => $logo
        ]);
    }

    public function verify()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('login'));
        }
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find(session()->get('user_id'));
        $password = $this->request->getPost('password');
        if ($user && is_string($password) && password_verify($password, $user['password'])) {
            session()->set('settings_verified', true);
            return redirect()->to(base_url('settings'));
        } else {
            return redirect()->back()->with('error', 'Incorrect password.');
        }
    }

    public function update()
    {
        if (!session()->get('admin_logged_in') || !session()->get('settings_verified')) {
            return redirect()->to(base_url('settings'));
        }
        $settingsModel = new SettingsModel();
        $systemName = $this->request->getPost('system_name');
        if (!is_string($systemName) || trim($systemName) === '' || mb_strlen($systemName) > 100) {
            return redirect()->back()->with('error', 'Enter a system name of 1–100 characters.');
        }
        $logo = $settingsModel->getSetting('logo');
        // Handle logo upload
        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            try {
                $newName = \App\Services\PhotoStorage::save($file);
            } catch (\InvalidArgumentException $error) {
                return redirect()->back()->with('error', $error->getMessage());
            }
            $logo = 'uploads/' . $newName;
            $settingsModel->setSetting('logo', $logo);
        }
        $settingsModel->setSetting('system_name', $systemName);
        return redirect()->to(base_url('settings'))->with('success', 'Settings updated successfully.');
    }
}