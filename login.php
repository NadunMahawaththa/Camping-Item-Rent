<?php
session_start();
include 'db.php'; // Database connection eka link kala

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    // Database eken user-wa hoyamu
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        
        // Session eke details save karagamu
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // --- REDIRECT LOGIC ---
        if($user['role'] == 'admin'){
            // Admin nam Dashboard ekata
            header("Location: admin_dashboard.php");
            exit();
        } else {
            // User nam: Cart eke badu thiyeda balanawa
            if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
                // Badu thiyenawa nam kelinma apahu Cart ekata
                header("Location: view_cart.php");
            } else {
                // Badu nathnam Home page ekata
                header("Location: index.php");
            }
            exit();
        }
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CAMPRENT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            background: #0f172a; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }
        .login-card { 
            background: #1e293b; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            width: 100%;
            max-width: 380px; 
            text-align: center; 
        }
        .logo { font-size: 2rem; font-weight: 800; margin-bottom: 20px; }
        .logo span { color: #27ae60; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border-radius: 10px; 
            border: 1px solid rgba(255,255,255,0.1); 
            background: #0f172a; 
            color: white; 
            box-sizing: border-box;
        }
        .btn { 
            width: 100%; 
            padding: 12px; 
            background: #27ae60; 
            color: white; 
            border: none; 
            border-radius: 30px; 
            cursor: pointer; 
            font-weight: bold; 
            margin-top: 20px; 
            font-size: 1rem;
            transition: 0.3s;
        }
        .btn:hover { background: #2ecc71; transform: translateY(-2px); }
        .error { color: #e74c3c; margin-bottom: 10px; font-size: 0.9rem; }
        a { color: #94a3b8; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo">CAMP<span>RENT</span></div>
        <p style="margin-bottom: 25px; color: #94a3b8;">Adventure is waiting for you!</p>

        <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>

        <form method="POST" action="">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn">Login</button>

            <button type="submit" name="login" class="btn">Login</button>

<p style="margin-top: 20px; font-size: 0.9rem; color: #94a3b8;">
    Don't have an account? <a href="register.php" style="color: #27ae60; text-decoration: none; font-weight: 600;">Register Here</a>
</p>
        </form>

        <p style="margin-top: 20px;">
            <a href="index.php">← Back to Home</a>
        </p>
    </div>

</body>
</html>