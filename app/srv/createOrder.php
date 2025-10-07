<?php
//Este es el POST

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$basePrices = [
  'tshirt' => 15.99,
  'jeans' => 29.99,
  'hoodie' => 49.99,
  'sneakers' => 59.99
];

$order = [];
$order['order_code'] = isset($_POST['order_code']) ? trim($_POST['order_code']) : uniqid('ord_');
$order['customer_name'] = $_POST['customer_name'] ?? '';
$order['address'] = $_POST['address'] ?? '';
$order['email'] = $_POST['email'] ?? '';
$order['phone'] = $_POST['phone'] ?? '';
$order['items'] = [];

$total = 0.0;

function addItemIfIncluded($keyPrefix, $post, &$order, $basePrices, &$total) {
    $incl = $post[$keyPrefix . '_incl'] ?? null;
    if ($incl !== null) {
        $qty = intval($post[$keyPrefix . '_qty'] ?? 1);
        $price = $basePrices[$keyPrefix] ?? 0.0;
        $subtotal = $price * max(1, $qty);
        $order['items'][] = ['code'=>$keyPrefix, 'qty'=>$qty, 'unit_price'=>$price, 'subtotal'=>$subtotal];
        $total += $subtotal;
    }
}

addItemIfIncluded('prod_tshirt', $_POST, $order, ['prod_tshirt'=>15.99,'prod_jeans'=>29.99,'prod_hoodie'=>49.99,'prod_sneakers'=>59.99], $total);
addItemIfIncluded('prod_jeans', $_POST, $order, ['prod_tshirt'=>15.99,'prod_jeans'=>29.99,'prod_hoodie'=>49.99,'prod_sneakers'=>59.99], $total);
addItemIfIncluded('prod_hoodie', $_POST, $order, ['prod_tshirt'=>15.99,'prod_jeans'=>29.99,'prod_hoodie'=>49.99,'prod_sneakers'=>59.99], $total);
addItemIfIncluded('prod_sneakers', $_POST, $order, ['prod_tshirt'=>15.99,'prod_jeans'=>29.99,'prod_hoodie'=>49.99,'prod_sneakers'=>59.99], $total);

// compute IVA 21%
$iva = 0.21;
$total_with_iva = round($total * (1 + $iva), 2);
$order['total'] = $total;
$order['total_with_iva'] = $total_with_iva;
$order['created_at'] = date('c');

// save to binary file with length-prefixing
$db = __DIR__ . '/../../onlineOrders/onlineOrders.db';
if (!is_dir(dirname($db))) {
    mkdir(dirname($db), 0777, true);
}

$serialized = serialize($order);
$len = strlen($serialized);
$fp = fopen($db, 'ab');
if ($fp) {
    // 4-byte unsigned big-endian length prefix
    fwrite($fp, pack('N', $len));
    fwrite($fp, $serialized);
    fclose($fp);
    // Return only the price with IVA (as required)
    echo number_format($total_with_iva, 2, '.', '') . " EUR (incl. 21% VAT)";
    exit;
} else {
    http_response_code(500);
    echo 'Could not write database file';
    exit;
}
