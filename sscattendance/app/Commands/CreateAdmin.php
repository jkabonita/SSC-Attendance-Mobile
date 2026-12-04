<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group = 'Attendance';
    protected $name = 'attendance:admin';
    protected $description = 'Create or reset an administrator account using a hashed password.';

    public function run(array $params)
    {
        $email = $params[0] ?? CLI::prompt('Administrator email');
        $password = getenv('SSC_ADMIN_PASSWORD') ?: CLI::prompt('Password (at least 12 characters)', null, 'required|min_length[12]');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            CLI::error('A valid email and password of at least 12 characters are required.');
            return EXIT_ERROR;
        }
        $model = new UserModel();
        $existing = $model->where('email', $email)->first();
        $data = ['email' => $email, 'name' => 'SSC Administrator', 'position' => 'Administrator',
                 'role' => 'admin', 'password' => password_hash($password, PASSWORD_DEFAULT)];
        $existing ? $model->update($existing['id'], $data) : $model->insert($data);
        if ($existing) {
            \Config\Database::connect()->table('api_tokens')->where('user_id', $existing['id'])->delete();
        }
        CLI::write('Administrator account saved.', 'green');
        return EXIT_SUCCESS;
    }
}
