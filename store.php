<?php
require_once 'config.php';
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$matric_no = trim($_POST['matric_no'] ?? '');
$department = trim($_POST['department'] ?? '');
$stmt = $pdo->prepare('INSERT INTO items (name,email,matric_no,department) VALUES (:name,:email,:matric_no,:department)');
$stmt->execute([':name'=>$name,':email'=>$email,':matric_no'=>$matric_no,':department'=>$department]);
header('Location: index.php');
?>