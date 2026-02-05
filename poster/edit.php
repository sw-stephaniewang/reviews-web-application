<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

$title = 'Edit Record';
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
    if (isset($_GET['id']) && isset($_SESSION['userid'])) {
        $review = $reviewcrud->getReviewInfo($_GET['id']);
        if ($review && $review['user_id'] == $_SESSION['userid']) {
            $authorized = true;
        }
    }
}

if (!$authorized) {
    include '../includes/errormessage.php';
    header("Location:/reviews/index.php");
    exit;
}


if (!isset($_GET['id'])) {
    include '../includes/errormessage.php';
    header("Location:/reviews/index.php");
    exit;
}

$id = $_GET['id'];
$review = $reviewcrud->getReviewInfo($id);

if (!$review) {
    echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
    exit;
}
?>

<h1 class="text-center">Edit Record</h1>

<form method="post" action="editpost.php">
    <input type="hidden" id="review_id" name="review_id"
           value="<?php echo $review['review_id']; ?>" />

    <div class="mb-3">
        <label for="entertainmentname" class="form-label">Entertainment Name</label>
        <input required type="text" class="form-control" value="<?php echo $review['entertainmentname']; ?>" id="entertainmentname" name="entertainmentname" >
        <table class="table caption-top">
        <caption>A movie, show, game, nature park, etc.</caption>
        </table>
    </div>

    <div class="mb-3">
        <label class="form-label"><strong>Old Poster:</strong></label><br/>
        <img src="<?php echo $review['poster_url']; ?>" alt="Old Poster" class="img-fluid mb-2">
    </div>
    
    <div class="mb-3">
        <label for="poster_url" class="form-label">URL of Entertainment's Poster</label>
        <input required type="text" class="form-control" value="<?php echo $review['poster_url']; ?>" id="poster_url" name="poster_url">
        <table class="table caption-top">
        <caption>Images from wikipedia are a good size.</caption>
        </table>
    </div>

    <div class="mb-3">
        <label for="reviewtext" class="form-label">Your Review Text</label>
        <textarea required class="form-control" id="reviewtext" name="reviewtext"><?php
            echo $review['reviewtext'];
?></textarea>
    </div>

    <div class="mb-3">
        <label for="rating" class="form-label">Your Rating</label>
        <input required type="number" min="1" max="10" class="form-control d-inline-block" id="rating" name="rating" style="width: 80px;"
        value="<?php echo $review['rating']; ?>">
               <table class="table caption-top">
        <caption>Between 1 and 10, where 10 is the best possible rating.</caption>
        </table>
    </div>

    <div class="d-grid gap-2">
        <button type="submit" name="submit" value="Submit"
                class="btn btn-success">Save Changes</button>
    </div>
</form>

<a href="../index.php" class="btn btn-info mt-3">Back to List</a>

<?php require_once '../includes/footer.php'; ?>
