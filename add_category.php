<?php
include 'db.php';
session_start();

// Admin check
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['add_cat'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    // Image Upload Logic
    $image = $_FILES['image']['name'];
    $target = "images/" . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO categories (name, image) VALUES ('$name', '$image')";
        if($conn->query($sql)) {
            header("Location: admin_dashboard.php?msg=Category Added");
            exit();
        } else {
            $error = "Database error: " . $conn->error;
        }
    } else {
        $error = "Failed to upload image. Check if 'images' folder exists.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Category | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0f172a; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-container { background: #1e293b; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); width: 400px; border: 1px solid #334155; }
        h2 { color: #27ae60; margin-bottom: 25px; text-align: center; }
        label { display: block; margin-bottom: 8px; font-size: 0.9rem; color: #94a3b8; }
        input[type="text"], input[type="file"] { width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 10px; border: 1px solid #334155; background: #0f172a; color: #fff; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 10px; background: #27ae60; color: white; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { background: #2ecc71; transform: translateY(-2px); }
        .back-link { display: block; text-align: center; margin-top: 20px; color: #94a3b8; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Add Category</h2>
    <?php if(isset($error)) echo "<p style='color:red; font-size:0.8rem;'>$error</p>"; ?>
    
    <form action="add_category.php" method="POST" enctype="multipart/form-data">
        <label>Category Name</label>
        <input type="text" name="name" placeholder="Ex: Tents, Backpacks" required>
        
        <label>Category Image</label>
        <input type="file" name="image" accept="image/*" required>
        
        <button type="submit" name="add_cat">Save Category</button>
        <a href="admin_dashboard.php" class="back-link">← Back to Dashboard</a>
    </form>
</div>

</body>
</html>