Cấu trúc dự án:
student-job-portal/
├── index.php               # Trang chủ
├── login.php
├── register.php
├── logout.php
├── jobs/
│   ├── list.php            # Danh sách việc làm
│   ├── detail.php          # Chi tiết việc làm
│   └── search.php          # Tìm kiếm + lọc
├── student/
│   ├── dashboard.php
│   ├── profile.php
│   ├── apply.php
│   └── history.php
├── employer/
│   ├── dashboard.php
│   ├── post-job.php
│   ├── edit-job.php
│   ├── delete-job.php
│   └── applicants.php
├── admin/
│   ├── dashboard.php
│   ├── manage-users.php
│   ├── manage-jobs.php
│   └── stats.php
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── db.php              # Kết nối CSDL
│   └── functions.php       # Hàm hỗ trợ
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── img/
└── uploads/                # Lưu CV (PDF)