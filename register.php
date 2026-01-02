<?php
require 'db.php';
try{
	if($_SERVER['REQUEST_METHOD']==="POST"){
	$student_id=$_POST['student_id'];
	$name =$_POST['name'];
	$password =$_POST['password'];
	$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
	$sql = "INSERT INTO students(student_id,full_name,password_hash) VALUES(?,?,?)";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$student_id,$name,$hashedPassword]);
	echo "student added succesfully";
	header("Refresh:2, url = login.php");
}
}catch(PDOException $e){
	die("Database error : ".$e ->getmessage());
}




?>





<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
</head>
<body>
<form method="POST">
	studentId: <input type="text" name="student_id">
	Name: <input type="text" name="name">
	Password: <input type="password" name="password">
	<button type="submit">Register</button>
</form>
</body>
</html>