<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'Users';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
if ($DEBUG) {
    echo '$_SESSION[\'admin\']:';
    echo $_SESSION['admin'];
}
$authorized = false;
if ($_SESSION['admin']) {
    $authorized = true; // See comments in view.php
} else {
    if (isset($_GET['id']) && $_GET['id'] == $_SESSION['userid']) {
        $authorized = true;
    }
}
// $authorized = $_SESSION["admin"] || isset($_GET['id']) && $_GET['id'] == $_SESSION['userid'];

if ($authorized) {
    require_once '../db/conn.php';
    if (!isset($_GET['id'])) {
        echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
        header("Location:/reviews/users/index.php");
    } else {
        $id = $_GET['id'];
        $result = $usercrud->deleteUser($id);
        if ($result) {
            if ($DEBUG) {
                echo '<h1 class="text-center text-success">Your record has been updated!</h1>';
            }
            header("Location:/reviews/users/index.php");
        } else {
            echo '<h1 class="text-center text-danger">There was an error in updating your record.</h1>';
        }
    }
    echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
} else {
    include '../includes/errormessage.php';
    header("Location:/reviews/users/index.php");
    exit("User is not authorized to use this page.");
}
require_once '../includes/footer.php';
