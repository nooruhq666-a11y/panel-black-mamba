<?php
// api/list_apps.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$ROOT = dirname(__DIR__);   // dossier parent (racine du panel)
$apps = [];

// Parcourt les dossiers à la racine (mais exclut 'api', '.git', etc.)
$exclude = ['api', '.git', '.htaccess', 'index.php', 'apk-secure_security_hard_hard_hard-black_mamba-panel'];

foreach (scandir($ROOT) as $item) {
    if ($item === '.' || $item === '..') continue;
    if (in_array($item, $exclude)) continue;

    $folder = "$ROOT/$item";
    if (!is_dir($folder)) continue;

    // Cherche l'APK final : "<nom_du_dossier>.apk" à la racine du dossier
    $apkPath = "$folder/$item.apk";

    // Cherche aussi n'importe quel *.apk à la racine du dossier
    if (!file_exists($apkPath)) {
        foreach (glob("$folder/*.apk") as $candidate) {
            $apkPath = $candidate;
            break;
        }
    }

    if (!file_exists($apkPath)) continue;   // pas d'APK → skip

    // Lit la config dropper pour récupérer name/package
    $dropperCfg = "$folder/DROPPER/dropper_config.json";
    $payloadCfg = "$folder/PAYLOAD/payload_config.json";

    $cfg = null;
    if (file_exists($dropperCfg)) {
        $cfg = json_decode(file_get_contents($dropperCfg), true);
    } elseif (file_exists($payloadCfg)) {
        $cfg = json_decode(file_get_contents($payloadCfg), true);
    }

    // Icône (préfère payload_icon, sinon dropper_icon)
    $iconUrl = null;
    if (file_exists("$folder/PAYLOAD/payload_icon.png")) {
        $iconUrl = "/$item/PAYLOAD/payload_icon.png";
    } elseif (file_exists("$folder/DROPPER/dropper_icon.png")) {
        $iconUrl = "/$item/DROPPER/dropper_icon.png";
    }

    $apps[] = [
        "name"       => $cfg["name"] ?? $item,
        "package"    => $cfg["package"] ?? "—",
        "filename"   => basename($apkPath),
        "folder"     => $item,
        "dateStr"    => date("Y-m-d H:i", filemtime($apkPath)),
        "size"       => filesize($apkPath),
        "icon"       => $iconUrl,
    ];
}

// Tri par date desc
usort($apps, fn($a, $b) => strcmp($b["dateStr"], $a["dateStr"]));

echo json_encode(["ok" => true, "apps" => $apps]);