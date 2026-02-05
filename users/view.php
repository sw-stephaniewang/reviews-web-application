<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'View Record';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
if ($DEBUG) {
    echo '$_SESSION[\'admin\']:';
    echo $_SESSION['admin'];
}
$authorized = false;
if ($_SESSION['admin']) {
    $authorized = true; // Admin should be allowed to view, edit, and delete all users
} else {
    // Reviewers should only be allowed to view, edit, and delete their own user info
    if (isset($_GET['id']) && $_GET['id'] == $_SESSION['userid']) {
        $authorized = true;
    }
}
// $authorized = $_SESSION["admin"] || isset($_GET['id']) && $_GET['id'] == $_SESSION['userid']; // Cleaner way to set the authorization

if ($authorized) {
    require_once '../db/conn.php';

    if (!isset($_GET['id'])) {
        echo '<h1 class="text-center text-danger">Please check details and try again.</h1>';
    } else {
        $id = $_GET['id'];
        $result = $usercrud->getUserDetails($id);
        if (!$result) {
            echo '<h1 class="text-center text-danger">No results from the database. Please check details and try again.</h1>';
        } else {
            ?>
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">
            <?php echo $result['givenname'] . " " . $result['familyname'];?>
            </h5>
            <h6 class="card-subtitle mb-2 text-body-secondary">            
            <?php echo $result['username']; ?>
            </h6>
            <p class="card-text">Date Of Birth:
            <?php echo $result['dateofbirth']; ?>
            </p>
            <p class="card-text">Email Address:
            <?php echo $result['emailaddress']; ?>
            </p>
            <p class="card-text">Contact Number:
            <?php echo $result['contactnumber'];?>
            </p>
        </div>
    </div>
    <?php
        }
        ?>
    <a href="index.php" class="btn btn-info">Back to List<a/>
    <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning">Edit<a/>
    <a 
    onclick="return confirm('Are you sure you want to delete this record?');"
    href="delete.php?id=<?php echo $id; ?>" 
    class="btn btn-danger">Delete<a/>    
    <?php
    }
} else {
    include '../includes/errormessage.php';
    header("Location:/reviews/users/index.php");
    exit("User is not authorized to use this page.");
}
?>
<br/>
<?php require_once '../includes/footer.php'; ?>