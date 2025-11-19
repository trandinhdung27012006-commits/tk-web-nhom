<?php
// connect.php - kết nối MySQL cho database "tkweb"
$servername = "localhost";
$db_username = "root";
$db_password = ""; // XAMPP mặc định rỗng
$dbname = "tkweb";

// Kết nối
$conn = mysqli_connect($servername, $db_username, $db_password, $dbname);

// Thiết lập charset
if ($conn) {
    mysqli_set_charset($conn, 'utf8mb4');
}

if (!$conn) {
    // Nếu lỗi kết nối, dừng trang và in lỗi (dev). Khi deploy, bạn có thể thay bằng logging.
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>