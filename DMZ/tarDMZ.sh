#!/bin/bash
[ -f dmzvernum.txt ] && v=$(cat dmzvernum.txt) || v=1
name="dmz_v${v}.tar.gz"

tar -czf "$name" dmz.php
php /home/vboxuser/git/rabbitmqphp/Database/sendprocess.php "$name" "$v"
echo $((v + 1)) > dmzvernum.txt

