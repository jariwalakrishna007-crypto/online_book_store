<?php

mysqli_report(MYSQLI_REPORT_OFF);

$database_url = getenv('MYSQL_URL') ?: getenv('DATABASE_URL');

if ($database_url) {
    $parts = parse_url($database_url);
    $host = $parts['host'] ?? 'localhost';
    $user = isset($parts['user']) ? rawurldecode($parts['user']) : 'root';
    $password = isset($parts['pass']) ? rawurldecode($parts['pass']) : '';
    $database = isset($parts['path']) ? ltrim($parts['path'], '/') : 'online_book_store';
    $port = (int)($parts['port'] ?? 3306);
} else {
    $host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
    $user = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
    $password = getenv('DB_PASS') !== false
        ? getenv('DB_PASS')
        : (getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : '');
    $database = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'online_book_store';
    $port = (int)(getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: 3306);
}

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    $env_hint = (!$database_url && !getenv('DB_HOST') && !getenv('MYSQLHOST'))
        ? " (No MYSQL_URL or DB_HOST/MYSQLHOST env var is set; defaulted to localhost)"
        : "";
    $err_msg = "Connection Failed to {$host}:{$port}/{$database}: " . mysqli_connect_error() . $env_hint;
    error_log($err_msg);
    die($err_msg);
}

// Auto-initialize tables and seed data once on an empty database
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'books'");
if ($table_check && mysqli_num_rows($table_check) === 0) {
    $init_file = __DIR__ . '/../database/init.sql';
    if (file_exists($init_file)) {
        $init_sql = file_get_contents($init_file);
        if ($init_sql !== false && mysqli_multi_query($conn, $init_sql)) {
            do {
                if ($res = mysqli_store_result($conn)) {
                    mysqli_free_result($res);
                }
            } while (mysqli_more_results($conn) && mysqli_next_result($conn));
            error_log("Database initialized successfully from database/init.sql");
        } else {
            error_log("Database auto-init failed: " . mysqli_error($conn));
        }
    }
}