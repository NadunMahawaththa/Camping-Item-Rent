<?php
session_start();

// Session eke thiyena okkoma data clear karanawa
session_unset();

// Session eka sampurnayen nathi karanawa
session_destroy();

// Logout unata passe ayeth Home page (index.php) ekata yawannawa
header("Location: index.php");
exit();
?>