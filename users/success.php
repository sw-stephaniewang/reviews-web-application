<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'Success';
require_once '../includes/header.php';
require_once '../db/conn.php';

$submit_btn_data = $_POST['submit'];
if ($DEBUG) {
    echo '<h1 class="text-center text-success">In success.php the submit button data is:'.$submit_btn_data.'.</h1>';
}
if (isset($submit_btn_data)) {
    $givenname = $_POST['givenname'];
    $familyname = $_POST['familyname'];
    $dob = $_POST['dob'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $plaintext_password = $_POST['password'];

    // Call function to insert and track if success or not
    $isSuccess = $usercrud->insertUser($givenname, $familyname, $dob, $email, $phone, $username, $plaintext_password);

    if ($isSuccess) {
        echo '<h1 class="text-center text-success">Welcome to the Entertainment Review System!</h1>';
    } else {
        echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
    }
} else {
    echo '<h1 class="text-center text-danger">There was an error in processing.</h1>';
}
?>
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">
            <?php echo $_POST['givenname'] . " " . $_POST['familyname'];?>
            </h5>
            <h6 class="card-subtitle mb-2 text-body-secondary">Username:            
                <?php echo $_POST['username']; ?>
            </h6>
            <p class="card-text">Date Of Birth:
                <?php echo $_POST['dob']; ?>
            </p>
            <p class="card-text">Email Address:
                <?php echo $_POST['email']; ?>
            </p>
            <p class="card-text">Telephone Number:
                <?php echo $_POST['phone']; ?>
            </p>
        </div>
    </div>
<?php require_once '../includes/footer.php'; ?>