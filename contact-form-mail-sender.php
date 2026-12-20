
<?php
/**
 * This example shows how to handle a simple contact form.
 */

//Import PHPMailer classes into the global namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer;

if(isset($_POST['submit'])){

    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $whatsapp = trim((string) ($_POST['whatsapp'] ?? ''));
    $state = trim((string) ($_POST['state'] ?? ''));
    $course = trim((string) ($_POST['course'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $courses = ['Neet UG', 'Neet PG', 'Neet SS', 'Engineering', 'Others'];
    if ($name === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($course, $courses, true) || preg_match('/[\r\n]/', $name)) {
        http_response_code(400);
        exit('Please provide your name, a valid email, phone number and course.');
    }
    $safe = static function ($value) {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    };
    //Create a new PHPMailer instance


    try {
    //Tell PHPMailer to use SMTP - requires a local mail server

    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'sg2plcpnl0113.prod.sin2.secureserver.net';        // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'submissions@leopride.in';                     // SMTP username
    $mail->Password   = ';a~VtLxho.5!';                               // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 465;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    $mail->setFrom('consult@leopride.in', 'LeoPride Career Solutions');
    $mail->addAddress($email, $name);       // Add a recipient          // Name is optional
    $mail->addReplyTo($email, $name);
    $mail->addCC('consult@leopride.in');
    $mail->addBCC('support@icsoln.com');


    $mail->isHTML(true);    
    $mail->Subject = "Contact form submitted by $name"; // This is your subject

    $mail->Body = 'Hi ' . $safe($name) . ', <br/> We have received the following details.<br /><br />'
        . 'Name: ' . $safe($name) . '<br />Phone: ' . $safe($phone)
        . '<br />Email: ' . $safe($email) . '<br />WhatsApp number: ' . $safe($whatsapp)
        . '<br />State: ' . $safe($state) . '<br />Course: ' . $safe($course)
        . '<br />Comment: ' . nl2br($safe($message))
        . '<br /><br />We will get back to you as soon as possible. In case you think we missed it, please call us at 9911203280<br /><br />Thanks<br />LeoPride Career Solutions<br />https://leopride.in';
    $mail->send();
    //header("Location: https://leopride.in/success.php");
    echo "<script>window.location = 'https://leopride.in/success.php'</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo} <br/> Please contact consult@leopride.in";

    }
        
}
?>
