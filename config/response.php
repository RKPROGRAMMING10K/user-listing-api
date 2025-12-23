<?php

/**
 * API Response Helper
 * 
 * Standardized JSON response formatting for the API
 */

/**
 * Send JSON Response
 * 
 * @param int $statusCode HTTP status code
 * @param bool $success Success flag
 * @param string $message Response message
 * @param array|null $data Response data
 */
function sendResponse($statusCode, $success, $message, $data = null)
{
    // Set response headers
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code($statusCode);

    // Build response array
    $response = [
        'success' => $success,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s'),
    ];

    // Add data if provided
    if ($data !== null) {
        $response['data'] = $data;
        $response['count'] = is_array($data) ? count($data) : 0;
    }

    // Output JSON response
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Send Success Response
 */
function sendSuccess($message, $data = null)
{
    sendResponse(200, true, $message, $data);
}

/**
 * Send Error Response
 */
function sendError($statusCode, $message)
{
    sendResponse($statusCode, false, $message);
}
