<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
$f = __DIR__.'/../db/results.json';
$res = json_decode(@file_get_contents($f), true) ?: [];
file_put_contents($f, '[]', LOCK_EX);   // consomme
echo json_encode($res);