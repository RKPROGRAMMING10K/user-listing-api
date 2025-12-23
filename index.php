<?php

/**
 * API Index - Welcome Page
 * 
 * Provides information about available API endpoints
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$apiInfo = [
    'api_name' => 'User Listing API',
    'version' => '1.0.0',
    'description' => 'Simple RESTful API for user management',
    'endpoints' => [
        [
            'path' => '/api/users.php',
            'method' => 'GET',
            'description' => 'Get all users',
            'example' => 'http://localhost:8000/api/users.php'
        ],
        [
            'path' => '/api/users.php?status=active',
            'method' => 'GET',
            'description' => 'Get users by status (active, inactive, pending)',
            'example' => 'http://localhost:8000/api/users.php?status=active'
        ],
        [
            'path' => '/api/create_user.php',
            'method' => 'POST',
            'description' => 'Create a new user',
            'example' => 'POST http://localhost:8000/api/create_user.php',
            'body' => [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'role' => 'user (optional: admin, user, moderator)',
                'status' => 'active (optional: active, inactive, pending)'
            ]
        ],
        [
            'path' => '/api/delete_user.php?id=1',
            'method' => 'DELETE',
            'description' => 'Delete a user by ID',
            'example' => 'DELETE http://localhost:8000/api/delete_user.php?id=1'
        ]
    ],
    'timestamp' => date('Y-m-d H:i:s')
];

echo json_encode($apiInfo, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
