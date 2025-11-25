<?php
final class SaleRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function create(array $data): int {
        $sql = "INSERT INTO sales (product_id, quantity, price_at_sale, sale_date)
                VALUES (:product_id, :quantity, :price_at_sale, :sale_date)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':product_id' => $data['product_id'],
            ':quantity' => $data['quantity'],
            ':price_at_sale' => $data['price_at_sale'],
            ':sale_date' => $data['sale_date'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function productExists(int $productId): bool {
        $stmt = $this->pdo->prepare("SELECT 1 FROM products WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $productId]);
        return (bool)$stmt->fetchColumn();
    }
}
