<?php
include 'db.php';
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM items WHERE id = $id");
$item = $res->fetch_assoc();

if(isset($_POST['update_item'])) {
    $name = $_POST['item_name'];
    $desc = $_POST['description'];
    $price = $_POST['price_per_day'];
    
    // Image eka wenas kaloth vitharak eka update karanawa
    if(!empty($_FILES['item_image']['name'])) {
        $img = $_FILES['item_image']['name'];
        move_uploaded_file($_FILES['item_image']['tmp_name'], "images/".$img);
        $conn->query("UPDATE items SET image='$img' WHERE id=$id");
    }

    $sql = "UPDATE items SET item_name='$name', description='$desc', price_per_day='$price' WHERE id=$id";
    $conn->query($sql);
    header("Location: admin_dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Gear</title>
    <style>
        body { background: #0f172a; color: white; font-family: 'Poppins'; padding: 50px; }
        .form-box { background: #1e293b; padding: 30px; border-radius: 20px; max-width: 500px; margin: auto; }
        input, textarea { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: none; background: #0f172a; color: white; }
        .btn { background: #3498db; color: white; padding: 15px; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Item: <?php echo $item['item_name']; ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="item_name" value="<?php echo $item['item_name']; ?>" required>
            <textarea name="description"><?php echo $item['description']; ?></textarea>
            <input type="number" name="price_per_day" value="<?php echo $item['price_per_day']; ?>" required>
            <p><small>Current Image: <?php echo $item['image']; ?></small></p>
            <input type="file" name="item_image">
            <button type="submit" name="update_item" class="btn">Update Item</button>
        </form>
    </div>
</body>
</html>