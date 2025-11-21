<?php
session_start();
include 'connect.php';
session_destroy();
session_abort();
header("Location: login.php");
exit;
?>
