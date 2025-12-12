<?php
// api/top_products.php
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$sql = "
SELECT
  dp.ProductName AS produk,
  SUM(fs.OrderQty) AS total_qty,
  SUM(fs.LineTotal) AS total_sales
FROM vw_fact_sales fs
JOIN vw_dim_product dp ON dp.ProductID = fs.ProductID
GROUP BY dp.ProductName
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
