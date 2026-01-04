<?php
// Logout script for SIWES E-Logbook System
require_once '../config/config.php';
session_start();
session_destroy();
header('Location: ' . BASE_URL . 'public/login.php');
exit;
?>
