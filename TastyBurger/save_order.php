<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
session_start();
include 'connection.php';
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['status'=>'error','message'=>'Not logged in']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['items'], $input['total'], $input['payment'])) {
    echo json_encode(['status'=>'error','message'=>'Invalid request']);
    exit();
}

$username = $_SESSION['username'];
$items_json = json_encode($input['items']);
$total = floatval($input['total']);
$payment = $input['payment'];

$stmt = $conn->prepare("INSERT INTO orders (username, items, total, payment_method) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['status'=>'error','message'=>'Prepare failed: '.$conn->error]);
    exit();
}

$stmt->bind_param("ssds", $username, $items_json, $total, $payment);

if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>'Execute failed: '.$stmt->error]);
}

$stmt->close();
$conn->close();
