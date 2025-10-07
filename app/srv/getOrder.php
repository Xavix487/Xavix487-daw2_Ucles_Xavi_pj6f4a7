<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Method not allowed']);
    exit;
}
$code = $_POST['order_code'] ?? '';
$db = __DIR__ . '/../../onlineOrders/onlineOrders.db';
$found = null;

if (file_exists($db) && ($fp = fopen($db, 'rb')) !== false) {
    while (!feof($fp)) {
        $lenData = fread($fp, 4);
        if (strlen($lenData) < 4) break;
        $arr = unpack('Nlen', $lenData);
        $len = $arr['len'];
        $data = fread($fp, $len);
        if (strlen($data) != $len) break;
        $order = @unserialize($data);
        if ($order !== false && isset($order['order_code']) && $order['order_code'] === $code) {
            $found = $order;
            break;
        }
    }
    fclose($fp);
}

if ($found !== null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($found);
    exit;
} else {
    http_response_code(404);
    echo json_encode(['error'=>'Order not found']);
    exit;
}
