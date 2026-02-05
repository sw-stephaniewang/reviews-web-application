<?php

$DEBUG = true;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

$title = 'Create Review';

require_once '../includes/header.php';
require_once '../db/conn.php';

// redirect user to login first
if (!isset($_SESSION['userid'])) {
    header("Location: ../users/login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $entertainmentname = $_POST['entertainmentname'];
    $poster_url = $_POST['poster_url'];
    $reviewtext = $_POST['reviewtext'];
    $rating = $_POST['rating'];
    $user_id = $_SESSION['userid'];

    // insert to database
    $isSuccess = $reviewcrud->insertReview(
        $entertainmentname,
        $poster_url,
        $user_id,
        $reviewtext,
        $rating
    );

    // to get the id of the last inserted record and updated
    if ($isSuccess) {
        $last_id = $pdo->lastInsertId();
        header("Location: reviewsubmit.php?id=$last_id");
        exit;
    } else {
        echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
    }
}

?>

<h1 class="text-center">Make a New Review</h1>

<form method="post" action="create.php">

    <div class="mb-3">
        <label for="entertainmentname" class="form-label">Entertainment's Name</label>
        <input required type="text" class="form-control" id="entertainmentname" name="entertainmentname">
        <table class="table caption-top">
        <caption>A movie, show, game, nature park, etc.</caption>
        </table>
    </div>
    

    <div class="mb-3">
        <label for="poster_url" class="form-label">URL of Entertainment's Poster</label>
        <input required type="text" class="form-control" id="poster_url" name="poster_url">
        <table class="table caption-top">
        <caption>Images from wikipedia are a good size.</caption>
        </table>
    </div>

    <div class="mb-3">
        <label for="reviewtext" class="form-label">Your Review Text</label>
        <textarea required class="form-control" id="reviewtext" name="reviewtext"></textarea>
    </div>

    <div class="mb-3">
        <label for="rating" class="form-label">Your Rating</label>
        <input required type="number" min="1" max="10" class="form-control d-inline-block" id="rating" name="rating" style="width: 80px;">
        <table class="table caption-top">
        <caption>Between 1 and 10, where 10 is the best possible rating.</caption>
        </table>
    </div>

    <div class="d-grid gap-2">
        <button type="submit" name="submit" value="Submit" class="btn btn-primary">
            Submit
        </button>
    </div>

</form>

<br/>

<?php require_once '../includes/footer.php'; ?>
