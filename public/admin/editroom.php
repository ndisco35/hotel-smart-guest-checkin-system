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

       
    
     $sql = "SELECT * FROM rooms_tb  WHERE id = '$id'";
    $sql_query= $con->query($sql);
    if($sql_query->num_rows>0){
        while($row= $sql_query->fetch_assoc()){
        $number  = $row['Room_num'];
          $type= htmlentities($row['Room_type']);
         $price= htmlentities($row['Price']);
         $status= htmlentities($row['Status']);
    
    
    }
  }
  else{
   header("Location:rooms.php");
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
     <div class="form-container" id="form" style="margin-top:20px ;height:450px;">
                    <span  
                    style="color:blue;font-weight:bolder;font-size:15px;cursor:pointer"><a href="users.php"><i class ="fa fa-arrow-left"></i></a></span>
        <h2>Upadte Room Info</h2>
        <form id="regform">
            <label for="room_num">Room number</label>
            <input type="text" name="room_num" id="room_num" placeholder="room name" value="<?php echo $number ;?>" required>

            <label for="type">Room type</label>
            <select name ="type">
                <option value="VIP" <?php  if($type=="VIP") echo "selected";?>>VIP</option>
               <option value="REGULAR" <?php  if($type=="REGULAR") echo"selected";?>>REGULAR</option>
                <option value="SUITE" <?php  if($type=="SUITE") echo"selected";?>>SUITE</option>
            </select>

            <label for="price">Price</label>
            <input type="text" pattern="\d+" oninput="this.value=this.value.replace(/[^0-9]/g,'')"  name="price" id="price" placeholder="Choose a price" value="<?php echo $price ;?>" required>

         <label for="status">Status</label>
            <select id="status" name="status" required>
                 <option value="available" <?php  if($status=="available") echo "selected";?>>available</option>
                 <option value="occupied" <?php  if($gender=="occupied") echo"selected";?>>occupied</option>
               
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
           const price= document.getElementById("price");
        price.addEventListener("input", async (e) => {
            e.preventDefault();
            if(price.value<1){
                price.value=1;
            }
  }
);
       //script to add user
       const urlParams = new URLSearchParams(window.location.search);
const id = urlParams.get("id");
const regform= document.getElementById("regform");
//const pagination= document.getElementById("pagination");
 regform.addEventListener("submit", async (e) => {
    e.preventDefault();

    //const password = document.getElementById("password").value.trim();
    const formData = new FormData(regform);
     const res = await fetch(`../../api/routes/roomRoute.php?request=update&&id=${id}`, {
      method: "POST",
      body: formData,
    }); 
    const data = await res.json();
    console.log(data.message);
      alert(data.message);
      window.location.href="rooms.php";
    
      return;
    }
 );
        </script>
</body>