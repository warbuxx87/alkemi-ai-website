<?php


$STORE_MODE = "mailchimp";

// MailChimp API Key
$API_KEY =  "***REMOVED***";

// MailChimp List ID
$LIST_ID =  "430a3ee8bd";



require('MailChimp.php');



if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["email"])) {

	$email = $_POST["email"];
	/*PixelCent - get first name and last name*/
	$first_name = $_POST["first_name"];
	$last_name = $_POST["last_name"];

	header('HTTP/1.1 200 OK');
	header('Status: 200 OK');
	header('Content-type: application/json');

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
			/*
			$result = $MailChimp->call('lists/subscribe', array(
		                'id'                => $LIST_ID,
		                'email'             => array('email'=>$email),								
		                'double_optin'      => false,
		                'update_existing'   => true,
		                'replace_interests' => false,
		                'send_welcome'      => true,
		            ));
			*/
			
			/*PixelCent - send first name and last name to mailchimp*/
			$result = $MailChimp->call('lists/subscribe', array(
		                'id'                => $LIST_ID,
		                'email'             => array('email'=>$email),		
						'merge_vars'        => array('FNAME'=> $first_name, 'LNAME'=> $last_name),						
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
	} else {
		echo json_encode(array(
				"status" => "error",
				"type" => "ValidationError"
			));
	}
} else {
	header('HTTP/1.1 403 Forbidden');
	header('Status: 403 Forbidden');
}

?>
