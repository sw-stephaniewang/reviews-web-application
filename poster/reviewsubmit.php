<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

$title = 'View Review';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
require_once '../db/conn.php';

if ($DEBUG) {
    echo '$_SESSION[\'userid\']: ';
    echo $_SESSION['userid'];
}

if (!isset($_GET['id'])) {
    echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
    require_once '../includes/footer.php';
    exit;
}

$id = $_GET['id'];
$review = $reviewcrud->getReviewInfo($id);

if (!$review) {
    echo '<h1 class="text-center text-danger">No results from the database. Please check details and try again.</h1>';
    require_once '../includes/footer.php';
    exit;
}
?>

<h1 class="text-center text-success mt-4">Thanks for posting a review!</h1>

<div class="container mt-4">
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">
                <?php echo $review['entertainmentname']; ?>
            </h5>

            <img src="<?php echo $review['poster_url']; ?>" class="img-fluid mb-3" alt="Poster Image">

            <p class="card-text"> Review Text:<br/>
                <?php echo nl2br($review['reviewtext']); ?>
            </p>

            <p class="card-text">
                Rating out of 10: <?php echo $review['rating']; ?>
            </p>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
