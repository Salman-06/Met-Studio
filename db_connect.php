<?php
// db_connect.php
// Suppress error reporting for production environment

$servername = "localhost";
$username = "root";
$password = ""; // Your database password
$dbname = "met_studio"; // Corrected database name to match initial setup

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Log the error for debugging
    error_log("Connection failed: " . $conn->connect_error, 0);

    // Check if it's an AJAX request or an API call to api.php
    // This condition is crucial to ensure JSON output for API calls
    // Determine if the current request is for an API endpoint or a page that expects JSON on error
    $is_api_request = strpos($_SERVER['REQUEST_URI'], 'api.php') !== false;
    $is_client_dashboard_request = strpos($_SERVER['SCRIPT_NAME'], 'client_dashboard.php') !== false;

    if ($is_api_request || $is_client_dashboard_request) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Database connection failed. Please try again later.']);
    } else {
        // For regular page loads, display a user-friendly message
        die("<h1>Site is currently unavailable. Please try again later.</h1>");
    }
    exit(); // Terminate script execution immediately
}