<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$uploadDir = __DIR__ . '/apk-secure_security_hard_hard_hard-black_mamba-panel/';
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        echo json_encode(['ok' => false, 'error' => 'mkdir failed']); exit;
    }
}

if (!isset($_FILES['apk']) || $_FILES['apk']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'error' => 'no file or upload error: ' . ($_FILES['apk']['error'] ?? 'n/a')]);
    exit;
}

$filename = basename($_FILES['apk']['name']);

// 🔧 Utilise le nom fourni dans POST s'il existe
if (!empty($_POST['name'])) {
    $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', $_POST['name']) . '.apk';
}
if (strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'apk') {
    echo json_encode(['ok' => false, 'error' => 'not .apk']); exit;
}

// Nom safe
$safe = preg_replace('/[^A-Za-z0-9._-]/', '_', $filename);
$target = $uploadDir . $safe;

if (!move_uploaded_file($_FILES['apk']['tmp_name'], $target)) {
    echo json_encode(['ok' => false, 'error' => 'move failed']); exit;
}

// Meta JSON à côté
$meta = [
    'name'    => $_POST['name']    ?? pathinfo($filename, PATHINFO_FILENAME),
    'package' => $_POST['package'] ?? '',
    'date'    => date('Y-m-d H:i:s'),
    'size'    => filesize($target),
];
file_put_contents($target . '.meta.json', json_encode($meta, JSON_PRETTY_PRINT));

// Icône (facultatif) : si payload_icon.png envoyé, on le copie
if (isset($_FILES['icon']) && $_FILES['icon']['error'] === UPLOAD_ERR_OK) {
    $iconName = pathinfo($filename, PATHINFO_FILENAME) . '.png';
    move_uploaded_file($_FILES['icon']['tmp_name'], $uploadDir . $iconName);
}

echo json_encode([
    'ok'       => true,
    'url'      => 'apk-secure_security_hard_hard_hard-black_mamba-panel/' . $safe,
    'filename' => $safe,
    'size'     => filesize($target),
]);