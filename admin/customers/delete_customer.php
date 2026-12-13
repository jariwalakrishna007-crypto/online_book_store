<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit();
}

include("../../includes/config.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM customers WHERE id='$id'");
}

header("Location: view_customer.php");
exit();
?>