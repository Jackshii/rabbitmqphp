<?php
    require_once('/var/www/vendor/autoload.php');

    function sendCode($email, $code) {
        $creds = parse_ini_file('/var/www/mail.ini', true);

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $creds['gmail']['USER'];
        $mail->Password = $creds['gmail']['PASSWORD'];
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom($creds['gmail']['USER'], 'Project DORA');
        $mail->addAddress($email);
        $mail->Subject = 'Your 2FA Login Code';
        $mail->Body = "Your login code is: " . $code . "\nIt expires in XXXXXXXX minutes.";

        return $mail->send();
    }
?>