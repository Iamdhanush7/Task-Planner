<?php
function sendSmtpMail($to, $subject, $plainBody) {
    $smtpHost = 'sandbox.smtp.mailtrap.io';
    $smtpPort = 587;
    $smtpUser = '750b8d52249b8e'; // Replace this
    $smtpPass = '788a341f9018d7'; // Replace this
    $fromEmail = 'no-reply@taskplanner.com';
    $fromName = 'Task Planner';

    $socket = fsockopen($smtpHost, $smtpPort, $errno, $errstr, 10);
    if (!$socket) return false;

    $read = fn() => fgets($socket, 512);
    $send = fn($cmd) => fwrite($socket, $cmd . "\r\n");

    $read();
    $send("EHLO localhost");
    while (strpos($read(), '250-') === 0); // consume all EHLO responses
    $send("AUTH LOGIN");
    $read();
    $send(base64_encode($smtpUser));
    $read();
    $send(base64_encode($smtpPass));
    $read();
    $send("MAIL FROM:<$fromEmail>");
    $read();
    $send("RCPT TO:<$to>");
    $read();
    $send("DATA");
    $read();

    $headers = "From: $fromName <$fromEmail>\r\n";
    $headers .= "To: <$to>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $email = $headers . "\r\n" . $plainBody;

    $send($email . "\r\n.");
    $read();
    $send("QUIT");
    fclose($socket);
    return true;
}
