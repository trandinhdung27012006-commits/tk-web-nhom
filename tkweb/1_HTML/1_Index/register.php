<?php
include "../../4_PHP/connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Mã hoá mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Chuẩn bị câu lệnh SQL
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Tài khoản hoặc email đã tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../../2_CSS/1_Index/register.css">
</head>

<body>

    <?php if ($error != "")
        echo "<p class='error'>$error</p>"; ?>

    <div class="box">
        <!-- Mũi tên quay về index chỉ còn ký hiệu -->
        <a href="index.php" class="back-arrow">&#8592;</a>
        <h2>Sign Up</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="Username"
                required><br>
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password"
                required><br>
            <!-- Nút đăng ký là ảnh -->
            <input type="image" src="../../0_img/register.jpg" class="login-btn"
                alt="Register">
        </form>
    </div>

    <script src="../../3_JS/1_Index/register.js"></script>
</body>

</html>