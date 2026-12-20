<?php
session_start();
/* =========================
   DESTROY ADMIN SESSION
========================= */
$_SESSION = array();
session_destroy();
/* =========================
   GO TO ADMIN LOGIN
========================= */
header("Location: admin_login.php");
exit();
?>
