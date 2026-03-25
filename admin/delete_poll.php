<?php
require_once '../config/db.php';

// Security: Only Admins can delete
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access.");
}

// Check CSRF token
if (!isset($_GET['token']) || !verify_csrf_token($_GET['token'])) {
    set_flash_message('error', 'Invalid security token for deletion.');
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['id'])) {
    $poll_id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM polls WHERE id = ?");
    $stmt->bind_param("i", $poll_id);
    
    if ($stmt->execute()) {
        set_flash_message('success', 'Poll permanently deleted.');
    } else {
        set_flash_message('error', 'Failed to delete poll.');
    }
}
header("Location: dashboard.php");
exit();
?>