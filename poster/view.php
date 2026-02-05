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
    echo '$_SESSION[\'admin\']:';
    echo $_SESSION['admin'];
}

$authorized = false;

// Admin can edit/delete everything
if ($_SESSION['admin']) {
    $authorized = true;
} else {
    // Reviewers can only edit/delete their own parts
    if (isset($_GET['id'])) {
        $review = $reviewcrud->getReviewInfo($_GET['id']);
        if ($review && $review['user_id'] == $_SESSION['userid']) {
            $authorized = true;
        }
    }
}

if (!isset($_GET['id'])) {
    echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
} else {
    $id = $_GET['id'];
    $review = $reviewcrud->getReviewInfo($id);

    if (!$review) {
        echo '<h1 class="text-center text-danger">No results from the database. Please check details and try again.</h1>';
    } else {
        ?>
        
<h1 class="text-center text-success">Thanks for posting a review!</h1>

<div class="card" style="width: 18rem;">
            <div class="card-body">
                <h5 class="card-title">
                    <?php echo $review['entertainmentname']; ?>
                </h5>

                <!-- make img auto resize -->
                <img 
                    src="<?php echo $review['poster_url']; ?>" 
                    alt="Poster Image"
                    class="img-fluid mb-2"
                />

                <p class="card-text">
                    Review Text:<br/>
                    <?php echo nl2br($review['reviewtext']); ?>
                </p>

                <p class="card-text">
                    Rating out of 10: <?php echo $review['rating']; ?>
                </p>

            </div>
        </div>

        <a href="../index.php" class="btn btn-info">Back to List</a>

        <?php if ($authorized) { ?>
            <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning">Edit</a>
            <a onclick="return confirm('Are you sure you want to delete this review?');"
               href="delete.php?id=<?php echo $id; ?>"
               class="btn btn-danger">Delete</a>
        <?php } ?>

        <?php
    }
}
?>

<br/>
<?php require_once '../includes/footer.php'; ?>
