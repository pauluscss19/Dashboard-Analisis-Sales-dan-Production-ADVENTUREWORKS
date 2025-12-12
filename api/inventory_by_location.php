<?php
// api/inventory_by_location.php
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$sql = "
SELECT
  l.Name AS lokasi,
  SUM(fi.Quantity) AS total_qty
FROM vw_fact_inventory fi
JOIN production_location l ON l.LocationID = fi.LocationID
WHERE fi.Quantity > 0
GROUP BY l.Name
ORDER BY total_qty DESC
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
