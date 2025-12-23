<?php

/**
 * Delete User API Endpoint
 * 
 * RESTful API endpoint for deleting a user
 * Method: DELETE
 * Returns: JSON response with deletion status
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
header('Access-Control-Allow-Methods: DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow DELETE requests
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    sendError(405, 'Method not allowed. Only DELETE requests are supported.');
}

try {
    // Get user ID from query parameter
    $userId = isset($_GET['id']) ? trim($_GET['id']) : null;

    // Check if ID is provided
    if (empty($userId)) {
        sendError(400, 'User ID is required. Use ?id=USER_ID');
    }

    // Validate ID is numeric
    if (!is_numeric($userId) || $userId <= 0) {
        sendError(400, 'Invalid user ID. ID must be a positive number.');
    }

    // Get database connection
    $db = getDatabaseConnection();

    // Create User model instance
    $userModel = new User($db);

    // Delete user
    $userModel->deleteUser((int)$userId);

    // Send success response
    sendSuccess('User deleted successfully', ['id' => (int)$userId]);
} catch (PDOException $e) {
    // Database connection error
    sendError(500, 'Database connection error. Please try again later.');
} catch (Exception $e) {
    // Handle specific errors
    $errorMessage = $e->getMessage();

    if (strpos($errorMessage, 'User not found') !== false) {
        sendError(404, $errorMessage); // Not Found
    } else {
        sendError(500, 'An error occurred while deleting the user.');
    }
}
