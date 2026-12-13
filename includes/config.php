<?php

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
    die("Connection Failed: " . mysqli_connect_error());
}