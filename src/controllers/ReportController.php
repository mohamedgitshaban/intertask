<?php
require_once __DIR__ . '/../lib/Response.php';
require_once __DIR__ . '/../repository/ReportRepository.php';

final class ReportController
{
    private ReportRepository $repo;
    public function __construct(PDO $pdo) { $this->repo = new ReportRepository($pdo); }

    public function topSelling(array $request): void {
        // Aggregations (each limited to 10)
        $topUnits = $this->repo->topSellingUnits();
        $topRevenue = $this->repo->highestRevenue();
        $fastest = $this->repo->fastestMoving();

        Response::ok([
            'top_10_selling_by_units' => $topUnits,
            'top_10_highest_revenue' => $topRevenue,
            'top_10_fastest_moving' => $fastest,
        ]);
    }
}
