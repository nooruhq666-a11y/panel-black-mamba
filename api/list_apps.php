<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$ROOT = dirname(__DIR__);
$apps = [];
$debug = ['root' => $ROOT, 'folders_scanned' => [], 'folders_with_apk' => [], 'errors' => []];

$exclude = ['api', '.git', '.htaccess', 'index.php', 'php.ini', 'vendor', 'favicon.ico'];

$items = @scandir($ROOT);
if ($items === false) {
    echo json_encode(['ok' => false, 'error' => 'scandir failed on ' . $ROOT, 'debug' => $debug], JSON_PRETTY_PRINT);
    exit;
}

foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    if (in_array($item, $exclude)) continue;

    $folder = $ROOT . '/' . $item;
    if (!is_dir($folder)) continue;

    $debug['folders_scanned'][] = $item;

    $apkPath = null;
    foreach (glob($folder . '/*.apk') as $candidate) {
        $apkPath = $candidate;
        break;
    }
    if (!$apkPath) {
        $debug['errors'][] = "Pas d'APK dans $item";
        continue;
    }

    $debug['folders_with_apk'][] = $item;

    $cfg = null;
    $dropperCfg = $folder . '/DROPPER/dropper_config.json';
    $payloadCfg = $folder . '/PAYLOAD/payload_config.json';

    if (file_exists($dropperCfg)) {
        $cfg = json_decode(file_get_contents($dropperCfg), true);
    } elseif (file_exists($payloadCfg)) {
        $cfg = json_decode(file_get_contents($payloadCfg), true);
    }

    $iconUrl = null;
    if (file_exists($folder . '/PAYLOAD/payload_icon.png')) {
        $iconUrl = '/' . $item . '/PAYLOAD/payload_icon.png';
    } elseif (file_exists($folder . '/DROPPER/dropper_icon.png')) {
        $iconUrl = '/' . $item . '/DROPPER/dropper_icon.png';
    }

    $apps[] = [
        'name'     => isset($cfg['name']) ? $cfg['name'] : $item,
        'package'  => isset($cfg['package']) ? $cfg['package'] : '—',
        'filename' => basename($apkPath),
        'folder'   => $item,
        'dateStr'  => date('Y-m-d H:i', filemtime($apkPath)),
        'size'     => filesize($apkPath),
        'icon'     => $iconUrl,
    ];
}

usort($apps, function ($a, $b) {
    return strcmp($b['dateStr'], $a['dateStr']);
});

echo json_encode([
    'ok' => true,
    'apps' => $apps,
    'debug' => $debug,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);