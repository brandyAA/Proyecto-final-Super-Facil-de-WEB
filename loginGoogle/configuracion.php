<?php
require_once 'vendor/autoload.php';

// Configura tus credenciales de Google
$clientID = '';
$clientSecret = '';
$redirectUri = '';



// Crear cliente Google
$client = new Google_Client();
$client->setClientId($clientID);
$client->setClientSecret($clientSecret);
$client->setRedirectUri($redirectUri);
$client->addScope("email");
$client->addScope("profile");

$client->setHttpClient(new \GuzzleHttp\Client([
    'verify' => 'C:\\xampp\\php\\extras\\ssl\\cacert.pem'
]));

?>