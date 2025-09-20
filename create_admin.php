<?php
require_once '../config.php';  // This includes your database connection

// Admin user details
$username = 'admin';
$password = 'Mokg@di01';
$role = 'admin';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// First, check if admin already exists
$check_sql = "SELECT id FROM users WHERE username = ?";
$check_stmt = $pdo->prepare($check_sql);
$check_stmt->execute([$username]);

if ($check_stmt->fetch()) {
    echo "Admin user already exists. Updating password...<br>";
    
    // Update existing admin
    $update_sql = "UPDATE users SET password = ? WHERE username = ?";
    $update_stmt = $pdo->prepare($update_sql);
    
    if ($update_stmt->execute([$hashed_password, $username])) {
        echo "Admin password updated successfully!<br>";
        echo "Username: " . $username . "<br>";
        echo "Password: " . $password . "<br>";
    } else {
        echo "Error updating admin password.<br>";
    }
} else {
    echo "Creating new admin user...<br>";
    
    // Insert new admin user
    $insert_sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
    $insert_stmt = $pdo->prepare($insert_sql);
    
    if ($insert_stmt->execute([$username, $hashed_password, $role])) {
        echo "Admin user created successfully!<br>";
        echo "Username: " . $username . "<br>";
        echo "Password: " . $password . "<br>";
    } else {
        echo "Error creating admin user.<br>";
    }
}

// Show the hashed password for verification
echo "<br>Hashed password in database: " . $hashed_password;
?>