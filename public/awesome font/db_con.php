<?php
//$q=$_GET['q'];
//connection details
$host="localhost";
$password="";
$username="root";
$db_name="johnfolio";
$cookie_name='';
$cookie_value='';
//creating connection using oop
$connection=new mysqli($host,$username,$password,$db_name);
//checking if connection fails
if($connection->connect_error){
	die("error in connection: ".$connection->connect_error);}?>