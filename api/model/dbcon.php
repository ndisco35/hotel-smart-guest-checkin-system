<?php
   session_start();
// error_reporting(0);
// Import PHPMailer classes into the global namespace 
use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\SMTP; 
use PHPMailer\PHPMailer\Exception; 
$_SESSION['response']=" ";

class HotelClass{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "sgcs_db";
    public $con;
    // public $form_no;

    // Set connection with server
    public function __construct(){
        $this->con = new mysqli($this->servername, $this->username, $this->password, $this->dbname);
        if($this->con->connect_error){
            die($this->con->connect_error);
        }
    }
}
?>