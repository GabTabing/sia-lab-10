<?php
include 'db.php';

$sql = "
SELECT 
    p.ProductName,
    SUM(od.UnitPrice * od.Quantity) AS revenue
FROM order_details od
JOIN products p ON od.ProductID = p.ProductID
GROUP BY p.ProductName
ORDER BY revenue DESC
LIMIT 11;
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>