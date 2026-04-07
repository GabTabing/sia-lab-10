<?php
include 'db.php';

$sql = "
SELECT 
    YEAR(o.OrderDate) AS year,
    SUM(od.UnitPrice * od.Quantity) AS total_revenue
FROM order_details od
JOIN orders o ON od.OrderID = o.OrderID
GROUP BY YEAR(o.OrderDate)
ORDER BY year;
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>