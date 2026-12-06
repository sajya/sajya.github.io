<?php

namespace App\Bootstrap;

use Illuminate\Foundation\Bootstrap\LoadConfiguration as FrameworkLoadConfiguration;

class LoadConfiguration extends FrameworkLoadConfiguration
{
    protected function getBaseConfiguration(): array
    {
        // shortcut: Laravel 11 still reads the legacy PDO constant. Remove after upgrading Laravel.
        $previousHandler = set_error_handler(static function (int $severity, string $message, string $file, int $line) use (&$previousHandler) {
            if ($severity === E_DEPRECATED
                && str_starts_with($message, 'Constant PDO::MYSQL_ATTR_SSL_CA is deprecated ')
                && str_ends_with(str_replace('\\', '/', $file), '/laravel/framework/config/database.php')) {
                return true;
            }

            return $previousHandler ? $previousHandler($severity, $message, $file, $line) : false;
        });

        try {
            return parent::getBaseConfiguration();
        } finally {
            restore_error_handler();
        }
    }
}
