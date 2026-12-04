<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SettingsModel;
use CodeIgniter\API\ResponseTrait;

class Settings extends BaseController
{
    use ResponseTrait;

    public function updateSystemName()
    {
        $data = $this->request->getJSON(true);
        $name = is_array($data) ? ($data['system_name'] ?? null) : null;
        if (!is_string($name) || trim($name) === '' || mb_strlen($name) > 100) {
            return $this->fail('Enter a system name of 1–100 characters.', 400);
        }
        (new SettingsModel())->setSetting('system_name', trim($name));
        return $this->respond(['success' => true, 'system_name' => trim($name)]);
    }
}
