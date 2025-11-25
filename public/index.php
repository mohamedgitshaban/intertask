<?php
require __DIR__ . '/../src/bootstrap.php';
require __DIR__ . '/../src/controllers/ProductController.php';
require __DIR__ . '/../src/controllers/ReportController.php';
require __DIR__ . '/../src/controllers/SaleController.php';
$method = $request['method'];
$path   = rtrim($request['uri'], '/');

try {
    if ($method === 'GET' && $path === '/products') {
        (new ProductController($pdo))->index($request);
    } elseif ($method === 'POST' && $path === '/products') {
        (new ProductController($pdo))->store($request);
    } elseif ($method === 'GET' && $path === '/reports/top-selling') {
        (new ReportController($pdo))->topSelling($request);
    }elseif ($method === 'POST' && $path === '/sales') {
    (new SaleController($pdo))->store($request);
    }
    else {
        json(['error' => 'Not Found'], 404);
    }
} catch (Throwable $e) {
    log_event('Unhandled exception', ['error' => $e->getMessage()]);
    json(['error' => 'Internal Server Error'], 500);
}
