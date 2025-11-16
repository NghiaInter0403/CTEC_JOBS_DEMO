<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';
$student_id = $_SESSION['user_id'];

$sql = "SELECT a.*, j.title, j.company, j.salary, a.status 
        FROM applications a 
        JOIN jobs j ON a.job_id = j.id 
        WHERE a.student_id = '$student_id' 
        ORDER BY a.applied_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h3>Lịch sử ứng tuyển</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Vị trí</th>
                <th>Công ty</th>
                <th>Lương</th>
                <th>Ngày ứng tuyển</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['company']; ?></td>
                <td><?php echo $row['salary']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['applied_at'])); ?></td>
                <td>
                    <span class="badge bg-<?php
                        echo $row['status'] == 'accepted' ? 'success' :
                             ($row['status'] == 'rejected' ? 'danger' :
                             ($row['status'] == 'viewed' ? 'info' : 'warning'));
                    ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php include '../includes/footer.php'; ?>