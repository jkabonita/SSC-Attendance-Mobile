<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['key', 'value'];
    protected $useTimestamps = false;

    public function getSetting($key)
    {
        $setting = $this->where('key', $key)->first();
        return $setting ? $setting['value'] : null;
    }

    public function setSetting($key, $value)
    {
        $setting = $this->where('key', $key)->first();

        if ($setting) {
            return $this->update($setting['id'], ['value' => $value]);
        }

        return $this->insert([
            'key' => $key,
            'value' => $value
        ]);
    }
}