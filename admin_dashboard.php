<?php
// 1. Session check - Dashboard eka lock kirima
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

// 2. Data Queries
$items = $conn->query("SELECT i.*, c.name as cat_name FROM items i JOIN categories c ON i.category_id = c.id");
$categories = $conn->query("SELECT * FROM categories");
$bookings = $conn->query("SELECT b.*, u.username, i.item_name FROM bookings b 
                          JOIN users u ON b.user_id = u.id 
                          JOIN items i ON b.item_id = i.id 
                          ORDER BY b.id DESC");

// Counts for Stats boxes
$total_items = $items->num_rows;
$total_cats = $categories->num_rows;
$total_rentals = $bookings->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CAMP-RENT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ================= GLOBAL STYLES ================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #0f172a; color: #fff; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #1e293b; padding: 30px 20px; position: fixed; height: 100vh; border-right: 1px solid #334155; }
        .sidebar h2 { color: #27ae60; margin-bottom: 40px; text-transform: uppercase; font-size: 1.4rem; letter-spacing: 2px; }
        .sidebar a { display: block; padding: 12px 15px; color: #94a3b8; text-decoration: none; border-radius: 10px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #27ae60; color: white; }
        .sidebar a i { margin-right: 10px; }

        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .header-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: #1e293b; padding: 25px; border-radius: 15px; border-left: 5px solid #27ae60; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .stat-card h3 { font-size: 0.9rem; color: #94a3b8; margin-bottom: 5px; }
        .stat-card p { font-size: 1.8rem; font-weight: bold; color: #f1f5f9; }

        /* Tables & Boxes */
        .section-box { background: #1e293b; border-radius: 20px; padding: 25px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .section-box h2 { margin-bottom: 20px; font-size: 1.2rem; color: #27ae60; border-bottom: 1px solid #334155; padding-bottom: 10px; }
        
        .data-table { width: 100%; border-collapse: collapse; color: #cbd5e1; margin-top: 10px; }
        .data-table th { text-align: left; padding: 15px; background: #0f172a; color: #27ae60; font-size: 0.8rem; text-transform: uppercase; }
        .data-table td { padding: 15px; border-bottom: 1px solid #334155; font-size: 0.9rem; }
        
        .btn-add { background: #27ae60; color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: bold; transition: 0.3s; }
        .btn-add:hover { background: #2ecc71; transform: translateY(-2px); }
        
        .action-btns a { color: #94a3b8; margin-right: 15px; font-size: 1rem; transition: 0.2s; text-decoration: none; }
        .action-btns a:hover { color: #27ae60; }
        .delete-btn:hover { color: #ef4444 !important; }

       
       
        
        img.thumb { object-fit: cover; border-radius: 8px; border: 1px solid #334155; }
        img.thumb { 
        width: 50px; 
        height: 50px; 
        object-fit: contain; /* Dashboard eketh crop wenne nathiwa penna */
        background: #0f172a; 
        border-radius: 5px; 
    }
    
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>CampRent</h2>
        <a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> <span>Dashboard</span></a>
        <a href="#cat-sec"><i class="fas fa-list"></i> <span>Categories</span></a>
        <a href="#item-sec"><i class="fas fa-tents"></i> <span>Inventory</span></a>
        <a href="#book-sec"><i class="fas fa-calendar-check"></i> <span>Bookings</span></a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <div class="main-content">
        <div class="header-title">
            <h1>Admin Control Panel</h1>
            <p style="color: #94a3b8;">Welcome, <b><?php echo $_SESSION['admin_user']; ?></b></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card"><h3>Total Categories</h3><p><?php echo $total_cats; ?></p></div>
            <div class="stat-card"><h3>Active Gear</h3><p><?php echo $total_items; ?></p></div>
            <div class="stat-card"><h3>Total Bookings</h3><p><?php echo $total_rentals; ?></p></div>
        </div>

        <div class="section-box" id="cat-sec">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Gear Categories</h2>
                <a href="add_category.php" class="btn-add">+ Add New Category</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Category Name</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($c = $categories->fetch_assoc()): ?>
                    <tr>
                        <td><img src="images/<?php echo $c['image']; ?>" class="thumb" width="50" height="50"></td>
                        <td><b><?php echo $c['name']; ?></b></td>
                        <td class="action-btns" style="text-align: right;">
                            <a href="edit_category.php?id=<?php echo $c['id']; ?>"><i class="fas fa-edit"></i></a>
                            <a href="delete_category.php?id=<?php echo $c['id']; ?>" class="delete-btn" onclick="return confirm('Meka delete kaloth meke items okkoma nathi wei!')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="section-box" id="item-sec">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Inventory Management</h2>
                <a href="add_item.php" class="btn-add" style="background: #3498db;">+ Add New Gear</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Gear Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price/Day</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><img src="images/<?php echo $row['image']; ?>" class="thumb" width="45" height="45"></td>
                        <td><?php echo $row['item_name']; ?></td>
                        <td><span style="color: #94a3b8;"><?php echo $row['cat_name']; ?></span></td>
                        <td>Rs. <?php echo number_format($row['price_per_day'], 2); ?></td>
                        <td class="action-btns" style="text-align: right;">
                            <a href="edit_item.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></a>
                            <a href="delete_item.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Meka delete karanawada?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="section-box" id="book-sec">
            <h2>Recent Rental Bookings</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Gear Item</th>
                        <th>Period</th>
                        <th style="text-align: right;">Invoice</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $b['id']; ?></td>
                        <td><?php echo $b['username']; ?></td>
                        <td><?php echo $b['item_name']; ?></td>
                        <td style="font-size: 0.8rem;"><?php echo $b['start_date']; ?> to <?php echo $b['end_date']; ?></td>
                        <td style="text-align: right;">
                            <a href="invoice.php?id=<?php echo $b['id']; ?>" target="_blank" style="color: #27ae60; font-weight: bold; text-decoration: none;">
                                <i class="fas fa-file-invoice"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>