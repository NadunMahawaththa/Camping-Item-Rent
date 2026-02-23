<?php
include 'db.php';

// --- 1. අලුත් Category එකක් Add කරන Logic එක ---
if(isset($_POST['new_category_name'])) {
    $cat_name = $_POST['new_category_name'];
    $conn->query("INSERT INTO categories (name) VALUES ('$cat_name')");
    $new_id = $conn->insert_id;
    echo json_encode(['id' => $new_id, 'name' => $cat_name]);
    exit; // AJAX request එකක් නිසා මෙතනින් නවත්තනවා
}

// --- 2. Item එක Save කරන Logic එක ---
if(isset($_POST['add_item'])) {
    $name = $_POST['item_name'];
    $desc = $_POST['description'];
    $price = $_POST['price_per_day'];
    $cat = $_POST['category_id'];
    
    $image_name = $_FILES['item_image']['name'];
    $target = "images/".basename($image_name);

    if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target)) {
        $sql = "INSERT INTO items (item_name, description, price_per_day, category_id, image) 
                VALUES ('$name', '$desc', '$price', '$cat', '$image_name')";
        $conn->query($sql);
        header("Location: admin_dashboard.php");
    }
}

// දැනට තියෙන Categories ටික ගන්නවා
$categories = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Gear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #0f172a; color: white; font-family: 'Poppins', sans-serif; padding: 50px; }
        .form-box { background: #1e293b; padding: 30px; border-radius: 20px; max-width: 500px; margin: auto; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        h2 { margin-bottom: 20px; text-align: center; color: #27ae60; }
        label { font-size: 0.8rem; color: #94a3b8; display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 12px; margin: 8px 0; border-radius: 8px; border: 1px solid #334155; background: #0f172a; color: white; font-size: 14px; }
        .cat-group { display: flex; gap: 10px; align-items: center; }
        .add-cat-btn { background: #3498db; color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; height: 45px; }
        .btn { background: #27ae60; color: white; padding: 15px; border: none; border-radius: 8px; width: 100%; cursor: pointer; font-weight: bold; margin-top: 20px; font-size: 16px; transition: 0.3s; }
        .btn:hover { background: #2ecc71; }
    </style>
</head>
<body>

    <div class="form-box">
        <h2><i class="fas fa-plus-circle"></i> Add New Gear</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Item Name</label>
            <input type="text" name="item_name" placeholder="E.g. 4-Person Waterproof Tent" required>
            
            <label>Description</label>
            <textarea name="description" placeholder="Write something about this gear..." rows="3"></textarea>
            
            <label>Category</label>
            <div class="cat-group">
                <select name="category_id" id="categorySelect" required>
                    <option value="">-- Select Category --</option>
                    <?php while($c = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['name']; ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="button" class="add-cat-btn" onclick="addNewCategory()" title="Add New Category">
                    <i class="fas fa-plus"></i>
                </button>
            </div>

            <label>Price per Day (Rs.)</label>
            <input type="number" name="price_per_day" placeholder="1500" required>
            
            <label>Upload Image</label>
            <input type="file" name="item_image" required>
            
            <button type="submit" name="add_item" class="btn">Save & Publish Gear</button>
        </form>
    </div>

    <script>
    function addNewCategory() {
        const catName = prompt("Enter New Category Name (E.g. Backpacks, Lighting):");
        
        if (catName) {
            // AJAX පාවිච්චි කරලා page එක refresh වෙන්නෙ නැතුව category එක save කරනවා
            const formData = new FormData();
            formData.append('new_category_name', catName);

            fetch('add_item.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const select = document.getElementById('categorySelect');
                const option = document.createElement('option');
                option.value = data.id;
                option.text = data.name;
                option.selected = true;
                select.add(option);
            })
            .catch(error => alert("Error adding category!"));
        }
    }
    </script>

</body>
</html>