<?php
session_start();
include '../includes/db.php';
$job_id = $_GET['id'] ?? 0;

$sql = "SELECT j.*, u.name as company FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.id = '$job_id' AND j.status = 'approved'";
$job = mysqli_fetch_assoc(mysqli_query($conn, $sql));

if (!$job) {
    header("Location: list.php");
    exit;
}

// Theo dõi lượt xem (tùy chọn)
mysqli_query($conn, "INSERT INTO stats (page) VALUES ('job_$job_id') ON DUPLICATE KEY UPDATE visits = visits + 1");
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h3><?php echo $job['title']; ?></h3>
            <small class="text-muted">Đăng ngày: <?php echo date('d/m/Y', strtotime($job['posted_at'])); ?></small>
        </div>
        <div class="card-body">
            <p><strong>Công ty:</strong> <?php echo $job['company']; ?></p>
            <p><strong>Mức lương:</strong> <?php echo $job['salary']; ?></p>
            <p><strong>Khu vực:</strong> <?php echo $job['location']; ?></p>
            <p><strong>Ngành nghề:</strong> <?php echo $job['category']; ?></p>
            <hr>
            <h5>Mô tả công việc</h5>
            <p><?php echo nl2br($job['description']); ?></p>
            <hr>
            <h5>Yêu cầu ứng viên</h5>
            <p><?php echo nl2br($job['requirements']); ?></p>
            <hr>
            <p><strong>Liên hệ:</strong> <?php echo $job['contact_email']; ?></p>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'student'): ?>
                <?php
                $student_id = $_SESSION['user_id'];
                $applied = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM applications WHERE job_id = '$job_id' AND student_id = '$student_id'"));
                ?>
                <?php if ($applied == 0): ?>
                    <a href="../student/apply.php?id=<?php echo $job_id; ?>" class="btn btn-success">Ứng tuyển ngay</a>
                <?php else: ?>
                    <button class="btn btn-secondary" disabled>Đã ứng tuyển</button>
                <?php endif; ?>
            <?php elseif (!isset($_SESSION['user_id'])): ?>
                <a href="../login.php" class="btn btn-primary">Đăng nhập để ứng tuyển</a>
            <?php endif; ?>

            <a href="list.php" class="btn btn-outline-secondary float-end">Quay lại</a>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>