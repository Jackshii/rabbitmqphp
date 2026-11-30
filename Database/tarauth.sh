#!/bin/bash
[ -f authvernum.txt ] && v=$(cat authvernum.txt) || v=1
name="auth_v${v}.tar.gz"

tar -czf "$name" validatelogin.php validatereg.php
php /home/eric/git/rabbitmqphp/Database/sendprocess.php "$name" "$v"
echo $((v + 1)) > authvernum.txt

