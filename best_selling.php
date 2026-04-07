<?php
include 'db.php';

$sql = "
SELECT 
    DATE_FORMAT(o.OrderDate, '%Y-%m') AS month,
    SUM(od.UnitPrice * od.Quantity) AS revenue
FROM order_details od
JOIN orders o ON od.OrderID = o.OrderID
GROUP BY month
ORDER BY month;
";

$result = $conn->query($sql);

$data = [];

while($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>