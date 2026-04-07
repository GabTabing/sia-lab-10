<?php
include 'db.php';

$start = microtime(true); // ✅ START TIMER

$sql = "
SELECT 
    o.OrderID,
    o.OrderDate,
    c.CompanyName,
    SUM(od.UnitPrice * od.Quantity) AS total
FROM orders o
JOIN customers c ON o.CustomerID = c.CustomerID
JOIN order_details od ON o.OrderID = od.OrderID
GROUP BY o.OrderID;
";

$result = $conn->query($sql);

$events = [];

while($row = $result->fetch_assoc()) {
    $events[] = [
        "title" => $row['CompanyName'],
        "start" => $row['OrderDate']
    ];
}

$end = microtime(true); // ✅ END TIMER

// 👇 IMPORTANT: include time in output
echo json_encode([
    "time" => $end - $start,
    "data" => $events
]);
?>