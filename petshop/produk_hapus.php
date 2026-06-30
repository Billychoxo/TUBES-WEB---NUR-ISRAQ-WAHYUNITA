<?php
include 'config/database.php';
session_start();

if (!isset($_SESSION['username']) || !isset($_GET['token']) || $_GET['token'] !== session_id()) {
    header("Location: login.php"); exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
if (mysqli_query($conn, "DELETE FROM produk WHERE id = '$id'")) {
    header("Location: dashboard.php?token=" . session_id()); exit;
}
?>