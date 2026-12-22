<?php
// Penerima jumlah pemain dari server game AstraPS
$KEY  = '90b00ba28cf26cd63d6c542b5ef70fee';   // harus sama dengan di astraps_online.lua
$FILE = __DIR__ . '/online.json';

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($KEY, $_SERVER['HTTP_X_ASTRA_KEY'] ?? '')) {
        http_response_code(403);
        exit('{"error":"kunci salah"}');
    }
    $d = json_decode(file_get_contents('php://input'), true);
    $n = $d['online'] ?? null;
    if (!is_numeric($n) || $n < 0) {
        http_response_code(400);
        exit('{"error":"data tidak valid"}');
    }
    if (file_put_contents($FILE, json_encode(['online' => (int) $n, 'time' => time()]), LOCK_EX) === false) {
        http_response_code(500);
        exit('{"error":"gagal menyimpan"}');
    }
    exit('{"ok":true}');
}

$d = is_file($FILE) ? json_decode(file_get_contents($FILE), true) : null;
// lebih dari 45 detik tanpa kabar = server dianggap offline
if (!$d || time() - $d['time'] > 45) {
    http_response_code(503);
    exit('{"error":"offline"}');
}
echo json_encode(['online' => $d['online']]);
