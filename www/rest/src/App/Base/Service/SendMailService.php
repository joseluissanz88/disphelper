<?php

namespace App\Base\Service;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

class SendMailService {

    private $smtpserveraddress;
    private $smtpserverport;
    private $smptserverusername;
    private $smptserverpassword;
    private $smptserverauth;
    private $smptserversecurity;

    function __construct($smtpserveraddress = '', $smtpserverport = 25, $smptserverusername = '', $smptserverpassword = '', $smptserverauth = true, $smptserversecurity = 1) {
        $this->smtpserveraddress = $smtpserveraddress;
        $this->smtpserverport = $smtpserverport;
        $this->smptserverusername = $smptserverusername;
        $this->smptserverpassword = $smptserverpassword;
        $this->smptserverauth = $smptserverauth;
        $this->smptserversecurity = $smptserversecurity;
    }

    function getSmtpserveraddress() {
        return $this->smtpserveraddress;
    }

    function getSmtpserverport() {
        return $this->smtpserverport;
    }

    function getSmptserverusername() {
        return $this->smptserverusername;
    }

    function getSmptserverpassword() {
        return $this->smptserverpassword;
    }

    function getSmptserverauth() {
        return $this->smptserverauth;
    }

    function getSmptserversecurity() {
        return $this->smptserversecurity;
    }

    function setSmtpserveraddress($smtpserveraddress): void {
        $this->smtpserveraddress = $smtpserveraddress;
    }

    function setSmtpserverport($smtpserverport): void {
        $this->smtpserverport = $smtpserverport;
    }

    function setSmptserverusername($smptserverusername): void {
        $this->smptserverusername = $smptserverusername;
    }

    function setSmptserverpassword($smptserverpassword): void {
        $this->smptserverpassword = $smptserverpassword;
    }

    function setSmptserverauth($smptserverauth): void {
        $this->smptserverauth = $smptserverauth;
    }

    function setSmptserversecurity($smptserversecurity): void {
        $this->smptserversecurity = $smptserversecurity;
    }

    function sendMessage($from, $to, $subject, $message) {
        $mail = NULL;
        $mail = new PHPMailer(true);


       //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->isSMTP();
        $mail->Host = $this->smtpserveraddress;
        $mail->SMTPAuth = $this->smptserverauth;
        $mail->Username = $this->smptserverusername;
        $mail->Password = $this->smptserverpassword;
        if ($this->smptserversecurity == 1) {

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else if ($this->smptserversecurity == 2) {

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        }
        $mail->Port = $this->smtpserverport;
        $mail->setFrom($from);
        $mail->addAddress($to);
        $mail->addReplyTo($to);
        $mail->isHTML(TRUE);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->AltBody = $message;
        $mail->send();
    }

}
