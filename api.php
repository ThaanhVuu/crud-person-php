<?php

use baitap\Controller;
use baitap\Service;

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/Service.php';
require_once __DIR__ . '/Model.php';

$env = parse_ini_file(__DIR__ . '/.env');

$controller = new Controller(
    new Service(
        new Mysqli(
            $env['DB_HOST'],
            $env['DB_USERNAME'],
            $env['DB_PASSWORD'],
            $env['DB_NAME'],
            $env['DB_PORT']
        )
    )
);

// Đọc request
$method = $_SERVER['REQUEST_METHOD']; // GET, POST, PUT, DELETE
$path = $_GET['path'] ?? '';
$parts = explode('/', trim($path, '/'));

// Nếu có body thì đọc
$input = json_decode(file_get_contents("php://input"), true);

// Router RESTful
if ($parts[0] === 'persons') {
    switch ($method) {
        case 'GET':
            if (isset($parts[1]) && is_numeric($parts[1])) {
                // GET /persons/{id}
                $id = (int)$parts[1];
                $controller->handleRequest('getPersonById', $id);
            } elseif (isset($parts[1]) && ($parts[1] === "count")) {
                //GET /persons/count?limit=10
                $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
                $controller->handleRequest('countPage', null, null, $limit);
            } else {
                // GET /persons?page=1&limit=10
                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
                $controller->handleRequest('list', null, $page, $limit);
            }
            break;

        case 'POST':
            // POST /persons
            $controller->handleRequest('create', $input);
            break;

        case 'PUT':
            if (isset($parts[1]) && is_numeric($parts[1])) {
                // PUT /persons/{id}
                $input['id'] = (int)$parts[1];
                $controller->handleRequest('update', $input);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Missing ID for update']);
            }
            break;

        case 'DELETE':
            if (isset($parts[1]) && is_numeric($parts[1])) {
                // DELETE /persons/{id}
                $id = (int)$parts[1];
                $controller->handleRequest('delete', $id);
            } else {
                http_response_code(400);
                echo json_encode(['error' => 'Missing ID for delete']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
}
