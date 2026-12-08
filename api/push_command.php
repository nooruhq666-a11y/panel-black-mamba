<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
$f = __DIR__.'/../db/commands.json';
$cmds = json_decode(@file_get_contents($f), true) ?: [];
$body = json_decode(file_get_contents('php://input'), true) ?: [];
$body['id'] = uniqid('cmd_', true);
$body['ts'] = time();
$cmds[] = $body;
file_put_contents($f, json_encode($cmds), LOCK_EX);
echo json_encode(['ok'=>true, 'id'=>$body['id']]);