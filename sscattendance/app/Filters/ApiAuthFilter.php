<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        $token = str_starts_with($header, 'Bearer ') ? substr($header, 7) : '';
        if (service('apiAuth')->authenticate($token) === null) {
            return service('response')->setStatusCode(401)
                ->setJSON(['message' => 'Your session has expired. Please sign in again.']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store');
    }
}
