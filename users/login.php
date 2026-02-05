<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'User Login';
require_once '../includes/header.php';
require_once '../db/conn.php';
// If data was submitted by a form post request, then get the username.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = strtolower(trim($_POST['username']));
    $plaintext_password = $_POST['password'];
    $result = $usercrud->getUser($username, $plaintext_password);

    // echo "<div>$username</div>";

    if (!$result) {
        echo '<div class="alert alert-danger">Username or Password is incorrect! Please try again. </div>';
    } else {
        $_SESSION["username"] = $username;
        $_SESSION["userid"] = $result["user_id"];
        $_SESSION["admin"] = ($result["role_id"] == 2); // Administrators have a role ID of 2, all other users have an ID of 1

        if ($DEBUG) {
            echo "<div>username:" . $_SESSION['username'] . ", userid:" . $_SESSION['userid'] . ", admin: " . $_SESSION["admin"] . "</div>";
            echo "Go to <a href='../index.php'>../index.php</a>.";
        } else {
            header("Location:../index.php");
        }
    }
}
?>
    <h1 class="text-center"><?php echo $title; ?></h1>
    <!-- 
    
     -->
    <form method="post" action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>">
        <table class="table table-sm">
            <thead>
                <tr>
                <th>Login to this website.</th>
                <th>Both username and password are required.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><label for="username">Username: *</label></td>
                    <td>
                        <input type="text" name="username" class="form-control" id="username" 
                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                            echo $_POST['username'];
                        } ?>"></input>
                        <?php if (empty($username) && $_SERVER['REQUEST_METHOD'] == 'POST') {
                            echo "<p class='text-danger'>$username_error</p>";
                        } ?>
                    </td>
                </tr>
                <tr>
                    <td><label for="password">Password: *</label></td>
                    <td>
                        <input type="password" name="password" class="form-control" id="password"></input>
                        <?php if (empty($password) && isset($password_error)) {
                            echo "<p class='text-danger'>$password_error</p>";
                        } ?>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="d-grid gap-2">
            <input type="submit" value="Login" class="btn btn-primary"/>
        </div>
        <br/>
        <p  class='text-center text-success' style="font-size:2em;"><strong>Don't have an account yet? Then <a href="join.php">join us and sign up for a user account</a>!</strong></p>
    </form>
    <br/>
    <br/>        
    <br/>
    <br/>
<?php require_once '../includes/footer.php'; ?>