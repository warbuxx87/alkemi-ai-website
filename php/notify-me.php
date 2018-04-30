<?php


$STORE_MODE = "mailchimp";

// MailChimp API Key
$API_KEY =  "***REMOVED***";

// MailChimp List ID
$LIST_ID =  "430a3ee8bd";



require('MailChimp.php');



if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["email"])) {

	$email = $_POST["email"];

	header('HTTP/1.1 200 OK');
	header('Status: 200 OK');
	header('Content-type: application/json');

$secret="***REMOVED***";
$response=$_POST["captcha"];

$verify=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secret}&response={$response}");
$captcha_success=json_decode($verify);
if ($captcha_success->success==false) {
  //This user was not verified by recaptcha.
  		echo json_encode(array(
  				"status" => "error",
  				"type" => "ValidationError"
  			));
  }
else if ($captcha_success->success==true) {
  //This user is verified by recaptcha
  // Checking if the email writing is good
  if(filter_var($email, FILTER_VALIDATE_EMAIL)) {

    // The part for the storage in a .txt
    if ($STORE_MODE == "file") {

      // SUCCESS SENDING
      if(@file_put_contents($STORE_FILE, strtolower($email)."\r\n", FILE_APPEND)) {
        echo json_encode(array(
            "status" => "success"
          ));
      // ERROR SENDING
      } else {
        echo json_encode(array(
            "status" => "error",
            "type" => "FileAccessError"
          ));
      }

    // The part for the storage in Mailchimp
    } elseif ($STORE_MODE == "mailchimp") {

      $MailChimp = new \Drewm\MailChimp($API_KEY);

      $result = $MailChimp->call('lists/subscribe', array(
                    'id'                => $LIST_ID,
                    'email'             => array('email'=>$email),
                    'double_optin'      => false,
                    'update_existing'   => true,
                    'replace_interests' => false,
                    'send_welcome'      => true,
                ));

      // SUCCESS SENDING
      if($result["email"] == $email) {
        echo json_encode(array(
            "status" => "success"
          ));
      // ERROR SENDING
      } else {
        echo json_encode(array(
            "status" => "error",
            "type" => $result["name"]
          ));
      }
    // ERROR
    } else {
      echo json_encode(array(
          "status" => "error",
        ));
    }
  // ERROR DURING THE VALIDATION
  }

}}



?>
