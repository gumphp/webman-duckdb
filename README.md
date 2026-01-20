
# duckdb for webman

## 安装 DuckDB PHP 扩展
https://github.com/fnvoid64/php-duckdb

## 配置 `config/bootstrap.php`
```php
return [
    // ...
    GumPHP\WebmanDuckDB\DuckDB::class,
];
```

## 配置 `config/database.php`
```php
'duckdb' => [
    'driver' => 'duckdb',
    'database' => env('DUCKDB_DATABASE', ':memory:'),
    'prefix' => '',
    'config' => [
        'threads' => env('DUCKDB_THREADS', 4),
    ],
],
```

## 更多说明：
https://github.com/gumphp/laravel-duckdb
