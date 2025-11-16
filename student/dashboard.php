<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';
$user_id = $_SESSION['user_id'];
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h2>Xin chào, <?php echo $_SESSION['name']; ?>!</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h5><a href="profile.php" class="text-white">Cập nhật hồ sơ</a></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h5><a href="history.php" class="text-white">Lịch sử ứng tuyển</a></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center bg-warning text-white">
                <div class="card-body">
                    <h5><a href="../jobs/list.php" class="text-white">Tìm việc làm</a></h5>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>