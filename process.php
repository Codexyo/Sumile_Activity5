<?php

// Mock database (array only)
$users = [
    1 => ["name" => "Alice Smith", "role" => "Web Developer"],
    2 => ["name" => "Bob Johnson", "role" => "UI/UX Designer"],
    3 => ["name" => "Charlie Brown", "role" => "System Architect"]
];

// Set JSON response
header('Content-Type: application/json');

// Get ID from request
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Return data
if (isset($users[$id])) {
    echo json_encode($users[$id]);
} else {
    echo json_encode(["error" => "User not found"]);
}

?>