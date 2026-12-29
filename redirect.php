<?php
session_start();
include 'config.php';
require __DIR__ . '/vendor/autoload.php';
$googleConfig = __DIR__ . '/google_config.php';
if (is_file($googleConfig)) {
    require $googleConfig;
}
$client = new Google\Client;
$client->setClientId(defined('GOOGLE_CLIENT_ID') ? GOOGLE_CLIENT_ID : 'YOUR_GOOGLE_CLIENT_ID');
$client->setClientSecret(defined('GOOGLE_CLIENT_SECRET') ? GOOGLE_CLIENT_SECRET : 'YOUR_GOOGLE_CLIENT_SECRET');
$client->setRedirectUri('http://localhost/' . basename(__DIR__) . '/redirect.php');
if(isset($_GET['code'])){
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);
    $oauth = new Google\Service\Oauth2($client);
    $userinfo=$oauth->userinfo->get();
    $usern_name=$userinfo->name;
    $user_email=$userinfo->email;
    $sql=mysqli_query(connection(), "SELECT * FROM users WHERE email = '$user_email' && role = 'user'");
    if (mysqli_num_rows($sql) > 0) {
        $row = mysqli_fetch_assoc($sql);
        mysqli_query(connection(), "UPDATE users SET last_login = NOW() WHERE id = '$row[id]'");
        $_SESSION['user'] = $row['email'];
        header('location: index.php');
    } else {
        $sql = mysqli_query(connection(), "INSERT INTO users (name, email,role) VALUES ('$usern_name', '$user_email', 'user')");
        if ($sql) {
            $select_id=mysqli_query(connection(), "SELECT * FROM users WHERE email = '$user_email' && role = 'user'");
            $row = mysqli_fetch_assoc($select_id);
            mysqli_query(connection(), "insert into user_details(user_id) values('$row[id]')");
            $_SESSION['user'] = $user_email;
            header('location: index.php');
        }
    }
}