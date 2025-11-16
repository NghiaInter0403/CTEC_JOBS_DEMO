<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';
$job_id = $_GET['id'];
$student_id = $_SESSION['user_id'];

// Kiểm tra đã ứng tuyển chưa
$sql = "SELECT * FROM applications WHERE job_id = '$job_id' AND student_id = '$student_id'";
if (mysqli_num_rows(mysqli_query($conn, $sql)) > 0) {
    $error = "Bạn đã ứng tuyển vị trí này!";
} elseif ($_POST) {
    $sql = "INSERT INTO applications (job_id, student_id) VALUES ('$job_id', '$student_id')";
    mysqli_query($conn, $sql);
    $success = "Ứng tuyển thành công!";
}
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h3>Ứng tuyển công việc</h3>
    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <?php if (!isset($success) && !isset($error)): ?>
    <form method="POST">
        <p>Bạn có chắc muốn ứng tuyển vị trí này?</p>
        <button type="submit" class="btn btn-success">Ứng tuyển ngay</button>
        <a href="../jobs/list.php" class="btn btn-secondary">Hủy</a>
    </form>
    <?php else: ?>
        <a href="../jobs/list.php" class="btn btn-primary">Quay lại danh sách</a>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>