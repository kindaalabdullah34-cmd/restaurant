<?php

// ============================================================
// DO NOT modify this data
// ============================================================

$orders = [
    ["id" => 1, "customer" => "Ahmad", "items" => ["burger", "fries", "cola"], "total" => 45.0, "status" => "delivered", "driver_id" => 3, "time" => "10:15"],
    ["id" => 2, "customer" => "Sara", "items" => ["pizza", "cola"], "total" => 62.5, "status" => "pending", "driver_id" => 1, "time" => "10:40"],
    ["id" => 3, "customer" => "Khaled", "items" => ["shawarma"], "total" => 28.0, "status" => "delivered", "driver_id" => 2, "time" => "11:00"],
    ["id" => 4, "customer" => "Nour", "items" => ["burger", "juice"], "total" => 37.5, "status" => "cancelled", "driver_id" => 1, "time" => "11:20"],
    ["id" => 5, "customer" => "Omar", "items" => ["pizza", "fries", "cola"], "total" => 55.0, "status" => "pending", "driver_id" => 3, "time" => "11:35"],
    ["id" => 6, "customer" => "Lina", "items" => ["shawarma", "juice"], "total" => 41.0, "status" => "delivered", "driver_id" => 2, "time" => "12:00"],
    ["id" => 7, "customer" => "Faisal", "items" => ["burger", "fries"], "total" => 33.0, "status" => "delivered", "driver_id" => 3, "time" => "12:10"],
    ["id" => 8, "customer" => "Maha", "items" => ["pizza"], "total" => 48.0, "status" => "cancelled", "driver_id" => 2, "time" => "12:30"],
    ["id" => 9, "customer" => "Youssef", "items" => ["cola", "fries", "juice"], "total" => 22.0, "status" => "pending", "driver_id" => 1, "time" => "12:45"],
    ["id" => 10, "customer" => "Reem", "items" => ["shawarma", "fries", "cola"], "total" => 51.0, "status" => "delivered", "driver_id" => 3, "time" => "13:00"],
];

$drivers = [
    1 => ["name" => "Sami", "zone" => "North"],
    2 => ["name" => "Tariq", "zone" => "South"],
    3 => ["name" => "Waleed", "zone" => "Center"],
];


// ============================================================
// Task 1 + Task 2: Emergency Dashboard & Finance
// ============================================================

echo "Dashboard & Finance" . PHP_EOL;
echo "===================" . PHP_EOL;

$totalOrders = count($orders);

$deliveredCount = 0;
$pendingCount = 0;
$cancelledCount = 0;

$deliveredRevenue = 0;
$cancelledLoss = 0;
$pendingAmount = 0;

// One loop for Task 1 + Task 2
foreach ($orders as $order) {

    if ($order['status'] === 'delivered') {

        $deliveredCount++;
        $deliveredRevenue += $order['total'];

    } elseif ($order['status'] === 'pending') {

        $pendingCount++;
        $pendingAmount += $order['total'];

    } elseif ($order['status'] === 'cancelled') {

        $cancelledCount++;
        $cancelledLoss += $order['total'];
    }
}

echo "Total orders  : " . $totalOrders . PHP_EOL;
echo "Delivered     : " . $deliveredCount . PHP_EOL;
echo "Pending       : " . $pendingCount . PHP_EOL;
echo "Cancelled     : " . $cancelledCount . PHP_EOL;

echo PHP_EOL;

echo "Revenue (delivered) : " . number_format($deliveredRevenue, 1) . " SAR" . PHP_EOL;
echo "Cancelled orders    : " . number_format($cancelledLoss, 1) . " SAR" . PHP_EOL;
echo "Pending orders      : " . number_format($pendingAmount, 1) . " SAR" . PHP_EOL;


// ============================================================
// Task 3: Top Driver of the Day
// ============================================================

function getDriverStats(array $orders, array $drivers): array
{
    $driverStats = [];

    // Initialize statistics for every driver
    foreach ($drivers as $driverId => $driverInfo) {
        $driverStats[$driverId] = [
            'name' => $driverInfo['name'],
            'zone' => $driverInfo['zone'],
            'orders' => 0,
            'total' => 0
        ];
    }

    // Count delivered orders for each driver
    foreach ($orders as $order) {
        if ($order['status'] === 'delivered') {

            $driverId = $order['driver_id'];

            $driverStats[$driverId]['orders']++;
            $driverStats[$driverId]['total'] += $order['total'];
        }
    }

    return $driverStats;
}


$driverStats = getDriverStats($orders, $drivers);

// Find the top driver dynamically
$topDriverId = null;
$topDriverOrders = -1;

foreach ($driverStats as $driverId => $driverStat) {

    if ($driverStat['orders'] > $topDriverOrders) {
        $topDriverOrders = $driverStat['orders'];
        $topDriverId = $driverId;
    }
}

echo PHP_EOL;
echo "Driver Stats" . PHP_EOL;
echo "============" . PHP_EOL;

// Display top driver first
$topDriver = $driverStats[$topDriverId];

echo "- " . $topDriver['name']
    . " (" . $topDriver['zone'] . ") : "
    . $topDriver['orders']
    . " orders — "
    . number_format($topDriver['total'], 1)
    . " SAR [TOP DRIVER]"
    . PHP_EOL;

// Display remaining drivers
$remainingDrivers = $driverStats;

unset($remainingDrivers[$topDriverId]);

usort($remainingDrivers, function ($firstDriver, $secondDriver) {
    return $secondDriver['orders'] <=> $firstDriver['orders'];
});

foreach ($remainingDrivers as $driverStat) {

    echo "- " . $driverStat['name']
        . " (" . $driverStat['zone'] . ") : "
        . $driverStat['orders']
        . " orders — "
        . number_format($driverStat['total'], 1)
        . " SAR"
        . PHP_EOL;
}

// ============================================================
// Task 4: Urgent Delivery Queue
// ============================================================

echo PHP_EOL;
echo "Urgent Delivery Queue:" . PHP_EOL;

$pendingOrders = [];

// Get pending orders
foreach ($orders as $order) {

    if ($order['status'] === 'pending') {
        $pendingOrders[] = $order;
    }
}

// Sort pending orders by time - oldest first
usort($pendingOrders, function ($firstOrder, $secondOrder) {
    return strcmp($firstOrder['time'], $secondOrder['time']);
});

// Display pending orders
$queueNumber = 1;

foreach ($pendingOrders as $order) {

    $driverName = $drivers[$order['driver_id']]['name'];

    echo "["
        . $queueNumber
        . "] "
        . str_pad($order['customer'], 7)
        . " -> Driver: "
        . str_pad($driverName, 7)
        . " | "
        . $order['time']
        . " | "
        . number_format($order['total'], 1)
        . " SAR"
        . PHP_EOL;

    $queueNumber++;
}


// ============================================================
// Task 5: Best-Selling Items
// ============================================================

echo PHP_EOL;
echo "Best-Selling Items:" . PHP_EOL;

$itemCounts = [];

// Count items from delivered orders only
foreach ($orders as $order) {

    if ($order['status'] === 'delivered') {

        foreach ($order['items'] as $item) {

            if (!isset($itemCounts[$item])) {
                $itemCounts[$item] = 0;
            }

            $itemCounts[$item]++;
        }
    }
}

// Sort by quantity - highest first
arsort($itemCounts);

$rank = 1;

foreach ($itemCounts as $itemName => $quantity) {

    $timeText = ($quantity === 1) ? "time" : "times";

    echo $rank
        . ". "
        . str_pad($itemName, 8)
        . " -> "
        . $quantity
        . " "
        . $timeText
        . PHP_EOL;

    $rank++;
}

?>