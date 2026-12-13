<?php
// api/get_app_config.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$ROOT = __DIR__ . '/..';
$appName = isset($_GET['app_name']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '_', $_GET['app_name']) : '';
if (!$appName) {
    echo json_encode(['ok' => false, 'error' => 'app_name manquant']);
    exit;
}

$dropperPath = "$ROOT/$appName/DROPPER/dropper_config.json";
$payloadPath = "$ROOT/$appName/PAYLOAD/payload_config.json";

$out = ['ok' => true, 'dropper' => null, 'payload' => null];

if (file_exists($dropperPath)) {
    $out['dropper'] = json_decode(file_get_contents($dropperPath), true);
    $out['dropper_icon_url'] = "/$appName/DROPPER/dropper_icon.png";
}
if (file_exists($payloadPath)) {
    $out['payload'] = json_decode(file_get_contents($payloadPath), true);
    $out['payload_icon_url'] = "/$appName/PAYLOAD/payload_icon.png";
}

echo json_encode($out);