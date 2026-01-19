<?php
// config.php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$host = 'localhost';
$dbname = 'mng_student';
$user = 'root';
$pass = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$user,$pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: ".$e->getMessage());
}
?>
