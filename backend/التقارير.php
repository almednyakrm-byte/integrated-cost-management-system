<?php
require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Check if user is admin
$is_admin = $user['role'] == 'admin';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method == 'GET') {
    // Get report ID from URL parameter
    $report_id = $_GET['id'] ?? null;

    // Check if report ID is provided
    if (!$report_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Report ID is required']);
        exit;
    }

    // Prepare SQL query to select report
    $stmt = $pdo->prepare('SELECT * FROM reports WHERE id = :id');
    $stmt->bindParam(':id', $report_id);
    $stmt->execute();

    // Fetch report data
    $report = $stmt->fetch();

    // Check if report exists
    if (!$report) {
        http_response_code(404);
        echo json_encode(['error' => 'Report not found']);
        exit;
    }

    // Return report data
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($report);
}

// Handle POST request
elseif ($method == 'POST') {
    // Read report data from request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate report data
    if (!isset($data['title']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report data']);
        exit;
    }

    // Sanitize report data
    $title = $pdo->quote($data['title']);
    $description = $pdo->quote($data['description']);

    // Prepare SQL query to insert report
    $stmt = $pdo->prepare('INSERT INTO reports (title, description) VALUES (:title, :description)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Get report ID
    $report_id = $pdo->lastInsertId();

    // Return report ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $report_id]);
}

// Handle PUT request
elseif ($method == 'PUT') {
    // Get report ID from URL parameter
    $report_id = $_GET['id'] ?? null;

    // Check if report ID is provided
    if (!$report_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Report ID is required']);
        exit;
    }

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Read report data from request body
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate report data
    if (!isset($data['title']) || !isset($data['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid report data']);
        exit;
    }

    // Sanitize report data
    $title = $pdo->quote($data['title']);
    $description = $pdo->quote($data['description']);

    // Prepare SQL query to update report
    $stmt = $pdo->prepare('UPDATE reports SET title = :title, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $report_id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Report updated successfully']);
}

// Handle DELETE request
elseif ($method == 'DELETE') {
    // Get report ID from URL parameter
    $report_id = $_GET['id'] ?? null;

    // Check if report ID is provided
    if (!$report_id) {
        http_response_code(400);
        echo json_encode(['error' => 'Report ID is required']);
        exit;
    }

    // Check if user is admin
    if (!$is_admin) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query to delete report
    $stmt = $pdo->prepare('DELETE FROM reports WHERE id = :id');
    $stmt->bindParam(':id', $report_id);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Report deleted successfully']);
}