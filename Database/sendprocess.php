#!/usr/bin/php
<?php
require_once('/home/eric/git/rabbitmqphp/path.inc');
require_once('/home/eric/git/rabbitmqphp/get_host_info.inc');
require_once('/home/eric/git/rabbitmqphp/rabbitMQLib.inc');

$file = $argv[1];
$ver  = (int)$argv[2];

$client = new rabbitMQClient('/home/eric/git/rabbitmqphp/deploymentBroker.ini', 'Deployment Listener');
$senddata = array();
$senddata['filename'] = basename($file);
$senddata['version']  = $ver;
$infodata['data']     = file_get_contents($file);
var_dump($senddata);

$senddeployment = $client->send_request($infoA);
var_dump($deployment);
?>
