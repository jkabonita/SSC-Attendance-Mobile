<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Cors extends BaseConfig
{
    public array $default = [
        'allowedOrigins' => ['http://localhost:8081', 'http://127.0.0.1:8081'],
        'allowedOriginsPatterns' => [], 'supportsCredentials' => false,
        'allowedHeaders' => ['Content-Type', 'Authorization', 'Accept'],
        'exposedHeaders' => [], 'allowedMethods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        'maxAge' => 7200,
    ];

    public function __construct()
    {
        parent::__construct();
        $origins = env('CORS_ALLOWED_ORIGINS');
        if (is_string($origins) && $origins !== '') {
            $this->default['allowedOrigins'] = array_map('trim', explode(',', $origins));
        }
    }
}
