<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit();
}

include("../../includes/config.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM categories WHERE id='$id'";
    mysqli_query($conn, $sql);
}

header("Location: view_category.php");
exit();
?>