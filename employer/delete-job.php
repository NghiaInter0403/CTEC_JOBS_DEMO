<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer') {
    exit;
}
include '../includes/db.php';
$job_id = $_GET['id'];
$employer_id = $_SESSION['user_id'];

mysqli_query($conn, "DELETE FROM jobs WHERE id = '$job_id' AND employer_id = '$employer_id'");
header("Location: dashboard.php");
?>