<?php
// 1. Mulinma error pennana kalla on karamu mokada wenne balanna
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// 2. ID eka enawada balamu
if(isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    
    // 3. Query eka lassanata hadamu
    $sql = "SELECT b.*, u.username, u.email, i.item_name, i.price_per_day 
            FROM bookings b 
            JOIN users u ON b.user_id = u.id 
            JOIN items i ON b.item_id = i.id 
            WHERE b.id = $booking_id";

    $res = $conn->query($sql);

    if($res && $res->num_rows > 0) {
        $data = $res->fetch_assoc();
        
        // Dates calculation
        $start = new DateTime($data['start_date']);
        $end = new DateTime($data['end_date']);
        $days = $start->diff($end)->days + 1;
        $total = $days * $data['price_per_day'];
    } else {
        // Data nathnam meka pennanawa
        die("Booking Data Not Found in Database for ID: " . $booking_id);
    }
} else {
    die("No ID passed to the invoice page!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?php echo $booking_id; ?></title>
    <style>
        body { font-family: sans-serif; padding: 50px; background: #fff; color: #333; }
        .invoice-box { border: 1px solid #eee; padding: 30px; max-width: 700px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #27ae60; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #f4f4f4; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .total { text-align: right; font-size: 20px; font-weight: bold; margin-top: 20px; color: #27ae60; }
        .btn { background: #27ae60; color: white; padding: 10px; border: none; cursor: pointer; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div style="text-align:center;">
        <button onclick="window.print()" class="btn">Print / Save as PDF</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <h1>CAMP-RENT</h1>
            <p>Invoice No: #INV-<?php echo $booking_id; ?></p>
        </div>

        <p><strong>Customer:</strong> <?php echo $data['username']; ?> (<?php echo $data['email']; ?>)</p>
        <p><strong>Rental Period:</strong> <?php echo $data['start_date']; ?> to <?php echo $data['end_date']; ?> (<?php echo $days; ?> Days)</p>

        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price/Day</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $data['item_name']; ?></td>
                    <td>Rs. <?php echo $data['price_per_day']; ?></td>
                    <td>Rs. <?php echo number_format($total, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Grand Total: Rs. <?php echo number_format($total, 2); ?>
        </div>
    </div>

</body>
</html>