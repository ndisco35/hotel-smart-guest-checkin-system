<?php
require_once 'db_con.php';
	$fname= $_POST['name'];
    $phone=$_POST['phone'];
    $email= $_POST['email'];
    $message=$_POST['message'];

    $address=$_POST['address'];

$statement=$connection->prepare("INSERT INTO messages(full_name,phone_no,email,address,message)VALUES(?,?,?,?,?)");
$statement->bind_param("sssss",$fname,$phone,$email,$address,$message);
if($statement->execute()){
	echo "Registration successful";
$statement->close();
$connection->close();}
?>
