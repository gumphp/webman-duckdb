<?php

namespace GumPHP\WebmanDuckDB;

use GumPHP\LaravelDuckDB\DuckDBConnection;
use GumPHP\LaravelDuckDB\DuckDBConnector;
use support\Model;
use Webman\Bootstrap;

class DuckDB implements Bootstrap
{
    public static function start($worker)
    {
        $manager = Model::getConnectionResolver();
        $manager->extend('duckdb', function ($config, $name) {
            $config['name'] = $name;
            $connector = new DuckDBConnector();
            $duckdb = $connector->connect($config);
            return new DuckDBConnection($duckdb, $config['database'], $config['prefix'], $config);
        });
    }
}