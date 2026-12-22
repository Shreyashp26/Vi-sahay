<?php
require_once __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

$accountSid = getenv('TWILIO_ACCOUNT_SID');
$authToken = getenv('TWILIO_AUTH_TOKEN');
$twilioNumber = getenv('TWILIO_FROM_NUMBER');
$toNumber = getenv('TWILIO_TO_NUMBER');

if (!$accountSid || !$authToken || !$twilioNumber || !$toNumber) {
    http_response_code(500);
    exit('Twilio is not configured. Set TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN, TWILIO_FROM_NUMBER and TWILIO_TO_NUMBER.');
}

$name = $_POST['name'];
$number = $_POST['number'];
$message = $_POST['message'];

$client = new Client($accountSid, $authToken);

$client->messages->create(
  $toNumber,
  array(
    'from' => $twilioNumber,
    'body' => "From $name 
    Phone number:$number
    $message",
  )
);

?>

<?php 
header("Location: http://localhost/MyProject/Project/index.php");
exit();
?>