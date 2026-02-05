<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'Edit Record';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
if ($DEBUG) {
    echo '$_SESSION[\'admin\']:';
    echo $_SESSION['admin'];
}
$authorized = false;
if ($_SESSION['admin']) {
    $authorized = true; // See comments in view.php
} else {
    if (isset($_GET['id']) && $_GET['id'] == $_SESSION['userid']) {
        $authorized = true;
    }
}
// $authorized = $_SESSION["admin"] || isset($_GET['id']) && $_GET['id'] == $_SESSION['userid'];

if ($authorized) {
    require_once '../db/conn.php';
    $results = $usercrud->getRoles();
    if (!isset($_GET['id'])) {
        include '../includes/errormessage.php';
        header("Location:/reviews/users/index.php");
    } else {
        $id = $_GET['id'];
        $user = $usercrud->getUserDetails($id);
        ?>
    <h1 class="text-center">Edit Record</h1>
    
    <form method="post" action="editpost.php">
        <input type="hidden" id="id" name="id" value="<?php echo $user['user_id']; ?>" />
        <div class="mb-3">
            <label for="givenname" class="form-label">Given Name</label>
            <input required type="text" class="form-control" value="<?php echo $user['givenname']; ?>" id="givenname" name="givenname">
        </div>
        <div class="mb-3">
            <label for="familyname" class="form-label">Last Name</label>
            <input required type="text" class="form-control" value="<?php echo $user['familyname']; ?>" id="familyname" name="familyname">
        </div>
        <div class="mb-3">
            <label for="dob" class="form-label">Date of Birth</label>
            <input required type="text" class="form-control" value="<?php echo $user['dateofbirth']; ?>" id="dob" name="dob">

        </div>
        <?php
        // Only give administrators the ability to change a user's role.
        if ($_SESSION['admin']) {
            ?>
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-select" aria-label="Select an your role on this website.">
                <option>Open this select menu to choose your area of expertise</option>
                <?php while ($r = $results->fetch(PDO::FETCH_ASSOC)) {?>
                <option value="<?php echo $r['role_id']; ?>"
                    <?php if ($r['role_id'] == $user['role_id']) {
                        echo 'selected=""';
                    }?>
                    >
                    <?php echo $r['name']; ?></option>      
                <?php } ?>
            </select>
        </div>
        <?php } else {?>
        <input type="hidden" id="role" name="role" value="<?php echo $user['role_id']; ?>" />    
        <?php } ?>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input required type="email" class="form-control" value="<?php echo $user['emailaddress']; ?>" id="email" name="email" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Telephone Number</label>
            <input type="tel" class="form-control" value="<?php echo $user['contactnumber']; ?>" id="phone" name="phone" aria-describedby="phoneHelp">
            <div id="phoneHelp" class="form-text">We'll never share your number with anyone else.</div>
            </div>          
        <div class="d-grid gap-2">
            <button type="submit" name="submit" class="btn btn-success" value="Submit">Save Changes</button>
        </div>
    </form>
    <?php
    }
} else {
    include '../includes/errormessage.php';
    header("Location:/reviews/users/index.php");
    exit("User is not authorized to use this page.");
}
?>
<a href="/reviews/users/index.php" class="btn btn-info">Back to List<a/>
<?php require_once '../includes/footer.php'; ?>