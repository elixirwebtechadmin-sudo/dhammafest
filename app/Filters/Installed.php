<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Sends every request to the installer until the site has been set up. */
class Installed implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $installing = trim($request->getUri()->getRoutePath(), '/') === 'install';

        if (! self::done()) {
            return $installing ? null : redirect()->to(site_url('install'));
        }

        return $installing ? redirect()->to(site_url('admin')) : null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    public static function done(): bool
    {
        return (site_config()['installed'] ?? false) || env('site.installed', false);
    }
}
