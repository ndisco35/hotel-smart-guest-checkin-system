<?php
require BASE_PATH."\api\model\dbcon.php";
require "fpdf/fpdf.php";
//method for adding room
class Checkin extends HotelClass{
public function  addGuest($post){
try{
   if(!empty($post)){

            $name = $this->con->real_escape_string($_POST['fullname']);
              $gender = $this->con->real_escape_string($_POST['gender']);
            $occupant = $this->con->real_escape_string($_POST['occupant']);
                 $duration = $this->con->real_escape_string($_POST['duration']);
                  $room = $this->con->real_escape_string($_POST['room']);
                   $bill = $this->con->real_escape_string($_POST['bill']);
                     $cost = $this->con->real_escape_string($_POST['cost']);
            $checkin_date = date("Y-m-d");
            $receptionist= $_SESSION['fullname'];
              $random_number= mt_rand(10,99);
              $attach_code= "_".$random_number;
              $status= "in";
              //generating checkout date based on checkin date and duration
              $add_day = new DateTime($checkin_date);
            $add_day->modify("+ $duration days");
              
              $checkout_date=$add_day->format("Y-m-d");;
              //generating checkin_id
                $random_id= mt_rand(10000,99999);
                 $digits= str_split($random_id);
                    shuffle($digits);
                     $id_shuffle= implode('', $digits);
                $checkout_id= "CHECKOUT_".$id_shuffle;
        
                        //checking if guest name already exist in the system before submition
           
            
            $insert_guest = "INSERT INTO checkin_tb(Guest_name,Gender,Occupant,Room,Cost,Duration,Bill,Checkin_date,Receptionist,Status,Checkin_id,Checkout_date)
                         VALUES(?, ?,?, ?, ?, ?,?,?,?,?,?,?)";

                $stmt = $this->con->prepare($insert_guest);
                if(!$stmt){
                     header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Sorry something went wrong",
                    
                    ]);
                }
                else{
                $stmt->bind_param("ssssssssssss", $name, $gender, $occupant, $room,$cost,$duration,$bill,$checkin_date,$receptionist,$status,$checkout_id,$checkout_date);}
                $stmt->execute();
                  if(!$this->con->error){

                    // update checkin room status
                $update_room = "UPDATE `rooms_tb` SET Status= 'occupied'  WHERE Room_num ='$room'";
            $sql_run = $this->con->query($update_room);
                    header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Guest check-in Successfully",
                    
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
catch( Exception $e){
   header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;
}
}


//@desc method to display all checkin details.
public function displayCheckIns(){
     try{
        $limit= 15;
        $today= date("Y-m-d");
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
         $sql = "SELECT * FROM checkin_tb  WHERE Checkin_date= '$today' and Status = 'in'  ORDER BY id DESC LIMIT $offset, $limit";}
         else{
             $sql = "SELECT * FROM checkin_tb WHERE Status= 'in' ORDER BY id DESC LIMIT $offset, $limit";
         }
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){
            $data[]= $row;
         }
         if($status){
         $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb  WHERE Checkin_date= '$today' and Status = 'in'");}
         else{
             $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb  WHERE Status= 'in'");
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

//checkout method
public function CheckOut(){
try{
    if(isset($_GET['id'])){
    $id= $_GET['id'];
    }
    $checkout_date= date("Y-m-d");
    $select= "SELECT * FROM  checkin_tb WHERE id='$id'";
    $execute = $this->con->query($select);
    $row= $execute->fetch_assoc();
    //geting checkin data
    $checkin_date = $row['Checkin_date'];
    $cost= $row['Cost'];
    $checkid= $row['Checkin_id'];
    $room= $row['Room'];
    $d1= new DateTime($checkin_date);
     $d2= new DateTime($checkout_date);
     $diff = $d2->diff($d1);
     $duration=$diff->days;
     if($duration==0){
        $duration= 1;
     }
     $bill= $cost * $duration;
     //updating checkin status
     $update= "UPDATE `checkin_tb` SET Duration='$duration',Bill='$bill',Checkout_date='$checkout_date',Status='out' WHERE id='$id'";
     $execute_update= $this->con->query($update);
     // updateing room status after checkout
       $update_room = "UPDATE `rooms_tb` SET Status= 'available'  WHERE Room_num ='$room'";
            $sql_run = $this->con->query($update_room);
     //setting earnings data;
     $insert= "INSERT INTO earnings(Check_out_id,Check_out_date,Bills)VALUES(?, ?,?)";
                $stmt = $this->con->prepare($insert);
                $stmt->bind_param("sss",$checkid,$checkout_date,$bill);
                $stmt->execute();
                  if(!$this->con->error){
                      header("Content-Type: application/json");
                    echo json_encode([
                        "message" => "Checkout Successful"
                    ]);
                  }

} catch (Exception $e) {

        header("Content-Type: application/json");
        echo json_encode([
            "message" => "An exception occurred: " . $e->getMessage()
        ]);
        exit;

    }

}

//@desc method to display all checkout details.
public function displayCheckouts(){
     try{
        $limit= 15;
        $today= date("Y-m-d");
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
         $sql = "SELECT * FROM checkin_tb  WHERE Checkin_date= '$today' and Status = 'out'  ORDER BY id DESC LIMIT $offset, $limit";}
         else{
             $sql = "SELECT * FROM checkin_tb WHERE Status= 'out' ORDER BY id DESC LIMIT $offset, $limit";
         }
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){
            $data[]= $row;
         }
         if($status){
         $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb  WHERE Checkin_date= '$today' and Status = 'out'");}
         else{
             $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb  WHERE Status= 'out'");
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
//total checkins today
public function Active_checkins(){
    $today= date('Y-m-d');
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb WHERE Status='in' AND Checkin_date='$today'");
     $total_checkins= $sql->fetch_assoc()['total'];
        header("Content-Type: application/json");
                    echo json_encode([
                        "checkins" => $total_checkins
                    ]);
}

//total checkins today
public function Active_checkouts(){
    $today= date('Y-m-d');
     $sql = $this->con->query("SELECT COUNT(*) As total  FROM checkin_tb WHERE Status='out' AND Checkout_date='$today'");
     $total_checkout= $sql->fetch_assoc()['total'];
     
        header("Content-Type: application/json");
                    echo json_encode([
                        "checkouts" => $total_checkout
                    ]);
}

//checking monthly returning guest
public function Returning_guest(){
$sql= $this->con->query("SELECT COUNT(*) AS returning_guests
FROM (
    SELECT Guest_name
    FROM checkin_tb
    WHERE DATE_FORMAT(Checkin_date, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')
    GROUP BY Guest_name
    HAVING COUNT(*) > 1
) AS t;
");
  $total= $sql->fetch_assoc()['returning_guests'];
        header("Content-Type: application/json");
                    echo json_encode([
                        "return" => $total
                    ]);
}
//for unique
public function Unique_guest(){
$sql= $this->con->query("SELECT COUNT(DISTINCT Guest_name) AS visits
 FROM checkin_tb WHERE MONTH(Checkin_date)=MONTH(CURDATE())AND YEAR(Checkin_date)=YEAR(CURDATE())");
  $total= $sql->fetch_assoc()['visits'];
        header("Content-Type: application/json");
                    echo json_encode([
                        "unique" => $total
                    ]);
}
//total
public function Total_guest(){
$sql= $this->con->query("SELECT COUNT(*) AS totals
 FROM checkin_tb WHERE MONTH(Checkin_date)=MONTH(CURDATE())AND YEAR(Checkin_date)=YEAR(CURDATE())");
  $total= $sql->fetch_assoc()['totals'];
        header("Content-Type: application/json");
                    echo json_encode([
                        "total" => $total
                    ]);
}
//CREATING DOWNLOADS IN PDF
public function Download_pdf(){
    $download_date= date("Y-m-d");
$now = new DateTime();
    if(isset($_GET['month'])){
$month = intval($_GET['month']);

    }else{
        $month= $now->format('m');
      }
       $year= $now->format('Y');
       // getting the total sums
       $sql= $this->con->query("SELECT COUNT(*) AS totals
 FROM checkin_tb WHERE MONTH(Checkin_date)='$month' AND YEAR(Checkin_date)='$year'");
  $total= $sql->fetch_assoc()['totals'];

$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(0, 10, "Guest Check-In Report ($month/$year)", 0, 1, "C");
$pdf->Ln(1);
$pdf->SetFont("Arial", "I", 7);
$pdf->Cell(0, 10, "Download date: ($download_date)", 0, 1, "C");
$pdf->Ln(5);
$pdf->SetFont("Arial", "B", 13);
$pdf->Cell(0, 10, "Total Checkins: ($total)", 0, 1, "L");

$pdf->Ln(3);
$pdf->SetFont("Arial", "B", 10);
$pdf->Cell(10, 8, "#", 1);
$pdf->Cell(60, 8, "Guest Name", 1);
$pdf->Cell(30, 8, "Room", 1);
$pdf->Cell(40, 8, "Check-In Date", 1);
$pdf->Cell(30, 8, "Duration", 1);
$pdf->Cell(20, 8, "Bill", 1);
$pdf->Cell(40, 8, "Check-out Date", 1);
$pdf->Cell(50, 8, "Receptionist", 1);
$pdf->Ln();

$pdf->SetFont("Arial", "", 10);

$query = "
    SELECT *
    FROM checkin_tb
    WHERE MONTH(Checkout_date) = $month
    AND YEAR(Checkin_date) = $year
";

$result = $this->con->query($query);
$sn = 1;

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 8, $sn++, 1);
    $pdf->Cell(60, 8, $row['Guest_name'], 1);
    $pdf->Cell(30, 8, $row['Room'], 1);
    $pdf->Cell(40, 8, $row['Checkin_date'], 1);
     $pdf->Cell(30, 8, $row['Duration'], 1);
      $pdf->Cell(20, 8, $row['Bill'], 1);
       $pdf->Cell(40, 8, $row['Checkout_date'], 1);
        $pdf->Cell(50, 8, $row['Receptionist'], 1);
    $pdf->Ln();
}
$pdf->Output();
}
//public function Download_csv
public function Download_csv(){
$now = new DateTime();
    if(isset($_GET['month'])){
$month = intval($_GET['month']);

    }else{
        $month= $now->format('m');
      }
       $year= $now->format('Y');
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=CheckingReport_$month-$year.csv");

$output = fopen("php://output", "w");
fputcsv($output, ['#','Guest_Name','Room_no','Checkin_date','Duration','Bill','Checkout_date','Receptionist']);

$query = "
    SELECT *
    FROM checkin_tb
    WHERE MONTH(Checkout_date) = $month
    AND YEAR(Checkin_date) = $year
";

$result = $this->con->query($query);
$sn = 1;

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$sn++, $row['Guest_name'], $row['Room'],$row['Checkin_date'],$row['Duration'],$row['Bill'],$row['Checkout_date'],$row['Receptionist'],]);
}
fclose($output);
exit;
}
}
?>