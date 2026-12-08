<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
$f = __DIR__.'/../db/results.json';
$res = json_decode(@file_get_contents($f), true) ?: [];
$body = json_decode(file_get_contents('php://input'), true) ?: [];
$body['received_at'] = time();
$res[] = $body;
file_put_contents($f, json_encode($res), LOCK_EX);
echo json_encode(['ok'=>true]);