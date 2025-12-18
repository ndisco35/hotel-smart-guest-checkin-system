<?php

require BASE_PATH."\api\model\dbcon.php";
require "fpdf/fpdf.php";
//method for adding room
class Earnings extends HotelClass{

//display earnings
public function Display_earnings(){

    try{
        $limit= 15;
        $page= isset($_GET['page'])? (int)$_GET['page']:1;
        
        if($page<1){
            $page=1;
        }
        $data = [];
        $offset= ($page-1)*$limit;
         $sql = "SELECT * FROM earnings ORDER BY id DESC LIMIT $offset, $limit";
         $result= $this->con->query($sql);
         while($row= $result->fetch_assoc()){
            $data[]= $row;
         }
         
         $totalResult = $this->con->query("SELECT COUNT(*) As total  FROM earnings ");
        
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

//_____EARNINGS STATISTICS FOR CARD DISPLAY_____________//
public function Revenue_yes(){

$sql = $this->con->query("SELECT SUM(Bills) As total_revenue_yesterday FROM earnings WHERE Check_out_date = CURDATE()-INTERVAL 1 DAY");
 $result= $sql->fetch_assoc()['total_revenue_yesterday'];
  if(!$result){
    $result=0;
  }
       header("Content-Type: application/json");
                    echo json_encode([
                        "earningYesterday" =>$result
                    ]);
   

}
public function Revenue_today(){
$today= date("Y-m-d");
$sql = $this->con->query("SELECT SUM(Bills) As total_revenue_today FROM earnings WHERE Check_out_date ='$today'");
 $result= $sql->fetch_assoc()['total_revenue_today'];
if(!$result){
    $result=0;
  }
        header("Content-Type: application/json");
                    echo json_encode([
                        "earningToday" =>$result
                    ]);

}
public function Revenue_Last7_days(){

$sql = $this->con->query("SELECT SUM(Bills) As total_revenue_7 FROM earnings WHERE Check_out_date = CURDATE()-INTERVAL 7 DAY");
 $result= $sql->fetch_assoc()['total_revenue_7'];
 if(!$result){
    $result=0;
  }
        header("Content-Type: application/json");
                    echo json_encode([
                        "earning7" =>$result
                    ]);

}
public function Revenue_month(){

$sql = $this->con->query("SELECT SUM(Bills) As total_revenue_lastMonth FROM earnings WHERE Check_out_date >= DATE_FORMAT(CURDATE()-INTERVAL 1 MONTH,'%Y-%m-01') AND Check_out_date < DATE_FORMAT(CURDATE(),'%Y-%m-01')");
 $result= $sql->fetch_assoc()['total_revenue_lastMonth'];
 if(!$result){
    $result=0;
  }
        header("Content-Type: application/json");
                    echo json_encode([
                        "earningLastMonth" =>$result
                    ]);

}
//analytical monthy earnings
public function monthly_Revenue(){
    $sql = $this->con->query("
    SELECT 
        MONTHNAME(Check_out_date) AS month,
        SUM(Bills) AS total_revenue
    FROM earnings
    WHERE YEAR(Check_out_date) = YEAR(CURDATE())
    GROUP BY MONTH(Check_out_date)
    ORDER BY MONTH(Check_out_date)
");


$data = [];
while ($row = $sql->fetch_assoc()) {
    $data[] = [
        "month" => $row["month"],
        "total_revenue" => (float)$row["total_revenue"]
    ];
}
// Send JSON response
header('Content-Type: application/json');
echo json_encode($data);
}
//CREATING DOWNLOADS IN PDF
public function Revenue_pdf(){
     $download_date= date("Y-m-d");
$now = new DateTime();
    if(isset($_GET['month'])){
$month = intval($_GET['month']);

    }else{
        $month= $now->format('m');
      }
       $year= $now->format('Y');
       //calculating total earnings
       $sql = $this->con->query("SELECT SUM(Bills) As total_revenue_lastMonth FROM earnings WHERE MONTH(Check_out_date)='$month' AND YEAR(Check_out_date)='$year'");
 $result= $sql->fetch_assoc()['total_revenue_lastMonth'];
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(0, 10, "Room Revenue Report ($month/$year)", 0, 1, "C");
$pdf->Ln(1);
$pdf->SetFont("Arial", "I", 7);
$pdf->Cell(0, 10, "Download date: ($download_date)", 0, 1, "C");
$pdf->Ln(5);
$pdf->SetFont("Arial", "B", 13);
$pdf->Cell(0, 10, "Total Room Revenue: ($result)", 0, 1, "L");
$pdf->Ln(3);
$pdf->SetFont("Arial", "B", 10);
$pdf->Cell(10, 8, "#", 1);
$pdf->Cell(60, 8, "Checkout ID", 1);
$pdf->Cell(50, 8, "Amount", 1);
$pdf->Cell(40, 8, "Check-Out Date", 1);

$pdf->Ln();

$pdf->SetFont("Arial", "", 10);

$query = "
    SELECT *
    FROM earnings
    WHERE MONTH(Check_out_date) = $month
    AND YEAR(Check_out_date) = $year
";

$result = $this->con->query($query);
$sn = 1;

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 8, $sn++, 1);
    $pdf->Cell(60, 8, $row['Check_out_id'], 1);
    $pdf->Cell(50, 8, $row['Bills'], 1);
    $pdf->Cell(40, 8, $row['Check_out_date'], 1);
    $pdf->Ln();
}
$pdf->Output();
}
//public function Download_csv
public function Revenue_csv(){
$now = new DateTime();
    if(isset($_GET['month'])){
$month = intval($_GET['month']);

    }else{
        $month= $now->format('m');
      }
       $year= $now->format('Y');
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=Room_revenue_$month-$year.csv");

$output = fopen("php://output", "w");
fputcsv($output, ['#','Checkout_ID','Amount','Checkout_date']);

$query = "
     SELECT *
    FROM earnings
    WHERE MONTH(Check_out_date) = $month
    AND YEAR(Check_out_date) = $year
";

$result = $this->con->query($query);
$sn = 1;

while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$sn++, $row['Check_out_id'], $row['Bills'],$row['Check_out_date']]);
}
fclose($output);
exit;
}
}

?>