<?php
session_start();
include 'db.php';

// User login wela nathi nam kelinma login ekata yawanawa
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cart eke badu thiyeda balamu
if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
    
    foreach($_SESSION['cart'] as $item){
        $item_id = $item['item_id'];
        $start = $item['start'];
        $end = $item['end'];

        // Dawas gana saha mulu gana hadamu
        $res = $conn->query("SELECT price_per_day FROM items WHERE id = $item_id");
        $row = $res->fetch_assoc();
        
        $d1 = strtotime($start);
        $d2 = strtotime($end);
        $days = ceil(abs($d2 - $d1) / 86400) + 1;
        $total = $row['price_per_day'] * $days;

        // Booking eka DATABASE ekata save karamu
        $sql = "INSERT INTO bookings (user_id, item_id, start_date, end_date, total_price, status) 
                VALUES ('$user_id', '$item_id', '$start', '$end', '$total', 'Confirmed')";
        
        $conn->query($sql);
    }

    // Booking iwara nisa Cart eka clear karamu
    unset($_SESSION['cart']);
    
    // User wa My Bookings page ekata yawanawa alert ekak ekka
    echo "<script>
            alert('Booking Successful! Your gear is reserved.'); 
            window.location.href='my_bookings.php';
          </script>";
} else {
    header("Location: index.php");
}
?>