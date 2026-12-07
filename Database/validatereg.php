#!/usr/bin/php
<?php
require_once('../path.inc');
require_once('../get_host_info.inc');
require_once('../rabbitMQLib.inc');
require_once __DIR__ . '/../connection.php';
function register($user, $pass, $email) {
        global $sqlconnection;
	$checkdup=$sqlconnection->query("select * from logininfo where username = '$user'");
    if ($checkdup->num_rows > 0) {
	   $returnA = array();
           $returnA['status'] = "duplicate";
           return $returnA;

    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    if ($sqlconnection->query("insert into logininfo (username, password, email) values ('$user', '$hash', '$email')")) {
	    $returnA = array();
	    $returnA['status'] = "success";
	    return $returnA;
    } else {
	   $returnA = array();
           $returnA['status'] = "error";
           return $returnA;

    }
}
function request($req) {
	echo "Received registration request:" . PHP_EOL;
	var_dump($req);
	$user = $req['user'] ;
	$pass = $req['password'];
	$email = $req['email'];

    echo "doing registration process for '$user'" . PHP_EOL;
    return register($user, $pass, $email);
}
$server = new rabbitMQServer("../authBroker.ini", "registrationServer");
echo "Registration Listener start" . PHP_EOL;
$server->process_requests('request');
?> 
