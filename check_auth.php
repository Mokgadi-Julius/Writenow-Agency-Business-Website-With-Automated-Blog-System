<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// If authenticated, include the requested file
$file = $_GET['file'];
if (file_exists("admin/$file")) {
    include "admin/$file";
} else {
    echo "File not found.";
}
?>