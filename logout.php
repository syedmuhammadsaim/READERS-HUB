<?php 
session_start();
session_unset();
session_destroy();
if(isset($_GET['redirect'])){
    $redirect = $_GET['redirect'];
    if($redirect=='admin'){
        header('location:user_signin.php');
    }else{
        header("location:$redirect");
    }
}