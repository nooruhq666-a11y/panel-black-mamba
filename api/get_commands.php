<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
$f = __DIR__.'/../db/commands.json';
$cmds = json_decode(@file_get_contents($f), true) ?: [];
file_put_contents($f, '[]', LOCK_EX);   // consomme la file
echo json_encode($cmds);