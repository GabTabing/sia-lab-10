<?php
include 'db.php';

$sql = "
SELECT 
    c.CompanyName,
    SUM(od.UnitPrice * od.Quantity) AS total_spent
FROM customers c
JOIN orders o ON c.CustomerID = o.CustomerID
JOIN order_details od ON o.OrderID = od.OrderID
GROUP BY c.CompanyName
ORDER BY total_spent DESC
LIMIT 10;
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>