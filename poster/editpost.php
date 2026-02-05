<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

require_once '../includes/session.php';
require_once '../includes/auth_check.php';
require_once '../db/conn.php';

$submit_btn_data = $_POST['submit'];

if ($DEBUG) {
    echo '<h1 class="text-center">In editpost.php the submit button data: '.$submit_btn_data.'</h1>';
}

if (isset($submit_btn_data)) {
    $review_id = $_POST['review_id'];
    $entertainmentname = $_POST['entertainmentname'];
    $poster_url = $_POST['poster_url'];
    $reviewtext = $_POST['reviewtext'];
    $rating = $_POST['rating'];
    $user_id = $_SESSION['userid'];

    $result = $reviewcrud->updateReview($review_id, $entertainmentname, $poster_url, $user_id, $reviewtext, $rating);

    if ($result) {
        header("Location: /reviews/index.php");
    } else {
        echo '<h1 class="text-center text-danger">There was an error updating your record.</h1>';
    }
} else {
    echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
}
