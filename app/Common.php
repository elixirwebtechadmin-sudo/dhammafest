<?php

/**
 * Settings written by the web installer: site address and database login.
 * The file lives in writable/, outside the public folder and outside git.
 */
function site_config(): array
{
    static $config = null;

    if ($config === null) {
        $file   = defined('WRITEPATH') ? WRITEPATH . 'site-config.php' : __DIR__ . '/../writable/site-config.php';
        $config = is_file($file) ? (array) include $file : [];
    }

    return $config;
}
