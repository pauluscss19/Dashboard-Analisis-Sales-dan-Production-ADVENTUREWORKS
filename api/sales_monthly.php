<?php
// api/sales_monthly.php
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$sql = "
SELECT
  DATE_FORMAT(OrderDate, '%Y-%m') AS bulan,
  SUM(LineTotal) AS total_sales
FROM vw_fact_sales
WHERE OrderDate IS NOT NULL
GROUP BY bulan
ORDER BY bulan
LIMIT 24
";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $data = $stmt->fetchAll();
    echo json_encode($data);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
