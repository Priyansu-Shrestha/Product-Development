<?php
/**
 * Services API Endpoint
 * GET /api/services.php
 */

require_once __DIR__ . '/config.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Fetch all services
    $db = Database::getInstance()->connect();
    
    $result = $db->query("
        SELECT id, title, description, icon, features, created_at
        FROM services
        ORDER BY created_at ASC
    ");

    if (!$result) {
        Logger::error('Database error: ' . $db->error);
        Response::error('Database error', 500);
    }

    $services = [];
    while ($row = $result->fetch_assoc()) {
        $row['features'] = json_decode($row['features'], true);
        $services[] = $row;
    }

    Response::success($services, 'Services fetched successfully');

} elseif ($method === 'POST') {
    // Create new service (admin only)
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        Response::error('Invalid JSON data', 400);
    }

    $sanitized = Security::sanitize($data);
    
    $db = Database::getInstance()->connect();
    
    $stmt = $db->prepare("
        INSERT INTO services (title, description, icon, features, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");

    if (!$stmt) {
        Logger::error('Database error: ' . $db->error);
        Response::error('Database error', 500);
    }

    $features = json_encode($sanitized['features'] ?? []);

    $stmt->bind_param(
        'ssss',
        $sanitized['title'],
        $sanitized['description'],
        $sanitized['icon'],
        $features
    );

    if (!$stmt->execute()) {
        Logger::error('Failed to insert service: ' . $stmt->error);
        Response::error('Failed to create service', 500);
    }

    $service_id = $stmt->insert_id;
    $stmt->close();

    Logger::info("New service created - ID: $service_id, Title: " . $sanitized['title']);

    Response::success(
        ['service_id' => $service_id],
        'Service created successfully',
        201
    );

} else {
    Response::error('Method Not Allowed', 405);
}

?>