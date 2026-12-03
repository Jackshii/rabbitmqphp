#!/bin/bash
cd /home/eric/git/rabbitmqphp/Database
php dbprocesses.php & php validatelogin.php & php validatereg.php & cd /home/eric/git/rabbitmqphp && php dbErrorLogListener.php  
