#!/usr/bin/php
<?php
require_once('/home/eric/git/rabbitmqphp/path.inc');
require_once('/home/eric/git/rabbitmqphp/get_host_info.inc');
require_once('/home/eric/git/rabbitmqphp/rabbitMQLib.inc');

$file = $argv[1];
$ver  = (int)$argv[2];
$client = new rabbitMQClient('../deploymentBroker.ini', 'Deployment Listener');
$res = $client->send_request([
    'filename' => basename($file),
    'version'  => $ver,
    'data'     => base64_encode(file_get_contents($file))
]);
var_dump($res);
?>
