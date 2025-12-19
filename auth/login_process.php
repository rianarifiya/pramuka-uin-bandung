<?php
/**
 * Login Process Handler
 * This is a placeholder for future database integration
 */
session_start();

// For now, just set session variables to allow access
// In the future, this will validate against a database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Placeholder validation - replace with database check later
    // For demo purposes, any email/password combination will work
    if (!empty($email) && !empty($password)) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_email'] = $email;
        
        // Check if user is admin (placeholder logic)
        // In the future, check user role from database
        if ($email === 'admin@pramuka.uin.ac.id') {
            $_SESSION['is_admin'] = true;
        } else {
            $_SESSION['is_admin'] = false;
        }
        
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['login_error'] = 'Email dan password harus diisi';
        header('Location: ../login.php');
        exit;
    }
} else {
    header('Location: ../login.php');
    exit;
}

