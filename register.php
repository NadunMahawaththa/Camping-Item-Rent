<?php
session_start();
include 'db.php';

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; // Danata simple password ekak gamu

    // Email eka kalin register welada balamu
    $check_email = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($check_email->num_rows > 0){
        $error = "Email already exists! Please login.";
    } else {
        // User-wa database ekata danna (Default role = user)
        $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', 'user')";
        
        if($conn->query($sql)){
            echo "<script>alert('Registration Successful! Please Login.'); window.location.href='login.php';</script>";
        } else {
            $error = "Registration failed. Try again!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | CAMPRENT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #0f172a; color: white; font-family: 'Poppins'; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;}
        .login-card { background: #1e293b; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); width: 100%; max-width: 380px; text-align: center; }
        .logo { font-size: 2rem; font-weight: 800; margin-bottom: 10px; }
        .logo span { color: #27ae60; }
        input { width: 100%; padding: 12px; margin: 10px 0; border-radius: 10px; border: 1px solid rgba(255,255,255,0.1); background: #0f172a; color: white; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 30px; cursor: pointer; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .btn:hover { background: #2ecc71; }
        .error { color: #e74c3c; margin-bottom: 10px; font-size: 0.9rem; }
        a { color: #27ae60; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">CAMP<span>RENT</span></div>
        <p style="margin-bottom: 25px; color: #94a3b8;">Create your account</p>

        <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit" name="register" class="btn">Register Now</button>
        </form>

        <p style="margin-top: 20px; color: #94a3b8; font-size: 0.9rem;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>

</body>
</html>