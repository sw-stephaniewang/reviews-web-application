<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
// This includes the session_start() to resume the session on this page. It identifies the session that needs to be destroyed.
include_once '../includes/session.php';
// session_destroy() destroys the session. Then the header() function redirects to the home page.
session_destroy();
header('Location:/reviews/users/login.php');
