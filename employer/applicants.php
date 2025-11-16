<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';
$employer_id = $_SESSION['user_id'];

$sql = "SELECT j.title, a.*, u.name as student_name, sp.cv_path 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        JOIN users u ON a.student_id = u.id 
        LEFT JOIN student_profiles sp ON u.id = sp.user_id 
        WHERE j.employer_id = '$employer_id'";
$result = mysqli_query($conn, $sql);
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h3>Danh sách ứng viên</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Vị trí</th>
                <th>Họ tên</th>
                <th>CV</th>
                <th>Ngày ứng tuyển</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['student_name']; ?></td>
                <td>
                    <?php if ($row['cv_path']): ?>
                        <a href="<?php echo $row['cv_path']; ?>" target="_blank" class="btn btn-sm btn-info">Xem CV</a>
                    <?php else: ?>Chưa có<?php endif; ?>
                </td>
                <td><?php echo date('d/m/Y', strtotime($row['applied_at'])); ?></td>
                <td><?php echo ucfirst($row['status']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>