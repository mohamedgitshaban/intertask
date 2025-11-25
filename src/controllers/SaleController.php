<?php
require_once __DIR__ . '/../lib/Validator.php';
require_once __DIR__ . '/../lib/Response.php';
require_once __DIR__ . '/../repository/SaleRepository.php';

final class SaleController
{
    private SaleRepository $repo;
    public function __construct(PDO $pdo) { $this->repo = new SaleRepository($pdo); }

    public function store(array $request): void {
        $body = $request['body'];
        $allowed = ['product_id','quantity','price_at_sale','sale_date'];
        if ($err = Validator::oneOf($body, $allowed)) Response::bad(['fields' => $err]);

        $errors = [];
        if ($e = Validator::integer($body['product_id'] ?? null, 1)) $errors['product_id'] = $e;
        if ($e = Validator::integer($body['quantity'] ?? null, 1)) $errors['quantity'] = $e;
        if ($e = Validator::decimal($body['price_at_sale'] ?? null, 0.0)) $errors['price_at_sale'] = $e;
        if ($e = Validator::datetime($body['sale_date'] ?? null)) $errors['sale_date'] = $e;

        if (!empty($errors)) Response::bad($errors);

        // Check product existence
        if (!$this->repo->productExists((int)$body['product_id'])) {
            Response::bad(['product_id' => 'does not exist']);
        }

        $id = $this->repo->create([
            'product_id' => (int)$body['product_id'],
            'quantity' => (int)$body['quantity'],
            'price_at_sale' => (float)$body['price_at_sale'],
            'sale_date' => date('Y-m-d H:i:s', strtotime($body['sale_date'])),
        ]);

        Response::created(['message' => 'sale created', 'id' => $id]);
    }
}
