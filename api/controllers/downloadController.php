<?php

require BASE_PATH."\api\model\dbcon.php";

//method for adding room
class Downloads extends HotelClass{

public function CheckReport(){
 $now = new DateTime();

    if(isset($_GET['month'])){
$month = intval($_GET['month']);

    }else{
       
        $month= $now->format('m');
     
    }
       $year= $now->format('Y');
$response = ['exists' => false];

// Check guest check-ins
$checkinQuery = "
    SELECT COUNT(*) total FROM checkin_tb
    WHERE MONTH(Checkout_date) = $month
    AND YEAR(Checkout_date) = $year
";
$checkins = $this->con->query($checkinQuery)->fetch_assoc()['total'];

// Check revenue
$revenueQuery = "
    SELECT COUNT(*) total FROM earnings
    WHERE MONTH(Check_out_date) = $month
    AND YEAR(Check_out_date) = $year
";
$revenue = $this->con->query($revenueQuery)->fetch_assoc()['total'];

if ($checkins > 0 || $revenue > 0) {
    $response['exists'] = true;
}

echo json_encode($response);

}



}