<?php
session_start();

if(isset($_POST['add_to_cart'])){
    $item_id = $_POST['item_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    // Dates check karamu (End date eka start date ekata passe wenna ona)
    if(strtotime($start_date) > strtotime($end_date)){
        echo "<script>alert('End date must be after Start date!'); window.history.back();</script>";
        exit();
    }

    // Cart eka nathi nam aluthin hadamu
    if(!isset($_SESSION['cart'])){
        $_SESSION['cart'] = array();
    }

    // Item eka cart ekata add karamu
    $cart_item = array(
        'item_id' => $item_id,
        'start' => $start_date,
        'end' => $end_date
    );

    $_SESSION['cart'][] = $cart_item;

    // Cart page ekata yawanawa
    header("Location: view_cart.php");
}
?>