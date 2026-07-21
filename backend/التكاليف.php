<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    'GET' => [
        '/costs' => function () {
            $stmt = $pdo->prepare('SELECT * FROM التكاليف');
            $stmt->execute();
            $costs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($costs);
        },
        '/costs/:id' => function ($id) {
            $stmt = $pdo->prepare('SELECT * FROM التكاليف WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $cost = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$cost) {
                http_response_code(404);
                echo json_encode(['error' => 'Cost not found']);
            } else {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($cost);
            }
        }
    ],
    'POST' => [
        '/costs' => function () {
            // Validate input
            if (!isset($input['name']) || !isset($input['amount'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input']);
                exit;
            }

            // Sanitize input
            $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
            $amount = filter_var($input['amount'], FILTER_SANITIZE_NUMBER_INT);

            // Insert cost
            $stmt = $pdo->prepare('INSERT INTO التكاليف (name, amount) VALUES (:name, :amount)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':amount', $amount);
            $stmt->execute();

            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Cost created successfully']);
        }
    ],
    'PUT' => [
        '/costs/:id' => function ($id) {
            // Validate input
            if (!isset($input['name']) || !isset($input['amount'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Invalid input']);
                exit;
            }

            // Sanitize input
            $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
            $amount = filter_var($input['amount'], FILTER_SANITIZE_NUMBER_INT);

            // Check if user is admin
            if ($_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Update cost
            $stmt = $pdo->prepare('UPDATE التكاليف SET name = :name, amount = :amount WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':amount', $amount);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Cost updated successfully']);
        }
    ],
    'DELETE' => [
        '/costs/:id' => function ($id) {
            // Check if user is admin
            if ($_SESSION['user_role'] !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden']);
                exit;
            }

            // Delete cost
            $stmt = $pdo->prepare('DELETE FROM التكاليف WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Cost deleted successfully']);
        }
    ]
];

// Get route
$method = $_SERVER['REQUEST_METHOD'];
$route = $_SERVER['REQUEST_URI'];

// Parse route
$parts = explode('/', $route);
$parts = array_filter($parts);
$parts = array_map('trim', $parts);

// Get route parameters
$parameters = [];
foreach ($parts as $part) {
    if (strpos($part, ':') === 0) {
        $parameters[] = substr($part, 1);
    }
}

// Get route
$parts = array_slice($parts, 0, -count($parameters));
$route = implode('/', $parts);

// Get route handler
if (isset($routes[$method][$route])) {
    $handler = $routes[$method][$route];
    if (count($parameters) > 0) {
        $handler = $handler(...$parameters);
    }
    $handler();
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);
}