<?php
final class ReportRepository
{
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    // Top 10 selling by total units
    public function topSellingUnits(): array {
        $sql = "
            SELECT p.id, p.name, p.category,
                   SUM(s.quantity) AS total_units
            FROM sales s
            JOIN products p ON p.id = s.product_id
            GROUP BY p.id, p.name, p.category
            ORDER BY total_units DESC
            LIMIT 10
        ";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Highest revenue: sum(quantity * price_at_sale)
    public function highestRevenue(): array {
        $sql = "
            SELECT p.id, p.name, p.category,
                   ROUND(SUM(s.quantity * s.price_at_sale), 2) AS revenue
            FROM sales s
            JOIN products p ON p.id = s.product_id
            GROUP BY p.id, p.name, p.category
            ORDER BY revenue DESC
            LIMIT 10
        ";
        return $this->pdo->query($sql)->fetchAll();
    }

    // Fastest-moving: average daily units since first sale (velocity)
    public function fastestMoving(): array {
        // Avoid non-sargable functions on indexed columns in WHERE; use in SELECT only
        $sql = "
            SELECT
              p.id, p.name, p.category,
              SUM(s.quantity) AS total_units,
              DATEDIFF(COALESCE(MAX(s.sale_date), NOW()), COALESCE(MIN(s.sale_date), NOW())) AS days_span,
              ROUND(
                SUM(s.quantity) / GREATEST(DATEDIFF(COALESCE(MAX(s.sale_date), NOW()), COALESCE(MIN(s.sale_date), NOW())), 1),
                2
              ) AS avg_daily_units
            FROM sales s
            JOIN products p ON p.id = s.product_id
            GROUP BY p.id, p.name, p.category
            HAVING total_units > 0
            ORDER BY avg_daily_units DESC
            LIMIT 10
        ";
        return $this->pdo->query($sql)->fetchAll();
    }
}
