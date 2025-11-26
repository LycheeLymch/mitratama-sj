<?php
/**
 * Authentication Functions
 * Admin Panel - Mitratama Servisindo Jaya
 */

session_start();

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        // Save current URL for redirect after login
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
}

// Get current admin info
function getCurrentAdmin() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $adminId = $_SESSION['admin_id'];
    
    $stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM admins WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $admin;
}

// Login function
function login($username, $password) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT id, username, email, password, full_name, role FROM admins WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            // Update last login
            $updateStmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $updateStmt->bind_param("i", $admin['id']);
            $updateStmt->execute();
            $updateStmt->close();
            
            // Set session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['admin_name'] = $admin['full_name'];
            
            // Log activity
            logActivity($admin['id'], 'login', null, null, 'Admin logged in');
            
            $stmt->close();
            $conn->close();
            
            return true;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return false;
}

// Logout function
function logout() {
    if (isLoggedIn()) {
        logActivity($_SESSION['admin_id'], 'logout', null, null, 'Admin logged out');
    }
    
    session_unset();
    session_destroy();
    
    header('Location: login.php');
    exit;
}

// Log activity
function logActivity($adminId, $action, $tableName = null, $recordId = null, $description = null) {
    $conn = getDBConnection();
    
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO system_logs (admin_id, action, table_name, record_id, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $adminId, $action, $tableName, $recordId, $description, $ipAddress, $userAgent);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

// Check if user is super admin
function isSuperAdmin() {
    return isLoggedIn() && isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'super_admin';
}

// Require super admin
function requireSuperAdmin() {
    requireLogin();
    if (!isSuperAdmin()) {
        header('Location: dashboard.php');
        exit;
    }
}
?>

