<?php
require BASE_PATH."\api\model\dbcon.php";

//method for user registration
class User extends HotelClass{
public function  addUser($post){
try{
   if(!empty($post)){

            $name = $this->con->real_escape_string($_POST['fullname']);
              $gender = $this->con->real_escape_string($_POST['gender']);
            $username = $this->con->real_escape_string($_POST['username']);
            $password = $this->con->real_escape_string($_POST['password']);
            $role = $this->con->real_escape_string($_POST['role']);
            $reg_date = date("Y-m-d");
        
                        //checking if username exit before registration
            $sql = "SELECT * FROM users WHERE Username ='$username'";
            $sql_run = $this->con->query($sql);
            if($sql_run->num_rows > 0){
                  header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Username already exist!"
                    ]);
            } else{   $insert_user = "INSERT INTO users(FullName,Gender,Username, Password, Role,Reg_date)
                         VALUES(?, ?, ?, ?, ?, ?)";

                $stmt = $this->con->prepare($insert_user);
                $stmt->bind_param("ssssss", $name, $gender, $username, $password, $role, $reg_date);
                $stmt->execute();
                  if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "User Added Successfully",
                    
                    ]);
                    
                }
                else {
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Sorry error occurred Try again!: " . $this->con->error
                    ]);
                }

            }


            }
        }
catch( Exception $e){
   header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;
}
}
//login method
public function UserLogin($post){
    try {

        if(!empty($post)) {

            $username = $this->con->real_escape_string($_POST['username']);
            $password = $this->con->real_escape_string($_POST['password']);

            // Check if email exists
            $sql = "SELECT * FROM users WHERE username = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0) {

                $user = $result->fetch_assoc();

                // Verify password
                if(($password===$user['Password'])) {
                    // Password correct, login successful
                    $_SESSION['username'] = $user['Username'];
                     $_SESSION['fullname'] = $user['FullName'];
                      $_SESSION['role'] = $user['Role'];

                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "successful",
                        "role"=> $user['Role']
                    ]);
                    exit;

                } else {
                    // Password incorrect
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Incorrect password"
                    ]);
                    exit;
                }

            } else {
                // Email not found
                header("Content-Type: application/json");
                echo json_encode([
                    "message" => "Username does not exist"
                ]);
                exit;
            }

        }

    } catch(Exception $e) {
        header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;
    }
}

//@desc method to display all users
public function displayUsers(){
     try{
    
        $user_data = [];
        
         $sql = "SELECT * FROM  users ";
         
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){
            $user_data[]= $row;
         }
        
          header("Content-Type: application/json");
         echo json_encode([
            "user_data"=> $user_data

         ]);
    } catch (Exception $e) {

        header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;

    }
}
//method to update user infor
public function updateUser(){
try{
    if(isset($_GET['id'])){
    $id= $_GET['id'];}
     $name = $this->con->real_escape_string($_POST['fullname']);
              $gender = $this->con->real_escape_string($_POST['gender']);
            $username = $this->con->real_escape_string($_POST['username']);
            $password = $this->con->real_escape_string($_POST['password']);
            $role = $this->con->real_escape_string($_POST['role']);
// checking if id is valid
    // Check if email exists
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0) {
 $update_user = "UPDATE `users` SET FullName= '$name',Gender='$gender', Username='$username',Password='$password', Role='$role' WHERE id ='$id'";
$sql_run = $this->con->query($update_user);
  if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "User Updated Successfully"
                    
                    ]);
                    
                }

}else{
      header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Invalid user Id"
                    
                    ]);
}

}
catch (Exception $e){
 header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;
}
}

//function to delete
public function deleteUser(){
      if(isset($_GET['id'])){
    $id= $_GET['id'];}
    $delete_user= "DELETE FROM `users` where id ='$id'";
    $sql_run= $this->con->query($delete_user);
     if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "User Deleted Successfully"
                    
                    ]);
                    
                }else{
                      header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "error"
                    
                    ]);
                }
    
}
//funtion to display total users
public function Total_users(){
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM users");
     $total_users= $sql->fetch_assoc()['total'];
        header("Content-Type: application/json");
                    echo json_encode([
                        "totalusers" => $total_users
                    ]);
}
}
?>