<?php
//Este es el GET

$db = __DIR__ . '/../../onlineOrders/onlineOrders.db';
$orders = [];

if (file_exists($db) && ($fp = fopen($db, 'rb')) !== false) {
    while (!feof($fp)) {
        $lenData = fread($fp, 4);
        if (strlen($lenData) < 4) break;
        $arr = unpack('Nlen', $lenData);
        $len = $arr['len'];
        $data = fread($fp, $len);
        if (strlen($data) != $len) break;
        $order = @unserialize($data);
        if ($order !== false) $orders[] = $order;
    }
    fclose($fp);
}

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>All orders - FashionLine</title>
<link rel="stylesheet" href="../cli/styles.css">
</head>
<body>
  <main class="container">
    <header><h1>All orders (server listing)</h1></header>
    <section class="card">
      <pre>
<?php
if (empty($orders)) {
    echo "No orders found.";
} else {
    foreach ($orders as $o) {
        
        $parts = [];
        $parts[] = $o['order_code'] ?? '';
        $parts[] = $o['customer_name'] ?? '';
        $parts[] = $o['email'] ?? '';
        $parts[] = $o['phone'] ?? '';
        $itemsDesc = [];
        if (!empty($o['items'])) {
            foreach ($o['items'] as $it) {
                $itemsDesc[] = "{$it['code']}x{$it['qty']}@{$it['unit_price']}";
            }
        }
        $parts[] = implode(',', $itemsDesc);
        $parts[] = number_format($o['total_with_iva'] ?? 0, 2, '.', '');
        echo implode(' : ', $parts) . "\n";
    }
}
?>
      </pre>

      <div class="buttons">
        <a class="btn" href="../cli/menu.html">Back to Menu</a>
        <a class="btn" href="../cli/index.html">Back to Home</a>
      </div>
    </section>
  </main>
</body>
</html>
