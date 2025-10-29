<?php
namespace GumPHP\WebmanDuckDB;

class Install
{
    public const WEBMAN_PLUGIN = true;

    public static function install()
    {
        if (file_exists(app_path('bootstrap/DuckDB.php'))) {
            return;
        }
        is_dir(app_path('bootstrap')) || mkdir(app_path('bootstrap'), 0755, true);
        $stubFilePath = __DIR__ . '/../stubs/DuckDB.php.stub';
        copy($stubFilePath, app_path('bootstrap/DuckDB.php'));
    }

    public static function uninstall()
    {
        if (!file_exists(app_path('bootstrap/DuckDB.php'))) {
            return;
        }
        unlink(app_path('bootstrap/DuckDB.php'));
    }
}