<?php

include 'header.php';

$id = $_GET['id'];
$conn->prepare("DELETE FROM students WHERE id=:id")->execute(['id'=>$id]);
header('Location: students.php'); exit;
