<?php
$config = require __DIR__ . '/../config/db.php';

try {
    $pdo = new PDO($config['dsn'], $config['user'], $config['pass'], $config['options']);
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Simple request context
$request = [
    'method' => $_SERVER['REQUEST_METHOD'],
    'uri'    => strtok($_SERVER['REQUEST_URI'], '?'),
    'query'  => $_GET,
    'body'   => json_decode(file_get_contents('php://input'), true) ?? [],
    'headers'=> getallheaders(),
];

function json($data, int $status = 200, array $headers = []) {
    http_response_code($status);
    header('Content-Type: application/json');
    foreach ($headers as $k => $v) header("$k: $v");
    echo json_encode($data);
    exit;
}

function log_event(string $message, array $context = []) {
    $line = json_encode(['ts' => date('c'), 'msg' => $message, 'ctx' => $context]) . PHP_EOL;
    error_log($line, 3, __DIR__ . '/../runtime/app.log'); // ensure runtime/ exists and is writable
}
