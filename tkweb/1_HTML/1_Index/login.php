<?php
session_start();
include "../../4_PHP/connect.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Lấy thông tin user theo username
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Kiểm tra mật khẩu
        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: ../2_Home/Home.html");
            exit;

        } else {
            $error = "Sai mật khẩu!";
        }

    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../2_CSS/1_Index/login.css">
</head>

<body>

    <div class="box">
        <a href="index.php" class="back-arrow">&#8592;</a>

        <h2>Sign In</h2>

        <form action="" method="post">
            <input type="text" name="username" placeholder="Username"
                required><br>
            <input type="password" name="password" placeholder="Password"
                required><br>

            <input type="image" src="../../0_img/login934.jpg" class="login-btn"
                alt="Login">
        </form>

        <?php if ($error != "")
            echo "<p class='error'>$error</p>"; ?>

    </div>

</body>

</html>