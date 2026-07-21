<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/all' => 'getAll',
    '/create' => 'create',
    '/edit/:id' => 'edit',
    '/delete/:id' => 'delete',
);

// Route the request
$match = false;
foreach ($routes as $route => $method) {
    if (strpos($_SERVER['REQUEST_URI'], $route) !== false) {
        $match = true;
        break;
    }
}

if (!$match) {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
    exit;
}

// Call the corresponding method
$method = $routes[$_SERVER['REQUEST_URI']];
$method();

// Helper function to get all records
function getAll() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM التتبع');
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
}

// Helper function to create a new record
function create() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $name = $db->quote($input['name']);
    $description = $db->quote($input['description']);
    
    // Insert record
    $stmt = $db->prepare('INSERT INTO التتبع (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return created record
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $db->lastInsertId()));
}

// Helper function to edit an existing record
function edit($id) {
    global $db;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
    
    // Sanitize input
    $name = $db->quote($input['name']);
    $description = $db->quote($input['description']);
    
    // Update record
    $stmt = $db->prepare('UPDATE التتبع SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();
    
    // Return updated record
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record updated successfully'));
}

// Helper function to delete an existing record
function delete($id) {
    global $db;
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
    
    // Delete record
    $stmt = $db->prepare('DELETE FROM التتبع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Record deleted successfully'));
}