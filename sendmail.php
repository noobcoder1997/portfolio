<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
     $mail->isSMTP();  
    $mail->isHTML(false);                                          //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'noobcoder1997@gmail.com';                   //SMTP username
    $mail->Password   = 'mwmkkmiwnrnagxjx ';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;
    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom(htmlentities($_POST['email']), '');
    $mail->addAddress('noobcoder1997@gmail.com', '');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    // //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = htmlentities($_POST['phone']). " - " .htmlentities($_POST['name']);
    $mail->Body    = htmlentities($_POST['message']). " - <br>" .htmlentities($_POST['email']);
    $mail->AltBody = htmlentities($_POST['message']). " - " .htmlentities($_POST['email']);

    $mail->send();
    // If the email is sent successfully, display a success message
    echo "Message has been sent";
} catch (Exception $e) {
    // If an error occurs, catch it and display the error message
    // This is useful for debugging purposes
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}