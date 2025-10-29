
## laravel-duckdb for webman
https://github.com/gumphp/laravel-duckdb

## 配置 `config/bootstrap.php`
```php
return [
    // ...
    app/bootstrap/DuckDB::class,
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
