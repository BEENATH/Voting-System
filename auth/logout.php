<?php
require_once '../config/db.php';

session_unset();
session_destroy();

// Restart session just to set flash message
session_start();
$_SESSION['flash_message'] = ['type' => 'success', 'text' => 'You have been successfully logged out.'];

header("Location: ../index.php");
exit();