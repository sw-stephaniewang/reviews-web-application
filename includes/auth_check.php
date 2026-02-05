<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
if (isset($_SESSION)) {
    if ($DEBUG) {
        echo "\$_SESSION:$_SESSION<br/>";
    }
    if (!isset($_SESSION['userid'])) {
        if ($DEBUG) {
            echo "userid was INcorrectly:".$_SESSION['userid'];
            echo "Go to <a href='/reviews/users/login.php'>/reviews/users/login.php</a>.";
        } else {
            header('Location:/reviews/users/login.php');
        }
    } else {
        if ($DEBUG) {
            echo "userid was correctly:".$_SESSION['userid'];
        }
    }
} else {
    if ($DEBUG) {
        echo '<h2 class="text-center text-danger">$_SESSION does NOT exist.<h2>';
        echo "Go to <a href='/reviews/users/login.php'>/reviews/users/login.php</a>.";
    } else {
        header('Location:/reviews/users/login.php');
    }
}
