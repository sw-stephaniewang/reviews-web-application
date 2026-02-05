<?php
$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$title = 'Users';
require_once '../includes/header.php';
require_once '../includes/auth_check.php';
require_once '../db/conn.php';

// Get all users
if ($DEBUG) {
    echo '<h1 class="text-center text-success">Getting all users...</h1>';
}
try {
    $results = $usercrud->getUsers();
    if ($DEBUG) {
        echo '<h1 class="text-center text-success">$results = $usercrud->getUsers(); is done.</h1>';
    }
    $roles = $usercrud->getRoles();
    if ($DEBUG) {
        echo '<h1 class="text-center text-success">$results = $usercrud->getRoles(); is done.</h1>';
    }
} catch (PDOException $e) {
    echo '<h1 class="text-center text-danger">An error occurred.</h1>';
    echo '<h2 class="text-center text-danger">'.$e.'</h2>';
}
?>
<table class="table caption-top">
    <caption>Users</caption>
    <thead>
        <tr>
            <!-- <th scope="col">#</th> -->
            <th scope="col">Given Name</th>
            <th scope="col">Fmaily Name</th>
            <!-- <th scope="col">Date of Birth</th> -->
            <!-- <th scope="col">Email Address</th> -->
            <!-- <th scope="col">Telephone Number</th> -->
            <th scope="col">Role</th>
            <th scope="col">Actions</th>
        </tr>
        <?php while ($r = $results->fetch(PDO::FETCH_ASSOC)) {?>
            <tr>
                <!-- <td><?php echo $r['user_id']; ?></td> -->
                <td><?php echo $r['givenname']; ?></td>
                <td><?php echo $r['familyname']; ?></td>
                <!-- <td><?php echo $r['dateofbirth']; ?></td> -->
                <!-- <td><?php echo $r['emailaddress']; ?></td> -->
                <!-- <td><?php echo $r['contactnumber']; ?></td> -->
                <td><?php echo $r['name']; ?></td>
                <td>
                    <a href="view.php?id=<?php echo $r['user_id']; ?>" class="btn btn-primary">View<a/>
                    <a href="edit.php?id=<?php echo $r['user_id']; ?>" class="btn btn-warning">Edit<a/>
                    <a 
                    onclick="return confirm('Are you sure you want to delete this record?');"
                    href="delete.php?id=<?php echo $r['user_id']; ?>" 
                    class="btn btn-danger">Delete<a/>               
                 </td>
            </tr>        
        <?php } ?>
    </thead>
</table> 
<br/>
<?php require_once '../includes/footer.php'; ?>