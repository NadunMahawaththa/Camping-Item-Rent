<?php
include 'db.php';
session_start();

// Admin ද නැද්ද කියලා බලනවා
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id'])) {
    $cat_id = $_GET['id'];

    // 1. Mulinma me category ekata thiyena items delete karanna ona (Foreign key error ena nisa)
    // Nathnam items wala category_id eka NULL karanna ona.
    // Api lesi wenna me category eke items okkoma delete karamu:
    $conn->query("DELETE FROM items WHERE category_id = $cat_id");

    // 2. Dan Category eka delete karamu
    $sql = "DELETE FROM categories WHERE id = $cat_id";

    if ($conn->query($sql) === TRUE) {
        // Wade hari nam dashboard ekata yawanna
        header("Location: admin_dashboard.php?msg=Category Deleted");
    } else {
        echo "Error deleting category: " . $conn->error;
    }
} else {
    header("Location: admin_dashboard.php");
}
?>