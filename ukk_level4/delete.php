<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM data WHERE id='$id'");
header("Location: dashboard_admin.php");