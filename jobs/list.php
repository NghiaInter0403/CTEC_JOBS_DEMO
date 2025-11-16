<?php
session_start();
include '../includes/db.php';

// Tìm kiếm & lọc
$keyword = $_GET['keyword'] ?? '';
$category = $_GET['category'] ?? '';
$location = $_GET['location'] ?? '';

$sql = "SELECT j.*, u.name as company FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.status = 'approved'";
if ($keyword) $sql .= " AND (j.title LIKE '%$keyword%' OR j.company LIKE '%$keyword%')";
if ($category) $sql .= " AND j.category = '$category'";
if ($location) $sql .= " AND j.location = '$location'";
$sql .= " ORDER BY j.posted_at DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include '../includes/header.php'; ?>

<div class="container mt-4">
    <h2>Tin tuyển dụng</h2>

    <!-- Form tìm kiếm -->
    <form method="GET" class="mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="keyword" class="form-control" placeholder="Tìm theo từ khóa..." value="<?php echo $keyword; ?>">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Tất cả ngành nghề</option>
                    <option value="IT" <?php if($category=='IT') echo 'selected'; ?>>Công nghệ thông tin</option>
                    <option value="Marketing" <?php if($category=='Marketing') echo 'selected'; ?>>Marketing</option>
                    <option value="Kinh doanh" <?php if($category=='Kinh doanh') echo 'selected'; ?>>Kinh doanh</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="location" class="form-select">
                    <option value="">Tất cả khu vực</option>
                    <option value="Hà Nội" <?php if($location=='Hà Nội') echo 'selected'; ?>>Hà Nội</option>
                    <option value="TP.HCM" <?php if($location=='TP.HCM') echo 'selected'; ?>>TP.HCM</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Tìm</button>
            </div>
        </div>
    </form>

    <div class="row">
        <?php while ($job = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5><?php echo $job['title']; ?></h5>
                    <p><strong><?php echo $job['company']; ?></strong></p>
                    <p>Lương: <?php echo $job['salary']; ?> | <?php echo $job['location']; ?></p>
                    <a href="detail.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>