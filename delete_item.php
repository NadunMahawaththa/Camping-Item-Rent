<?php
include 'db.php';
$id = $_GET['id'];

// Item eka delete karana query eka
$conn->query("DELETE FROM items WHERE id = $id");

// Ayeth dashboard ekatama yawanna
header("Location: admin_dashboard.php");
?>