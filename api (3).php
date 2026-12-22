<?php
// RAHASIA: jangan bagikan file ini. Token hanya untuk server game.
const TOKEN = 'ba2263457586435d075a974df3d48426a248e901a8f5ff2b';
const KEDALUWARSA = 60; // detik tanpa kiriman = server offline

header('Content-Type: application/json');
header('Cache-Control: no-store');
$file = __DIR__ . '/online-data.json';

function balas($data, $kode = 200) {
    http_response_code($kode);
    echo json_encode($data);
    exit;
}

// Server game mengirim jumlah pemain (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kirim = $_SERVER['HTTP_X_API_TOKEN'] ?? '';
    if (!hash_equals(TOKEN, $kirim)) balas(['error' => 'token salah'], 401);
    $n = filter_var($_POST['online'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($n === false) balas(['error' => 'online harus angka'], 400);
    if (file_put_contents($file, json_encode(['online' => $n, 'waktu' => time()]), LOCK_EX) === false)
        balas(['error' => 'gagal menyimpan'], 500);
    balas(['ok' => true]);
}

// Website membaca jumlah pemain (GET)
$data = is_file($file) ? json_decode(file_get_contents($file), true) : null;
if (!$data || time() - $data['waktu'] > KEDALUWARSA) balas(['error' => 'offline'], 503);
balas(['online' => $data['online']]);
