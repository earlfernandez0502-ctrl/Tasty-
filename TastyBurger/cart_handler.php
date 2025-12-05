<?php
session_start();
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['action'])) {
    echo json_encode(['status'=>'error', 'message'=>'Invalid request']);
    exit;
} 

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $input['action'];

if ($action === 'add') {
    $item = $input['item'];
    $name = $item['name'];
    $price = isset($item['price']) ? $item['price'] : 0;
    $image = isset($item['image']) ? $item['image'] : 'images/default.jpg';

    // If item exists, increase quantity; otherwise, add new item with qty = 1
    if (isset($_SESSION['cart'][$name])) {
        $_SESSION['cart'][$name]['qty'] = isset($_SESSION['cart'][$name]['qty']) ? $_SESSION['cart'][$name]['qty'] + 1 : 1;
    } else {
        $_SESSION['cart'][$name] = [
            'price' => $price,
            'qty' => 1,
            'image' => $image
        ];
    }

} elseif ($action === 'remove') {
    $name = $input['name'];
    if (isset($_SESSION['cart'][$name])) unset($_SESSION['cart'][$name]);

} elseif ($action === 'clear') {
    $_SESSION['cart'] = [];
}

// Return cart summary
$totalItems = array_sum(array_map(function($item){
    return isset($item['qty']) ? $item['qty'] : 0;
}, $_SESSION['cart']));

echo json_encode(['status'=>'success', 'totalItems'=>$totalItems]);
