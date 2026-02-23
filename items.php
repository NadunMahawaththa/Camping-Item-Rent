<?php 
include 'db.php'; 
session_start();

// User date ekak select karala thiyeda balanawa
$search_date = isset($_GET['check_date']) ? $_GET['check_date'] : '';

// Categories ganna parana query ekama gannawa
$cat_id = isset($_GET['cat']) ? $_GET['cat'] : 1;
$items_res = $conn->query("SELECT * FROM items WHERE category_id = $cat_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Explore Gear | CAMP-RENT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ================= GLOBAL ================= */
        body { 
            background: #0f172a; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
            padding: 20px; 
            margin: 0;
        }

        a { text-decoration: none; }

        /* ========== RETURN BUTTON ========== */
        .return-btn {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #27ae60;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .return-btn:hover {
            background: #219150;
        }

        /* ========== DATE FILTER BOX ========== */
        .date-filter-box {
            background: #1e293b; 
            padding: 20px; 
            border-radius: 20px;
            margin-bottom: 30px; 
            text-align: center; 
            border: 1px solid #27ae60;
        }

        .date-filter-box form {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-check { 
            padding: 10px 20px; 
            background: #27ae60; 
            border: none; 
            color: white; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: bold;
        }

        /* ========== GRID CONTAINER ========== */
        .grid-container { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); /* 3 per row on desktop/laptop */
            gap: 20px; 
        }

        /* ========== CARD STYLE ========== */
        .card { 
            background: #1e293b; 
            border-radius: 20px; 
            overflow: hidden; 
            transition: 0.3s; 
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* ========== STATUS BADGE ========== */
        .status-badge {
            position: absolute; 
            top: 15px; 
            right: 15px;
            padding: 5px 12px; 
            border-radius: 5px; 
            font-size: 12px; 
            font-weight: bold;
            z-index: 10;
        }

        .bg-available { background: #27ae60; color: white; }
        .bg-unavailable { background: #ff4757; color: white; }

        /* ========== IMAGE BOX ========== */
        .img-box { 
            height: 220px; 
            background: #334155; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            overflow: hidden;
        }

        .img-box img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: 0.4s;
        }

        .card:hover .img-box img {
            transform: scale(1.05);
        }

        /* ========== DETAILS ========== */
        .details { 
            padding: 15px; 
            text-align: center; 
            display: flex; 
            flex-direction: column;
            flex-grow: 1;
        }

        .details h3 { 
            font-size: 1.2rem; 
            margin: 10px 0; 
            word-break: break-word;
        }

        .details p { 
            color: #94a3b8; 
            font-size: 0.9rem; 
            margin: 5px 0; 
        }

        .details div { 
            color: #27ae60; 
            font-weight: bold; 
            font-size: 1.1rem;
            margin-top: 5px;
        }

        .rent-btn { 
            display: block; 
            text-align: center; 
            padding: 10px; 
            background: #27ae60; 
            color: white; 
            text-decoration: none; 
            border-radius: 8px; 
            margin-top: auto; 
            font-weight: bold;
        }

        .rent-btn:disabled {
            background: #334155; 
            cursor: not-allowed;
        }

        /* ========== UNAVAILABLE CARD STYLE ========== */
        .card.unavailable {
            opacity: 0.7;
            filter: grayscale(0.8) blur(1px);
            pointer-events: none; 
        }

      /* Items Grid Styles */
.item-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
    gap: 30px; 
}

.item-card { 
    background: #1e293b; 
    border-radius: 20px; 
    overflow: hidden; 
    border: 1px solid rgba(255,255,255,0.05); 
    transition: 0.3s; 
}

/* Image Box - Crop novi penna hadana kalla */
.img-box { 
    height: 250px; 
    background: #0f172a; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 15px; 
}

.img-box img { 
    max-width: 100%; 
    max-height: 100%; 
    object-fit: contain; /* Full image eka crop wenne nathiwa pennanawa */
    transition: 0.4s;
}

.item-card:hover .img-box img {
    transform: scale(1.05);
}

.details { padding: 20px; text-align: center; }
.price { color: #27ae60; font-weight: 700; font-size: 1.3rem; margin: 10px 0; }

        /* ========== RESPONSIVE ========== */
        @media(max-width: 1024px){
            .grid-container { grid-template-columns: 1fr; } /* 1 per row tablet/mobile */
            .img-box { height: 400px; } /* bigger for mobile/tablet */
            .details h3 { font-size: 1.5rem; }
            .details p { font-size: 1.1rem; }
            .details div { font-size: 1.3rem; }
            .rent-btn { padding: 12px; font-size: 1.1rem; }
        }

        @media(max-width: 768px){
            body { padding: 15px; }
            .img-box { height: 450px; }
            .details h3 { font-size: 1.6rem; }
            .details p { font-size: 1.2rem; }
            .details div { font-size: 1.4rem; }
            .rent-btn { padding: 14px; font-size: 1.2rem; }
        }

        @media(max-width: 480px){
            .img-box { height: 500px; }
            .details h3 { font-size: 1.7rem; }
            .details p { font-size: 1.3rem; }
            .details div { font-size: 1.5rem; }
            .rent-btn { padding: 16px; font-size: 1.3rem; }
        }
    </style>
</head>
<body>

    <!-- RETURN BUTTON -->
    <a href="index.php" class="return-btn"><i class="fas fa-arrow-left"></i> Return</a>

    <div class="date-filter-box">
        <h3><i class="fas fa-search"></i> Check Availability for Your Trip</h3>
        <form action="items.php" method="GET">
            <input type="hidden" name="cat" value="<?php echo $cat_id; ?>">
            <label>Select Date: </label>
            <input type="date" name="check_date" id="checkDate" 
                   value="<?php echo $search_date; ?>" required>
            <button type="submit" class="btn-check">Check Availability</button>
            <?php if($search_date): ?>
                <a href="items.php?cat=<?php echo $cat_id; ?>" style="color: #94a3b8; margin-left: 10px; font-size: 14px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="grid-container">
        <?php while($row = $items_res->fetch_assoc()): 
            $item_id = $row['id'];
            $is_available = true;

            if ($search_date != '') {
                $check_sql = "SELECT * FROM bookings 
                              WHERE item_id = $item_id 
                              AND '$search_date' BETWEEN start_date AND end_date";
                $check_res = $conn->query($check_sql);
                if ($check_res->num_rows > 0) {
                    $is_available = false;
                }
            }
        ?>

        <div class="card <?php echo $is_available ? '' : 'unavailable'; ?>">
            
            <div class="status-badge <?php echo $is_available ? 'bg-available' : 'bg-unavailable'; ?>">
                <?php echo $is_available ? 'Available' : 'Booked Out'; ?>
            </div>

            <div class="img-box">
                <img src="images/<?php echo $row['image']; ?>" alt="gear">
            </div>

            <div class="details">
                <h3><?php echo $row['item_name']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <div>Rs. <?php echo $row['price_per_day']; ?> / day</div>
                <br>
                <?php if($is_available): ?>
                    <a href="item_details.php?id=<?php echo $row['id']; ?>" class="rent-btn">Book Now</a>
                <?php else: ?>
                    <button class="rent-btn" disabled>Unavailable</button>
                <?php endif; ?>
            </div>
        </div>

        <?php endwhile; ?>
    </div>

    <script>
        // Minimum date = today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('checkDate').setAttribute('min', today);
    </script>
</body>
</html>