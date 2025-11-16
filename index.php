<?php session_start(); include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="jumbotron text-center bg-light p-5 rounded">
        <h1 class="display-4">Tìm Việc Làm Dành Cho Sinh Viên</h1>
        <p class="lead">Thực tập • Việc làm thêm • Part-time • Full-time</p>
        <a href="jobs/list.php" class="btn btn-primary btn-lg">Xem việc làm ngay</a>
    </div>

    <h3 class="mt-5">Tin tuyển dụng mới nhất</h3>
    <div class="row">
        <?php
        $sql = "SELECT j.*, u.name as company FROM jobs j JOIN users u ON j.employer_id = u.id WHERE j.status = 'approved' ORDER BY j.posted_at DESC LIMIT 6";
        $result = mysqli_query($conn, $sql);
        while ($job = mysqli_fetch_assoc($result)):
        ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $job['title']; ?></h5>
                    <p class="card-text">
                        <strong><?php echo $job['company']; ?></strong><br>
                        Lương: <?php echo $job['salary']; ?><br>
                        Địa điểm: <?php echo $job['location']; ?>
                    </p>
                    <a href="jobs/detail.php?id=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>