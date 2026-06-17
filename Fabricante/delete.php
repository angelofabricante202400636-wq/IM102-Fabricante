<?php
include "config.php";

if (!isset($_GET['id'])) {
    die("No product ID provided.");
}

$id = (int)$_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: index.php");
exit;
?>