<?php

use router\Router;

require __DIR__ . '/vendor/autoload.php';

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

try {
    Router::getInstance()->run();
} catch (Throwable $ex) {
    echo json_encode(['code' => $ex->getCode(), 'message' => $ex->getMessage()]);
    http_response_code($ex->getCode());
}