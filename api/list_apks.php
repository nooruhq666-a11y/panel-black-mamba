<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$uploadDir = __DIR__ . '/apk-secure_security_hard_hard_hard-black_mamba-panel/';
$apps = [];

if (is_dir($uploadDir)) {
    foreach (scandir($uploadDir) as $f) {
        if (substr($f, -4) !== '.apk') continue;
        $path = $uploadDir . $f;
        $meta = [];
        $metaPath = $path . '.meta.json';
        if (file_exists($metaPath)) {
            $meta = json_decode(file_get_contents($metaPath), true) ?: [];
        }

        // Icône à côté (même nom de base, .png)
        $iconName = pathinfo($f, PATHINFO_FILENAME) . '.png';
        $iconUrl = file_exists($uploadDir . $iconName)
            ? 'apk-secure_security_hard_hard_hard-black_mamba-panel/' . $iconName
            : null;

        $apps[] = [
            'name'     => $meta['name']    ?? pathinfo($f, PATHINFO_FILENAME),
            'package'  => $meta['package'] ?? '',
            'dateStr'  => $meta['date']    ?? date('Y-m-d H:i:s', filemtime($path)),
            'size'     => filesize($path),
            'icon'     => $iconUrl,
            'filename' => $f,
            'url'      => 'apk-secure_security_hard_hard_hard-black_mamba-panel/' . $f,
        ];
    }
    // Trie par date décroissante
    usort($apps, fn($a, $b) => strcmp($b['dateStr'], $a['dateStr']));
}

echo json_encode(['ok' => true, 'apps' => $apps]);