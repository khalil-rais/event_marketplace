<?php
// DirektbioMailService.php
 
namespace Drupal\reunir_devis\Services;
use PHPMailer\PHPMailer\PHPMailer;
use Drupal\Core\Site\Settings;
 
class ReunirMailService
{
    public function __construct(){}

	public function _notification_mail_smtp ($to_address, $to_cc, $body, $subject) {
		//error_reporting(E_ALL);
		$mail = new PHPMailer();
		
		$mail->IsSMTP(); // telling the class to use SMTP
		$mail->SMTPAuth = true; // enable SMTP authentication
		$mail->Port = 465; // set the SMTP port for the GMAIL server
		$mail->Host       = "smtp.gmail.com"; // SMTP server
		//$mail->SMTPDebug = 1; // enables SMTP debug information (for testing)
		// 1 = errors and messages
		// 2 = messages only
		$mail->Username   = "khalil.rais@reunir.com";     // SMTP server username
		$mail->Password   = settings::get('reunir_mail_pwd');            // SMTP server password

		$mail->SMTPSecure   = "ssl"; // option
		//$mail->IsSendmail();  // tell the class to use Sendmail		
		
		$mail->AddReplyTo("khalil.rais@reunir.com","Khalil Rais");
		$mail->From       = "khalil.rais@reunir.com";
		$mail->FromName   = "Projet Séminaire";
		$mail->addCC('khalil.rais@reunir.com', 'khalil rais');		
		$mail->AddAddress('khalil.rais@reunir.com');
		$mail->Subject = $subject;
		$mail->MsgHTML($body);
		$mail->AltBody = strip_tags($body); // optional, comment out and test
		
		if ($to_cc != null){		
			$mail->addCC('khalil.rais@prointernetsolutions.com');
		}
		if(!$mail->Send()) {
			\Drupal::logger('Reunir')->notice('_notification_mail_smtp: '."Mailer Error: " . $mail->ErrorInfo);
		}
		else{
			\Drupal::logger('Reunir')->notice('_notification_mail_smtp: e-mail sent.');
		}
	}

}