<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../../login.php");
    exit();
}

include("../../includes/config.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT image FROM books WHERE id='$id' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['image'])) {
            $image_path = "../../uploads/books/" . $row['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        mysqli_query($conn, "DELETE FROM books WHERE id='$id'");
    }
}

header("Location: view_book.php");
exit();
?>