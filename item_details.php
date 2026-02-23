<?php 
// 1. Database connection eka gannawa
include 'db.php'; 

// 2. URL eken ena Item ID eka gannawa
if(isset($_GET['id'])) {
    $id = $_GET['id']; 
    $res = $conn->query("SELECT * FROM items WHERE id = $id");
    
    // 3. Item eka thiyeda balala data gannawa
    if($res->num_rows > 0) {
        $item = $res->fetch_assoc();
    } else {
        die("Item not found!");
    }
} else {
    die("No item ID specified!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $item['item_name']; ?> | Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ================= GLOBAL ================= */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f172a;
            color: #fff;
            line-height: 1.6;
            padding: 50px 20px;
        }

        /* ================= CONTAINER ================= */
        .container {
            display: flex;
            flex-wrap: wrap;
            max-width: 950px;
            width: 100%;
            background: #1e293b;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            margin: 0 auto;
        }

        /* ================= IMAGE SECTION ================= */
        .details-img {
            flex: 1 1 400px;
            min-width: 300px;
            max-height: 500px;
            overflow: hidden;
        }
        .details-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .details-img img:hover { transform: scale(1.05); }

        /* ================= CONTENT ================= */
        .content {
            flex: 1 1 400px;
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .content h2 { font-size: 2rem; margin-bottom: 15px; color: #f1f5f9; }
        .content p { color: #94a3b8; margin-bottom: 25px; }

        /* ================= PRICE ================= */
        .price-tag {
            font-size: 1.5rem;
            color: #27ae60;
            font-weight: 700;
            margin-bottom: 25px;
        }
        .price-tag small { font-size: 0.8rem; color: #ccc; }

        /* ================= FORM ================= */
        form label { font-size: 0.9rem; color: #94a3b8; margin-top: 15px; display: block; }
        form input[type="date"] {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 10px;
            border: 1px solid #334155;
            background: #0f172a;
            color: #fff;
            color-scheme: dark; /* Calendar eka dark mode wenna */
            font-size: 1rem;
            cursor: pointer;
            transition: 0.2s;
        }
        form input[type="date"]:focus { border-color: #27ae60; outline: none; }

        /* ================= BUTTON ================= */
        .rent-now-btn {
            width: 100%;
            padding: 15px;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 10px;
            margin-top: 30px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .rent-now-btn:hover { background: #2ecc71; transform: translateY(-3px); }


        /* Item Details Page Styles */
.container { 
    display: flex; 
    flex-wrap: wrap; /* Mobile waladi paththata yanna */
    gap: 50px; 
    background: #1e293b; 
    padding: 40px; 
    border-radius: 30px; 
    align-items: center; 
    margin-top: 30px;
}

/* Image Side */
.image-side { 
    flex: 1; 
    min-width: 300px;
    height: 400px; /* Lokuwata penna height ekak damma */
    background: #0f172a; 
    border-radius: 20px; 
    padding: 20px; 
    display: flex; 
    justify-content: center; 
    align-items: center;
}

.image-side img { 
    max-width: 100%; 
    max-height: 100%; 
    object-fit: contain; /* Meka thamai item eka full pennana magic eka */
}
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

/* Info Side */
.info-side { flex: 1; min-width: 300px; }
.info-side h1 { font-size: 2.8rem; margin-bottom: 10px; color: #fff; }
.info-side .price { font-size: 2rem; color: #27ae60; font-weight: 800; margin-bottom: 20px; }
.info-side .desc { color: #94a3b8; line-height: 1.8; font-size: 1rem; margin-bottom: 30px; }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 900px) {
            .container { flex-direction: column; }
            .details-img { max-height: 400px; }
            .content { padding: 30px 20px; }
        }
    </style>
</head>
<body>

<!-- RETURN BUTTON -->
    <a href="index.php" class="return-btn"><i class="fas fa-arrow-left"></i> Return</a>

<div class="container">
    <div class="details-img">
        <img src="images/<?php echo $item['image']; ?>" alt="gear">
    </div>
    <div class="content">
        <h2><?php echo $item['item_name']; ?></h2>
        <p><?php echo $item['description']; ?></p>
        
        <div class="price-tag">
            Rs. <?php echo number_format($item['price_per_day'], 2); ?> 
            <small>/ per day</small>
        </div>
        
        <form action="cart_process.php" method="POST" id="rentalForm">
            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
            
            <label><i class="fas fa-calendar-plus"></i> Rental Start Date:</label>
            <input type="date" name="start_date" id="startDate" required onchange="setEndDate()">
            
            <label><i class="fas fa-calendar-check"></i> Rental End Date:</label>
            <input type="date" name="end_date" id="endDate" required>
            
            <button type="submit" name="add_to_cart" class="rent-now-btn">
                Add to Cart & Check Out 🛒
            </button>
        </form>
    </div>
</div>

<script>
    // 1. Ada dawasata kalin dates select karanna bari wenna hadamu
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('startDate').setAttribute('min', today);

    function setEndDate() {
        const startDateValue = document.getElementById('startDate').value;
        const endDateInput = document.getElementById('endDate');
        
        // 2. End date eka start date ekata kalin wenna ba
        endDateInput.setAttribute('min', startDateValue);
        
        // 3. Start date eka wenas kaloth end date eka reset karanawa
        if (endDateInput.value && endDateInput.value < startDateValue) {
            endDateInput.value = startDateValue;
        }
    }
</script>

</body>
</html>