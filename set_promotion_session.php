<?php
session_start();
$_SESSION['promotionSubmitted'] = true;
echo json_encode(['success' => true]);
?>