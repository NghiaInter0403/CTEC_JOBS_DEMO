<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

// Duyệt / Từ chối
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE jobs SET status = 'approved' WHERE id = '$id'");
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE jobs SET status = 'rejected' WHERE id = '$id'");
}

$sql = "SELECT j.*, u.name as employer FROM jobs j JOIN users u ON j.employer_id = u.id ORDER BY j.posted_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h3>Quản lý tin tuyển dụng</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tiêu đề</th>
                <th>Công ty</th>
                <th>Nhà tuyển dụng</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($job = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $job['title']; ?></td>
                <td><?php echo $job['company']; ?></td>
                <td><?php echo $job['employer']; ?></td>
                <td>
                    <span class="badge bg-<?php echo $job['status'] == 'approved' ? 'success' : ($job['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                        <?php echo ucfirst($job['status']); ?>
                    </span>
                </td>
                <td>
                    <?php if ($job['status'] == 'pending'): ?>
                        <a href="?approve=<?php echo $job['id']; ?>" class="btn btn-sm btn-success">Duyệt</a>
                        <a href="?reject=<?php echo $job['id']; ?>" class="btn btn-sm btn-danger">Từ chối</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>