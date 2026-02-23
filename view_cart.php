<?php
session_start();
include 'db.php';

/* ================= REMOVE ITEM ================= */
if(isset($_GET['remove'])){
    $id_to_remove = intval($_GET['remove']);
    
    if(isset($_SESSION['cart'][$id_to_remove])){
        unset($_SESSION['cart'][$id_to_remove]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index
    }
    
    header("Location: view_cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart | CAMPRENT</title>

    <!-- Font Awesome (for trash icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { 
            background: #0f172a; 
            color: white; 
            font-family: 'Poppins', sans-serif; 
            padding: 50px 10%; 
        }

        h1 span { color: #38bdf8; }

        .cart-table { 
            width: 100%; 
            border-collapse: collapse; 
            background: #1e293b; 
            border-radius: 20px; 
            overflow: hidden; 
        }

        th, td { 
            padding: 20px; 
            text-align: left; 
            border-bottom: 1px solid #334155; 
        }

        th { background: #0f172a; }

        .total-box { 
            margin-top: 30px; 
            text-align: right; 
            background: #1e293b; 
            padding: 20px; 
            border-radius: 15px; 
        }

        .checkout-btn { 
            background: #27ae60; 
            color: white; 
            padding: 12px 30px; 
            border: none; 
            border-radius: 50px; 
            text-decoration: none; 
            font-weight: bold; 
            display: inline-block; 
            margin-top: 15px; 
        }

        .remove-link{
            color: #ff4757; 
            text-decoration: none; 
            font-weight: bold;
        }

        .empty { 
            text-align: center; 
            padding: 50px; 
        }

        a { color: #38bdf8; text-decoration: none; }
    </style>
</head>
<body>

<h1>Your Adventure <span>Cart 🛒</span></h1>

<?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>

<table class="cart-table">
    <tr>
        <th>Item</th>
        <th>Dates</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>

<?php
$grand_total = 0;

foreach($_SESSION['cart'] as $key => $cart_item):

    $id = intval($cart_item['item_id']);
    $res = $conn->query("SELECT * FROM items WHERE id = $id");

    if(!$res || $res->num_rows == 0) continue;

    $row = $res->fetch_assoc();

    // Calculate days
    $d1 = strtotime($cart_item['start']);
    $d2 = strtotime($cart_item['end']);
    $days = ceil(abs($d2 - $d1) / 86400) + 1;

    $subtotal = $row['price_per_day'] * $days;
    $grand_total += $subtotal;
?>

<tr>
    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
    <td><?php echo htmlspecialchars($cart_item['start']); ?></td>
    <td>Rs. <?php echo $subtotal; ?></td>
    <td>
        <a href="view_cart.php?remove=<?php echo $key; ?>" 
           class="remove-link"
           onclick="return confirm('Remove this item?')">
           <i class="fas fa-trash"></i> Remove
        </a>
    </td>
</tr>

<?php endforeach; ?>

</table>

<div class="total-box">
    <h3>Total Amount: Rs. <?php echo $grand_total; ?></h3>

    <?php if(!isset($_SESSION['user_id'])): ?>
        <p style="color: #ff9f43;">* Please Login to confirm your booking.</p>
        <a href="login.php" class="checkout-btn">Login to Checkout</a>
    <?php else: ?>
        <a href="checkout_confirm.php" class="checkout-btn">Confirm Booking</a>
    <?php endif; ?>
</div>

<p style="margin-top: 20px;">
    <a href="index.php">+ Add More Gear</a>
</p>

<?php else: ?>

<div class="empty">
    <h2>Your cart is empty!</h2>
    <a href="index.php" class="checkout-btn">Browse Gear</a>
</div>

<?php endif; ?>

</body>
</html>