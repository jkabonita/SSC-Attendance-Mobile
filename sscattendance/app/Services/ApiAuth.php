<?php

namespace App\Services;

use Config\Database;

/** Opaque bearer tokens are stored only as SHA-256 hashes. */
class ApiAuth
{
    public ?array $user = null;

    public function authenticate(string $token): ?array
    {
        $this->user = null;
        if (!preg_match('/^[a-f0-9]{64}$/D', $token)) {
            return null;
        }
        $db = Database::connect();
        $record = $db->table('api_tokens')->where('token_hash', hash('sha256', $token))
            ->where('expires_at >', gmdate('Y-m-d H:i:s'))->get()->getRowArray();
        if ($record === null) {
            return null;
        }
        $user = $db->table('users')->where('id', $record['user_id'])->get()->getRowArray();
        if ($user === null) {
            return null;
        }
        unset($user['password']);
        return $this->user = $user;
    }

    public function issue(int $userId, bool $remember): array
    {
        $token = bin2hex(random_bytes(32));
        $expires = gmdate('Y-m-d H:i:s', time() + ($remember ? 30 * DAY : 8 * HOUR));
        $db = Database::connect();
        $db->table('api_tokens')->where('expires_at <=', gmdate('Y-m-d H:i:s'))->delete();
        $db->table('api_tokens')->insert([
            'user_id' => $userId, 'token_hash' => hash('sha256', $token),
            'expires_at' => $expires, 'created_at' => gmdate('Y-m-d H:i:s'),
        ]);
        return ['token' => $token, 'expires_at' => str_replace(' ', 'T', $expires) . 'Z'];
    }

    public function revoke(string $token): void
    {
        Database::connect()->table('api_tokens')->where('token_hash', hash('sha256', $token))->delete();
        $this->user = null;
    }
}
