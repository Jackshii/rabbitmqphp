#!/usr/bin/php
<?php
require_once('../path.inc');
require_once('../get_host_info.inc');
require_once('../rabbitMQLib.inc');
require_once __DIR__ . '/../connection.php';

function login($user, $pass) {
	global $sqlconnection;
	$result = $sqlconnection->query("select id, password, email from logininfo where username = '$user'");
    if ($row = $result->fetch_assoc()) {
	    $hash = $row['password'];
	    $email = $row['email'];
        if (password_verify($pass, $hash)) {
            $sessionkey = bin2hex(random_bytes(32));
            $sqlconnection->query("update logininfo set sessionkey = '$sessionkey' where id = " . $row['id']);
            $returnA = array();
	    $returnA['status'] = "success";
	    $returnA['session_key'] = $sessionkey;
	    $returnA['username'] = $user;
	    $returnA['email'] = $email;
	    return $returnA;
        }
    }
    return ["status"  => "error"] ;
}
function request($req) {
	echo "login request:" . PHP_EOL;
	var_dump($req);
	$user = $req['user'] ;
	$pass = $req['password'];
    echo "doing login process for '$user'" . PHP_EOL;
    return login($user, $pass,);
}
$server = new rabbitMQServer("../authBroker.ini", "loginServer");
echo "Login Listener Start" . PHP_EOL;
$server->process_requests('request');
?> 
