<?php

/**
 * Create User API Endpoint
 * 
 * RESTful API endpoint for creating a new user
 * Method: POST
 * Returns: JSON response with created user data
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
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError(405, 'Method not allowed. Only POST requests are supported.');
}

try {
    // Get raw POST data
    $rawData = file_get_contents('php://input');

    // Check if data is empty
    if (empty($rawData)) {
        sendError(400, 'No data provided. Please send user data in JSON format.');
    }

    // Parse JSON data
    $data = json_decode($rawData, true);

    // Check if JSON is valid
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendError(400, 'Invalid JSON format: ' . json_last_error_msg());
    }

    // Validate required fields
    if (empty($data['name'])) {
        sendError(400, 'Name field is required.');
    }

    if (empty($data['email'])) {
        sendError(400, 'Email field is required.');
    }

    // Validate email format
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        sendError(400, 'Invalid email format.');
    }

    // Get database connection
    $db = getDatabaseConnection();

    // Create User model instance
    $userModel = new User($db);

    // Create new user
    $newUser = $userModel->createUser($data);

    // Send success response with created user data
    http_response_code(201); // Created
    sendSuccess('User created successfully', $newUser);
} catch (PDOException $e) {
    // Database connection error
    sendError(500, 'Database connection error. Please try again later.');
} catch (Exception $e) {
    // Handle specific errors
    $errorMessage = $e->getMessage();

    if (strpos($errorMessage, 'Email already exists') !== false) {
        sendError(409, $errorMessage); // Conflict
    } elseif (strpos($errorMessage, 'required') !== false) {
        sendError(400, $errorMessage); // Bad Request
    } else {
        sendError(500, 'An error occurred while creating the user.');
    }
}
