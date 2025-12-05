<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle remove or clear actions via GET
if (isset($_GET['remove'])) {
    $name = $_GET['remove'];
    if (isset($_SESSION['cart'][$name])) {
        unset($_SESSION['cart'][$name]);
    }
} elseif (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $qty = isset($item['qty']) ? $item['qty'] : 0;
    $price = isset($item['price']) ? $item['price'] : 0;
    $total += $qty * $price;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart | Tasty Burger</title>
<link rel="stylesheet" href="style.css">
<style>
.cart-container {
    max-width: 800px;
    margin: 2rem auto;
    background: rgba(0,0,0,0.5);
    padding: 2rem;
    border-radius: 12px;
    color: #fff;
    text-align: center;
    backdrop-filter: blur(10px);
}

.cart-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
    background: rgba(0,0,0,0.4);
    padding: 0.8rem 1rem;
    border-radius: 8px;
}

.cart-item img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 1rem;
}

.cart-item-details { flex: 1; text-align: left; }
.cart-item-details h4 { margin-bottom: 0.3rem; color: #ffca3a; }
.cart-item-details p { font-size: 0.9rem; color: #ddd; margin-bottom: 0; }

.remove-btn { background: #ff4d4d; border: none; padding: 0.4rem 0.8rem; border-radius: 6px; cursor: pointer; color: #fff; }

.cart-buttons { display: flex; justify-content: center; gap: 1rem; margin-top: 1.5rem; }
.clear-btn { background: #ffca3a; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; color: #000; font-weight: 600; }
.checkout-btn { background: #4caf50; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; color: #fff; font-weight: 600; }

.payment-options { margin-top: 1.5rem; display: none; flex-direction: column; gap: 1rem; align-items: center; }
.payment-options button { padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; font-weight: 600; border: none; }
.cod-btn { background: #ffca3a; color: #000; }
.gcash-btn { background: #009688; color: #fff; }

.total { margin-top: 1rem; font-size: 1.2rem; color: #ffca3a; font-weight: 600; }

/* Receipt Styles */
.receipt-print {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.7);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}
.receipt-content {
    background: #fff;
    color: #000;
    padding: 2rem;
    border-radius: 12px;
    width: 350px;
    text-align: center;
    font-family: monospace;
}
.receipt-content h2 { color: #ffca3a; }
.receipt-content hr { border: 1px dashed #ffca3a; margin: 0.5rem 0; }
.receipt-content .total { font-weight: bold; color: #ff4d4d; }
.receipt-content button { margin-top: 1rem; padding: 0.5rem 1rem; border:none; border-radius:6px; cursor:pointer; }
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="cart-container">
    <h2><?= htmlspecialchars($username) ?>'s Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <?php foreach ($_SESSION['cart'] as $name => $item): 
            $qty = isset($item['qty']) ? $item['qty'] : 0;
            $price = isset($item['price']) ? $item['price'] : 0;
        ?>
            <div class="cart-item">
                <img src="<?= htmlspecialchars($item['image'] ?? '') ?>" alt="<?= htmlspecialchars($name) ?>">
                <div class="cart-item-details">
                    <h4><?= htmlspecialchars($name) ?></h4>
                    <p>Price: ₱<?= $price ?> | Quantity: <?= $qty ?> | Subtotal: ₱<?= $qty * $price ?></p>
                </div>
                <a href="cart.php?remove=<?= urlencode($name) ?>"><button class="remove-btn">Remove</button></a>
            </div>
        <?php endforeach; ?>

        <div class="total">Total: ₱<?= $total ?></div>

        <div class="cart-buttons">
            <a href="cart.php?clear=1"><button class="clear-btn">Clear Cart</button></a>
            <button class="checkout-btn" onclick="showPaymentOptions()">Checkout</button>
        </div>

        <div class="payment-options" id="payment-options">
            <h3>Select Payment Method:</h3>
            <button class="cod-btn" onclick="payCOD()">Cash on Delivery (COD)</button>
            <button class="gcash-btn" onclick="payGCash()">GCash</button>
        </div>
    <?php endif; ?>
</div>

<!-- Printable Receipt -->
<div class="receipt-print" id="receipt-print">
    <div class="receipt-content">
        <h2>Tasty Burger</h2>
        <p><strong>Order Receipt</strong></p>
        <hr>
        <div id="receipt-items-print"></div>
        <hr>
        <p class="total" id="receipt-total-print"></p>
        <p>Payment Method: <span id="receipt-payment-print"></span></p>
        <p>Thank you for your order!</p>
        <button onclick="printReceipt()">Print Receipt</button>
        <button onclick="closeReceiptPrint()">Close</button>
    </div>
</div>

<script>
// Show payment options
function showPaymentOptions() {
    document.getElementById('payment-options').style.display = 'flex';
}

function payCOD() { processCheckout('Cash on Delivery'); }
function payGCash() { processCheckout('GCash'); }

function processCheckout(paymentMethod) {
    const itemsArray = [];
    <?php foreach ($_SESSION['cart'] as $name => $item):
        $qty = isset($item['qty']) ? $item['qty'] : 0;
        $price = isset($item['price']) ? $item['price'] : 0;
    ?>
    itemsArray.push({
        name: '<?= addslashes($name) ?>',
        qty: <?= $qty ?>,
        price: <?= $price ?>,
        subtotal: <?= $qty*$price ?>
    });
    <?php endforeach; ?>

    const total = <?= $total ?>;

    fetch('save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            items: itemsArray,
            total: total,
            payment: paymentMethod
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Order successfully placed!');
            generatePrintableReceipt(paymentMethod);
        } else {
            alert('Error saving order: ' + data.message);
        }
    })
    .catch(err => {
        alert('Error sending request: ' + err);
    });
}

// Generate printable receipt
function generatePrintableReceipt(paymentMethod){
    const receiptPrint = document.getElementById('receipt-print');
    const itemsPrint = document.getElementById('receipt-items-print');
    const totalPrint = document.getElementById('receipt-total-print');
    const paymentPrint = document.getElementById('receipt-payment-print');

    let itemsHTML = '';
    <?php foreach ($_SESSION['cart'] as $name => $item):
        $qty = isset($item['qty']) ? $item['qty'] : 0;
        $price = isset($item['price']) ? $item['price'] : 0;
    ?>
    itemsHTML += '<?= addslashes($name) ?> x <?= $qty ?> - ₱<?= $qty*$price ?><br>';
    <?php endforeach; ?>

    itemsPrint.innerHTML = itemsHTML;
    totalPrint.textContent = "Total: ₱<?= $total ?>";
    paymentPrint.textContent = paymentMethod;
    receiptPrint.style.display = 'flex';

    // Clear cart after showing receipt
    fetch('cart.php?clear=1')
        .then(() => {
            const cartCount = document.getElementById('cart-count');
            if(cartCount) cartCount.textContent = 0;
        });
}

function closeReceiptPrint(){ document.getElementById('receipt-print').style.display = 'none'; }
function printReceipt(){ window.print(); }
</script>

</body>
</html>