<?php

/**
 * Users API Endpoint
 * 
 * RESTful API endpoint for retrieving user list
 * Method: GET
 * Returns: JSON response with user data
 */

// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors to client

// Include required files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/response.php';
require_once __DIR__ . '/../models/User.php';

// Set headers for CORS and JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError(405, 'Method not allowed. Only GET requests are supported.');
}

try {
    // Get database connection
    $db = getDatabaseConnection();

    // Create User model instance
    $userModel = new User($db);

    // Check if status filter is provided
    $status = isset($_GET['status']) ? trim($_GET['status']) : null;

    // Fetch users based on filter
    if ($status && in_array($status, ['active', 'inactive', 'pending'])) {
        $users = $userModel->getUsersByStatus($status);
        $message = "Users retrieved successfully (filtered by status: $status)";
    } else {
        $users = $userModel->getAllUsers();
        $message = "Users retrieved successfully";
    }

    // Check if users array is empty
    if (empty($users)) {
        sendSuccess("No users found", []);
    } else {
        sendSuccess($message, $users);
    }
} catch (PDOException $e) {
    // Database connection error
    sendError(500, 'Database connection error. Please try again later.');
} catch (Exception $e) {
    // General error
    sendError(500, 'An error occurred while processing your request.');
}
