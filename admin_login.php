<?php
include 'db.php';
session_start();

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Username saha password check karanna (Meke password hash karala nathnam direct check wenawa)
    $res = $conn->query("SELECT * FROM users WHERE username='$user' AND password='$pass' AND role='admin'");

    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_user'] = $row['username'];
        header("Location: admin_dashboard.php");
    } else {
        $error = "Access Denied! You are not an admin or wrong credentials.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | CAMP-RENT</title>
    <style>
        body { background: #0f172a; color: white; font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #1e293b; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: none; background: #0f172a; color: white; box-sizing: border-box; }
        .btn { background: #27ae60; color: white; padding: 12px; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .error { color: #ff4757; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Admin Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn">Login to Dashboard</button>
        </form>
    </div>
</body>
</html>