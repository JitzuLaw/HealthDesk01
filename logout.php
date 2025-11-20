<?php
session_start();
session_unset();
session_destroy();

// Optional: to prevent session reuse
setcookie(session_name(), '', time() - 3600, '/');

header("Location: index.php");
exit;
?>
