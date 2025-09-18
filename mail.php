<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'Pluggins/PHPMailer/vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                         //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                   //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'george.wanjiku@strathmore.edu';        //SMTP username
    $mail->Password   = 'tbgh imqb laac plqu';                  //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('george.wanjiku@strathmore.edu', 'ICS 2.2');
    $mail->addAddress('wanjikugeorge87@gmail.com', 'Samuel');
    //$mail->addAddress('sirwoosah@gmail.com', 'MwiziRaeli');     //Add a recipient
    //$mail->addAddress('ellen@example.com');               //Name is optional
    //$mail->addReplyTo('info@example.com', 'Information');
    //$mail->addCC('cc@example.com');
    //$mail->addBCC('bcc@example.com');

    //Attachments
    //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Welcome to ICS 2.2! Account Verification ';
    $mail->Body    = '<p>Hello Samuel<br>
                      <br>
                      You requested an account on ICS 2.2.<br>
                      <br>
                      In order to use this account, you need to <a href="https://your-registration-link.com">Click Here</a> to complete the registration process.<br>
                      <br>
                      Regards,<br>
                      Systems Admin<br>
                      ICS 2.2</p>
                       ';

// $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

$mail->send();
echo '<div>Your email has been sent successfully.</div>';
} catch (Exception $e) {
echo '<div>Your email could not be sent.<br>Mailer Error: ' . htmlspecialchars($mail->ErrorInfo) . '</div>';
}
?>