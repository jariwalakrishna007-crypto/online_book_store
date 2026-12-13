<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "online_book_store";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}