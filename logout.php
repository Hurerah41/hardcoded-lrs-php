<?php
session_start();
// Check if the 'isLoggedin' session variable is not set or is false (i.e., the user is not logged in)
if(!($_SESSION["isLoggedin"] ?? false)){
    header("Location: login-form.php");
    exit();
}

if(isset($_GET["action"]) && $_GET["action"] === "logout_now"){
    session_unset();
    session_destroy();

    header("Location: login-form.php");
    exit();
}


?>