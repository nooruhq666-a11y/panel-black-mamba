<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$uploadDir = __DIR__ . '/apk-secure_security_hard_hard_hard-black_mamba-panel/';

$filename = isset($_POST['filename']) ? basename($_POST['filename']) : '';
if (!$filename || strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'apk') {
    echo json_encode(['ok' => false, 'error' => 'invalid filename']); exit;
}

$target = $uploadDir . $filename;
if (!file_exists($target)) {
    echo json_encode(['ok' => false, 'error' => 'file not found']); exit;
}

if (!unlink($target)) {
    echo json_encode(['ok' => false, 'error' => 'delete failed']); exit;
}

// Supprime aussi le .meta.json et l'icône éventuelle
$metaPath = $target . '.meta.json';
if (file_exists($metaPath)) @unlink($metaPath);

$iconPath = $uploadDir . pathinfo($filename, PATHINFO_FILENAME) . '.png';
if (file_exists($iconPath)) @unlink($iconPath);

echo json_encode(['ok' => true, 'deleted' => $filename]);