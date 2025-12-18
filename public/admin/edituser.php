 <?php
 //page protection
   session_start();
      if(isset($_SESSION['username'])&& isset($_SESSION['role']) && $_SESSION['role']=="Admin"){
        $username= $_SESSION['username'];
    }else{
        header("Location: ../../index.html"); 
    }
   $servername = "localhost";
     $username = "root";
     $password = "";
     $dbname = "sgcs_db";
     $con;
    // Set connection with server

        $con = new mysqli($servername, $username, $password, $dbname);
        if($con->connect_error){
            die($con->connect_error);
        }
        //selecting records to auto fill form
        if (isset($_GET['id'])) {
 $id= $_GET['id'];

       
    
     $sql = "SELECT * FROM users  WHERE id = '$id'";
    $sql_query= $con->query($sql);
    if($sql_query->num_rows>0){
        while($row= $sql_query->fetch_assoc()){
        $name  = $row['FullName'];
          $gender= htmlentities($row['Gender']);
         $username= htmlentities($row['Username']);
         $password= htmlentities($row['Password']);
         $role=htmlentities($row['Role']);
    
    }
  }
  else{
   header("Location:users.php");
  }
}
        ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Admin Dashboard</title>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Font Awesome CDN -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../form.css">
<style>
    body{
        display:flex;
        justify-content:center;
    }
    </style>
</head>
<body>
 <div class="form-container" id="form" style="margin-top:20px">
                    <span  
                    style="color:blue;font-weight:bolder;font-size:15px;cursor:pointer"><a href="users.php"><i class ="fa fa-arrow-left"></i></a></span>
        <h2>Upadte user</h2>
        <form id="regform">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname" placeholder="Enter your full name" value="<?php echo $name ;?>" required>

            <label for="gender">Gender</label>
            <select name ="gender">
                <option value="Male" <?php  if($gender=="Male") echo "selected";?>>Male</option>
               <option value="Female" <?php  if($gender=="Female") echo"selected";?>>Female</option>
            </select>

            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Choose a username" value="<?php echo $username ;?>" required>

            <label for="password">Password</label>
            <input type="text" id="password" name="password"  placeholder="Enter your password" value="<?php echo $password ;?>" required>
              <label for="role">Role</label>
            <select id="role" name="role" required>
                 <option value="Admin" <?php  if($gender=="Admin") echo "selected";?>>Admin</option>
                 <option value="Accountant" <?php  if($gender=="Accountant") echo"selected";?>>Accountant</option>
               <option value="Receptionist" <?php  if($gender=="Receptionist") echo"selected";?>>Receptionist</option>
            </select>


            <button type="submit" style=" width: 100%;
            padding: 12px;
            background: #4b7bec;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;"><i class="fa fa-edit"></i>  Update</button>
        </form>
    </div>
    <script>
       //script to add user
       const urlParams = new URLSearchParams(window.location.search);
const id = urlParams.get("id");
const regform= document.getElementById("regform");
//const pagination= document.getElementById("pagination");
 regform.addEventListener("submit", async (e) => {
    e.preventDefault();

    //const password = document.getElementById("password").value.trim();
    const formData = new FormData(regform);
     const res = await fetch(`../../api/routes/userRoute.php?request=updateuser&&id=${id}`, {
      method: "POST",
      body: formData,
    }); 
    const data = await res.json();
    console.log(data.message);
      alert(data.message);
      window.location.href="users.php";
    
      return;
    }
 );
        </script>
</body>