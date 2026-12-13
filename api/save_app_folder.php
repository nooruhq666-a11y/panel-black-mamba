<?php
// api/save_app_folder.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$ROOT = __DIR__ . '/..';  // dossier parent = apk-secure_security_hard_hard_hard-black_mamba-panel
$appName = isset($_POST['app_name']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '_', $_POST['app_name']) : '';
if (!$appName) {
    echo json_encode(['ok' => false, 'error' => 'app_name manquant']);
    exit;
}

$appDir      = "$ROOT/$appName";
$dropperDir  = "$appDir/DROPPER";
$payloadDir  = "$appDir/PAYLOAD";

if (!is_dir($appDir))     mkdir($appDir, 0777, true);
if (!is_dir($dropperDir)) mkdir($dropperDir, 0777, true);
if (!is_dir($payloadDir)) mkdir($payloadDir, 0777, true);

// ---------- 1) DROPPER ----------
if (isset($_FILES['dropper_config'])) {
    move_uploaded_file($_FILES['dropper_config']['tmp_name'], "$dropperDir/dropper_config.json");
}
if (isset($_FILES['dropper_icon'])) {
    move_uploaded_file($_FILES['dropper_icon']['tmp_name'], "$dropperDir/dropper_icon.png");
}
if (isset($_FILES['payload_apk'])) {
    move_uploaded_file($_FILES['payload_apk']['tmp_name'], "$dropperDir/payload.apk");
}

// ---------- 2) PAYLOAD ----------
if (isset($_FILES['payload_config'])) {
    move_uploaded_file($_FILES['payload_config']['tmp_name'], "$payloadDir/payload_config.json");
}
if (isset($_FILES['payload_icon'])) {
    move_uploaded_file($_FILES['payload_icon']['tmp_name'], "$payloadDir/payload_icon.png");
}

// ---------- 3) APK final ----------
if (isset($_FILES['final_apk'])) {
    move_uploaded_file($_FILES['final_apk']['tmp_name'], "$appDir/$appName.apk");
}

echo json_encode([
    'ok'     => true,
    'folder' => $appName,
    'path'   => "$appName/"
]);