<?php
// api/sales_by_category.php
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$sql = "
SELECT
  COALESCE(dp.CategoryName, 'Uncategorized') AS kategori,
  SUM(fs.LineTotal) AS total_sales
FROM vw_fact_sales fs
JOIN vw_dim_product dp ON dp.ProductID = fs.ProductID
GROUP BY kategori
ORDER BY total_sales DESC
LIMIT 10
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
