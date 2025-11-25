<?php
require_once __DIR__ . '/../lib/Validator.php';
require_once __DIR__ . '/../lib/Response.php';
require_once __DIR__ . '/../repository/ProductRepository.php';

final class ProductController
{
    private ProductRepository $repo;
    public function __construct(PDO $pdo) { $this->repo = new ProductRepository($pdo); }

    public function index(array $request): void {
        $q = $request['query'];

        $limit  = isset($q['limit']) ? max(1, min((int)$q['limit'], 100)) : 20;
        $offset = isset($q['offset']) ? max(0, (int)$q['offset']) : 0;

        $filters = [];
        if (!empty($q['name'])) $filters['name'] = trim($q['name']);
        if (isset($q['min_price'])) $filters['min_price'] = (float)$q['min_price'];
        if (isset($q['max_price'])) $filters['max_price'] = (float)$q['max_price'];
        if (!empty($q['category'])) $filters['category'] = trim($q['category']);

        // Sargable validation
        if (isset($filters['min_price'], $filters['max_price']) && $filters['min_price'] > $filters['max_price']) {
            Response::bad(['min_price' => 'must be <= max_price']);
        }

        $result = $this->repo->list($filters, $limit, $offset);

        Response::ok($result['rows'], [
            'total' => $result['total'],
            'limit' => $limit,
            'offset' => $offset,
        ]);
    }

    public function store(array $request): void {
        $body = $request['body'];
        $allowed = ['name','price','category','quantity','created_at'];
        if ($err = Validator::oneOf($body, $allowed)) Response::bad(['fields' => $err]);

        $errors = [];
        if ($e = Validator::string($body['name'] ?? null, 1, 255)) $errors['name'] = $e;
        if ($e = Validator::decimal($body['price'] ?? null, 0.0)) $errors['price'] = $e;
        if ($e = Validator::string($body['category'] ?? null, 1, 100)) $errors['category'] = $e;
        if ($e = Validator::integer($body['quantity'] ?? null, 0)) $errors['quantity'] = $e;
        if ($e = Validator::datetime($body['created_at'] ?? null)) $errors['created_at'] = $e;

        if (!empty($errors)) Response::bad($errors);

        $id = $this->repo->create([
            'name' => trim($body['name']),
            'price' => (float)$body['price'],
            'category' => trim($body['category']),
            'quantity' => (int)$body['quantity'],
            'created_at' => date('Y-m-d H:i:s', strtotime($body['created_at'])),
        ]);

        Response::created(['message' => 'product created', 'id' => $id]);
    }
}
