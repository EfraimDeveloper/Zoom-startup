<?php

$assunto=$_POST['Assunto'];
$email=$_POST['email'];
$msg=$_POST['msg'];


?>


<?php

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
// require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output   
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'startupzoom2022@gmail.com';                     //SMTP username
    $mail->Password   = 'exqelbyblajeolsy';                               //SMTP password   amhcdgoyrmvumlio
    $mail->SMTPSecure = "tls";                                       //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('startupzoom2022@gmail.com');
     $mail->addAddress('startupzoom2022@gmail.com');        //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
       $mail->addReplyTo($email, 'Informação');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $assunto;
    $mail->Body    = $msg;
    $mail->AltBody = 'Zoom';

    $mail->send(); 
 
    echo 'Enviado com sucesso';
      
} catch (Exception $e) {
    
    echo "Erro ao enviar mensagem: {$mail->ErrorInfo}";
}
?>

<?php

