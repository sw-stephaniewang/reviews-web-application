<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'Index';
require_once '../includes/header.php';
require_once '../db/conn.php';
?>
        <h1 class="text-center">Join Us!</h1>
        
        <form method="post" action="success.php">
            <div class="mb-3">
                <label for="givenname" class="form-label">Given Name</label>
                <input required type="text" class="form-control" id="givenname" name="givenname">
            </div>
            <div class="mb-3">
                <label for="familyname" class="form-label">Family Name</label>
                <input required type="text" class="form-control" id="familyname" name="familyname">
            </div>
            <div class="mb-3">
                <label for="dob" class="form-label">Date of Birth</label>
                <input required type="text" class="form-control" id="dob" name="dob">

            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input required type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Telephone Number</label>
                <input type="tel" class="form-control" id="phone" name="phone" value="" aria-describedby="phoneHelp">
                <div id="phoneHelp" class="form-text">We'll never share your number with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="username">Username: *</label>
                <input type="text" name="username" class="form-control" id="username" value=""></input>
            </div>
            <div class="mb-3">
                <label for="password">Password: *</label></td>
                <input type="password" name="password" class="form-control" id="password"></input>
            </div>
            <br/>
            <div class="d-grid gap-2">
                <button type="submit" name="submit" class="btn btn-primary" value="Submit">Join</button>
            </div>
        </form>
    
<?php require_once '../includes/footer.php'; ?>