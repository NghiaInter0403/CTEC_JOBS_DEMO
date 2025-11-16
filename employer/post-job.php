<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'employer') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';
$employer_id = $_SESSION['user_id'];

if ($_POST) {
    $title = $_POST['title'];
    $company = $_POST['company'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $requirements = $_POST['requirements'];
    $contact_email = $_POST['contact_email'];

    $sql = "INSERT INTO jobs (employer_id, title, company, salary, location, category, description, requirements, contact_email)
            VALUES ('$employer_id', '$title', '$company', '$salary', '$location', '$category', '$description', '$requirements', '$contact_email')";
    mysqli_query($conn, $sql);
    $success = "Đăng tin thành công! Đang chờ duyệt.";
}
?>

<?php include '../includes/header.php'; ?>
<div class="container mt-4">
    <h3>Đăng tin tuyển dụng</h3>
    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="POST">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Vị trí</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Công ty</label>
                <input type="text" name="company" class="form-control" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Mức lương</label>
                <input type="text" name="salary" class="form-control" placeholder="5-7 triệu" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Khu vực</label>
                <input type="text" name="location" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Ngành nghề</label>
            <select name="category" class="form-select" required>
                <option value="IT">Công nghệ thông tin</option>
                <option value="Marketing">Marketing</option>
                <option value="Kinh doanh">Kinh doanh</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Mô tả công việc</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label>Yêu cầu</label>
            <textarea name="requirements" class="form-control" rows="4" required></textarea>
        </div>
        <div class="mb-3">
            <label>Email liên hệ</label>
            <input type="email" name="contact_email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Đăng tin</button>
    </form>
</div>
<?php include '../includes/footer.php'; ?>