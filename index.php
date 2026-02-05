<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

$title = 'View Reviews';
require_once 'includes/header.php';
require_once 'db/conn.php';

if ($DEBUG) {
    echo '<h1 class="text-center text-success">Getting all reviews...</h1>';
}

try {
    $results = $reviewcrud->getAllReviews();
    if ($DEBUG) {
        echo '<h1 class="text-center text-success">$results = $reviewcrud->getAllReviews(); is done.</h1>';
    }
} catch (PDOException $e) {
    echo '<h1 class="text-center text-danger">An error occurred.</h1>';
    echo '<h2 class="text-center text-danger">'.$e.'</h2>';
}
?>

<!-- add review button -->
<a href="poster/create.php" class="btn btn-warning">Make a new review!</a>

<table class="table caption-top">
    <caption>Reviews</caption>
    <thead>
        <tr>
            <!-- four options -->
            <th scope="col">Poster</th>
            <th scope="col">Reviewed Entertainment's Name</th>
            <th scope="col">Reviewer's Name</th>
            <th scope="col">Actions</th>
        </tr>
        <?php while ($r = $results->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td>
                    <img src="<?php echo $r['poster_url']; ?>" 
                         alt="Poster" 
                         width="150">
                </td>

                <td><?php echo $r['entertainmentname']; ?></td> 
                <!-- full name -->            
                <td><?php echo $r['givenname'].' '.$r['familyname']; ?></td>
                <td>
                    <a href="poster/view.php?id=<?php echo $r['review_id']; ?>" class="btn btn-primary">View</a>

                    <a href="poster/edit.php?id=<?php echo $r['review_id']; ?>" class="btn btn-warning">Edit</a>

                    <a onclick="return confirm('Are you sure you want to delete this review?');"
                       href="poster/delete.php?id=<?php echo $r['review_id']; ?>"
                       class="btn btn-danger">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </thead>
</table>

<br/><br/>

<?php require_once 'includes/footer.php'; ?>
