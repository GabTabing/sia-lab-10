<?php
require 'vendor/autoload.php';
include 'db.php';

// connect to Redis
$redis = new Predis\Client();

// cache key name
$key = "orders_cache";

// start timer
$start = microtime(true);

// check if cache exists
if (!$redis->exists($key)) {

    // ❌ NOT IN CACHE → run SQL query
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
    $data = [];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    // ✅ SAVE TO REDIS
    $redis->set($key, json_encode($data));

} else {

    // ✅ GET FROM REDIS
    $data = json_decode($redis->get($key), true);
}

// convert to calendar format
$events = [];

foreach($data as $row) {
    $events[] = [
        "title" => $row['CompanyName'] . " ($" . round($row['total'],2) . ")",
        "start" => $row['OrderDate']
    ];
}

// end timer
$end = microtime(true);

// return BOTH data + time
echo json_encode([
    "time" => $end - $start,
    "data" => $events
]);
?>