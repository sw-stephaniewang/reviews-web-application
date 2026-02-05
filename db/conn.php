<?php

$DEBUG = false;
if ($DEBUG) {
    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}
$host = 'localhost'; // '127.0.0.1'
$db = 'reviews_db';
$usercrud = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $usercrud, $pass);
    if ($DEBUG) {
        echo 'Database connection successful.';
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($DEBUG) {
        echo 'setAttribute called on the database connection object.';
    }
} catch (PDOException $e) {
    echo "<h1 class='text-danger'>Database connection failed.</h1>";
    if ($DEBUG) {
        echo "<pre>$e->getMessage()</pre>";
    }
    throw new PDOException($e->getMessage());
}

require_once 'reviewcrud.php';
$reviewcrud = new reviewcrud($pdo);
if ($DEBUG) {
    echo "<h1 class='text-center text-success'>reviewcrud object given the pdo object</h1>";
}
require_once 'usercrud.php';
$usercrud = new usercrud($pdo);
if ($DEBUG) {
    echo "<h1 class='text-center text-success'>usercrud object given the pdo object</h1>";
}
