<?php

require BASE_PATH."\api\model\dbcon.php";

//method for adding room
class Room extends HotelClass{
public function  addRoom($post){
try{
   if(!empty($post)){

            $room_num = $this->con->real_escape_string($_POST['room_num']);
              $type = $this->con->real_escape_string($_POST['type']);
            $price = $this->con->real_escape_string($_POST['price']);
            $status= "available";
            $reg_date = date("Y-m-d");
        
                        //checking if room exit before submition
            $sql = "SELECT * FROM rooms_tb WHERE Room_num ='$room_num'";
            $sql_run = $this->con->query($sql);
            if($sql_run->num_rows > 0){
                  header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Room number already exist!"
                    ]);
            } else{   $insert_room = "INSERT INTO rooms_tb(Room_num,Room_type,Price,Status,Reg_date)
                         VALUES(?, ?, ?, ?, ?)";

                $stmt = $this->con->prepare($insert_room);
                if(!$stmt){
                     header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Sorry something went wrong",
                    
                    ]);
                }
                else{
                $stmt->bind_param("sssss", $room_num, $type, $price, $status,$reg_date);}
                $stmt->execute();
                  if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Room Added Successfully",
                    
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
//UPDATE ROOM
//method to update user infor
public function updateRoom(){
try{
    if(isset($_GET['id'])){
    $id= $_GET['id'];}
      $room_num = $this->con->real_escape_string($_POST['room_num']);
              $type = $this->con->real_escape_string($_POST['type']);
            $price = $this->con->real_escape_string($_POST['price']);
            $status= $this->con->real_escape_string($_POST['status']);
// checking if id is valid
            $sql = "SELECT * FROM rooms_tb WHERE id = ?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();

            if($result->num_rows > 0) {
 $update_room = "UPDATE `rooms_tb` SET Room_num= '$room_num',Room_type='$type', Price='$price',Status='$status' WHERE id ='$id'";
$sql_run = $this->con->query($update_room);
  if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Room Updated Successfully"
                    
                    ]);
                    
                }

}else{
      header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Invalid room Id"
                    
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
public function deleteRoom(){
      if(isset($_GET['id'])){
    $id= $_GET['id'];}
    $delete_room= "DELETE FROM `rooms_tb` where id ='$id'";
    $sql_run= $this->con->query($delete_room);
     if(!$this->con->error){
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Room Deleted Successfully"
                    
                    ]);
                    
                }else{
                      header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "error"
                    
                    ]);
                }
    
}

//fetching all rooms with pagination
public function fetchRooms(){

    try{
        $limit= 15;
        $page= isset($_GET['page'])? (int)$_GET['page']:1;
        //$status= isset($_GET['status'])? (int)$_GET['status']:"Pending";
        $status= '';
        if(isset($_GET['status'])){
            $status=$_GET['status'];
        }
        if($page<1){
            $page=1;
        }
        $data = [];
        $offset= ($page-1)*$limit;
        if($status){
         $sql = "SELECT * FROM rooms_tb  WHERE Status= '$status' LIMIT $offset, $limit";}
         else{
             $sql = "SELECT * FROM rooms_tb LIMIT $offset, $limit";
         }
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){
            $data[]= $row;
         }
         if($status){
         $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM rooms_tb WHERE Status= '$status'");}
         else{
             $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM rooms_tb");
         }
         $totalRows= $totalResult->fetch_assoc()['total'];
         $totalpages=Ceil($totalRows/$limit);

          header("Content-Type: application/json");
         echo json_encode([
            "data"=> $data,
            "page" =>$page,
            "TotalPages"=>$totalpages,
            "TotalRecords"=>$totalRows,
            "info"=> "page ".$page." / " .$totalpages

         ]);
    } catch (Exception $e) {

        header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;

    }
}

//method to select rom
public function selectRooms(){
    $sql = "SELECT * FROM rooms_tb  WHERE Status= 'available'";
        $data = [];
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){  
    $data[]= $row;
}

        header("Content-Type: application/json");
        echo json_encode([
            "data" => $data
        ]);
        exit;
}
//method to select cost
public function RoomPrice(){
   if(isset($_GET["id"])){
    $id= $_GET["id"];

   
    $sql = "SELECT Price FROM rooms_tb  WHERE Room_num= '$id'";
        
         $result= $this->con->query($sql);
         if($result->num_rows>0){
        $row= $result->fetch_assoc()['Price'];
         header("Content-Type: application/json");
         echo json_encode([
            "data"=> $row,
         ]);
     
        } else{
              header("Content-Type: application/json");
         echo json_encode([
            "data"=> "invalid room id",
         ]);
        }
}
}

//getting room count for dashbaord cards
//funtion to display total rooms
public function Total_rooms(){
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM rooms_tb");
     $total_rooms= $sql->fetch_assoc()['total'];
     echo $total_rooms;
}
//funtion to display active  rooms
public function Occupied_rooms(){
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM rooms_tb WHERE Status='occupied'");
     $occupied_rooms= $sql->fetch_assoc()['total'];
     echo $occupied_rooms;
}
//funtion to display available rooms
public function Available_rooms(){
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM rooms_tb WHERE Status='available'");
     $available_rooms= $sql->fetch_assoc()['total'];
     echo $available_rooms;
}
}
?>
