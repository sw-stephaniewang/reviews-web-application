<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
require_once '../includes/auth_check.php';
require_once '../db/conn.php';
if ($DEBUG) {
    echo 'Calling:$submit_btn_data = $_POST[\'submit\'];<br/>';
}
$submit_btn_data = $_POST['submit'];
if ($DEBUG) {
    echo '<h1 class="text-center text-success">In edit.php the submit button data is:'.$submit_btn_data.'.</h1>';
}
// Get values from post operation
if (isset($submit_btn_data)) {
    $id = $_POST['id'];
    $givenname = $_POST['givenname'];
    $familyname = $_POST['familyname'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];
    // Call CRUD function
    $result = $usercrud->editUser($id, $givenname, $familyname, $dob, $email, $phone, $role);
    // Redirect to index.php
    if ($result) {
        if ($DEBUG) {
            echo '<h1 class="text-center text-success">Your record has been updated!</h1>';
        }
        header("Location: /reviews/users/index.php");
    } else {
        echo '<h1 class="text-center text-danger">There was an error in updating your record.</h1>';
    }
} else {
    echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
}
echo '</body>';
