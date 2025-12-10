<?php
session_start();      // Session start
session_destroy();    // Sab session data delete
header("Location: ../../frontend/index.php");  // Redirect to frontend homepage
exit;
?>
