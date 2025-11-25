<?php
final class ProductRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function list(array $filters, int $limit, int $offset): array {
        $sql = "SELECT id, name, price, category, quantity, created_at
                FROM products WHERE 1=1";
        $params = [];

        if (!empty($filters['name'])) {
            $sql .= " AND name LIKE :name";
            $params[':name'] = '%' . $filters['name'] . '%';
        }
        if (isset($filters['min_price'])) {
            $sql .= " AND price >= :min_price";
            $params[':min_price'] = $filters['min_price'];
        }
        if (isset($filters['max_price'])) {
            $sql .= " AND price <= :max_price";
            $params[':max_price'] = $filters['max_price'];
        }
        if (!empty($filters['category'])) {
            $sql .= " AND category = :category";
            $params[':category'] = $filters['category'];
        }

        $sql .= " ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        // Count for pagination meta (optimized path if filters exist)
        $countSql = "SELECT COUNT(*) AS cnt FROM products WHERE 1=1";
        $countParams = $params;
        if (!empty($filters['name'])) {
            $countSql .= " AND name LIKE :name";
        }
        if (isset($filters['min_price'])) {
            $countSql .= " AND price >= :min_price";
        }
        if (isset($filters['max_price'])) {
            $countSql .= " AND price <= :max_price";
        }
        if (!empty($filters['category'])) {
            $countSql .= " AND category = :category";
        }
        $cstmt = $this->pdo->prepare($countSql);
        foreach ($countParams as $k => $v) $cstmt->bindValue($k, $v);
        $cstmt->execute();
        $total = (int)$cstmt->fetchColumn();

        return ['rows' => $rows, 'total' => $total];
    }

    public function create(array $data): int {
        $sql = "INSERT INTO products (name, price, category, quantity, created_at)
                VALUES (:name, :price, :category, :quantity, :created_at)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':price' => $data['price'],
            ':category' => $data['category'],
            ':quantity' => $data['quantity'],
            ':created_at' => $data['created_at'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }
}
