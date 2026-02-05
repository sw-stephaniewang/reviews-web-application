<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

$title = 'Delete Review';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
require_once '../db/conn.php';

if ($DEBUG) {
    echo '$_SESSION[\'admin\']:';
    echo $_SESSION['admin'];
}

$authorized = false;

if ($_SESSION['admin']) {
    $authorized = true;
} else {
    if (isset($_GET['id'])) {
        $review = $reviewcrud->getReviewInfo($_GET['id']);
        if ($review && $review['user_id'] == $_SESSION['userid']) {
            $authorized = true;
        }
    }
}

// not authorized
if (!$authorized) {
    include '../includes/errormessage.php';
    header("Location:/reviews/index.php");
    exit;
}



if (!isset($_GET['id'])) {
    echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
    header("Location:/reviews/index.php");
    exit;
}

$id = $_GET['id'];
$result = $reviewcrud->deleteReview($id);

if ($result) {
    if ($DEBUG) {
        echo '<h1 class="text-center text-success">The review has been deleted!</h1>';
    }
    header("Location:/reviews/index.php");
} else {
    echo '<h1 class="text-center text-danger">There was an error deleting this review.</h1>';
}
require_once '../includes/footer.php';
