#!/usr/bin/php
<?php
require_once('path.inc');
require_once('get_host_info.inc');
require_once('rabbitMQLib.inc');

$file = $argv[1];
$ver  = (int)$argv[2];

$client = new rabbitMQClient('deploymentBroker.ini', 'Deployment Listener');
$senddata = array();
$senddata['filename'] = basename($file);
$senddata['version']  = $ver;
$senddata['data']     = file_get_contents($file);
var_dump($senddata);

$deployment = $client->send_request($senddata);
var_dump($deployment);
?>
