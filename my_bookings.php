<?php
session_start();
include 'db.php';

// User log wela nathnam login ekata yawanna
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings | CAMPRENT</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #0f172a; color: white; font-family: 'Poppins'; padding: 50px 10%; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .booking-card { 
            background: #1e293b; 
            padding: 20px; 
            border-radius: 15px; 
            margin-bottom: 20px; 
            border-left: 5px solid #27ae60;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .item-info h3 { margin: 0; color: #27ae60; }
        .item-info p { margin: 5px 0; color: #94a3b8; font-size: 0.9rem; }
        .status-badge { background: rgba(39, 174, 96, 0.2); color: #27ae60; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .price { font-weight: bold; font-size: 1.1rem; }
        .no-data { text-align: center; padding: 50px; background: #1e293b; border-radius: 20px; }
        .back-btn { color: #94a3b8; text-decoration: none; }
    </style>
</head>
<body>

    <div class="header">
        <h1>My Rental <span>History ⛺</span></h1>
        <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>

    <?php
    // User ge bookings tika items table ekath ekka join karala gannawa
    $sql = "SELECT bookings.*, items.item_name, items.image 
            FROM bookings 
            JOIN items ON bookings.item_id = items.id 
            WHERE bookings.user_id = $user_id 
            ORDER BY bookings.id DESC";
            
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            ?>
            <div class="booking-card">
                <div class="item-info">
                    <h3><?php echo $row['item_name']; ?></h3>
                    <p><i class="fas fa-calendar-alt"></i> <?php echo $row['start_date']; ?> to <?php echo $row['end_date']; ?></p>
                    <span class="status-badge"><?php echo $row['status']; ?></span>
                </div>
                <div class="price-info" style="text-align: right;">
                    <p class="price">Rs. <?php echo number_format($row['total_price'], 2); ?></p>
                    <p style="font-size: 0.7rem; color: #64748b;">Booking ID: #CR-00<?php echo $row['id']; ?></p>
                </div>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="no-data">
            <i class="fas fa-box-open" style="font-size: 3rem; color: #334155; margin-bottom: 15px;"></i>
            <p>You haven't rented any gear yet!</p>
            <a href="index.php" style="color: #27ae60; text-decoration: none;">Start Browsing</a>
        </div>
        <?php
    }
    ?>

</body>
</html>