<?php
//
session_start();
if(isset($_SESSION['username'])){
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

       
    
     $sql = "SELECT * FROM checkin_tb  WHERE id = '$id'";
    $sql_query= $con->query($sql);
    if($sql_query->num_rows>0){
        while($row= $sql_query->fetch_assoc()){
        $name  = $row['Guest_name'];
          $indate= htmlentities($row['Checkin_date']);
         $room= htmlentities($row['Room']);
         $duration= htmlentities($row['Duration']);
         $bill=htmlentities($row['Bill']);
          $outdate= htmlentities($row['Checkout_date']);
         $receptionist=htmlentities($row['Receptionist']);
            $ref=htmlentities($row['Checkin_id']);
    
    }
  }
  
     else{
   header("Location: ../../index.html");
  }
}else{
    header("Location: ../../index.html"); 
}
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Reports</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .report-container {
            max-width: 400px;
            margin: 25px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            justify-content:center;
        
        }

        h1 {
            font-weight: 600;
            color: #333;
        }

        
        .btn-download {
            padding: 6px 16px;
            font-size: 14px;
            border-radius: 20px;
           background: #dc3545;
            color: #fff;;
        }

        

        .btn-download:hover {
            opacity: 0.85;
        }

       
span{float:right;
margin-left:!important;}
@media print {
body *{
        visibility:hidden;
    }
    #receipt, #receipt *{
        visibility:visible;
    }
    #receipt{
        position :absolute;
        left:0;
        top:0;
        width:80mm
    }
}
@page {
    margin:0;
}
    </style>
</head>
<body><div class="report-container" id="receipt">

    <!-- HEADER -->

     <h5><center>
       <strong style="display:inline-block;background:black;color:white;padding:7px"> Guest Checkout Receipt</strong></center></h5><hr>
   <br>
       <div class="check-info" style="font-size:13px">
        <b>Guest Name:</b> <span ><?php echo $name ; ?></span><br><br>
        <b>Checkin Date:</b> <span><?php echo $indate ; ?></span><br><br>
         <b>Room NO:</b> <span ><?php echo $room; ?></span><br><br>
          <b>Duration:</b> <span ><?php echo $duration ; ?></span><br><br>
           <b>Bill:</b> <span>$<?php echo $bill ; ?></span><br><br>
            <b>Checkout Date:</b> <span><?php echo $outdate ; ?></span><br><br>
             <b>Receptionist:</b> <span><?php echo $receptionist ; ?></span><br><br>
              <b>Reference ID:</b> <span><?php echo $ref ; ?></span>
       </div>
           <hr>
    <strong>Quams Hotels and Suites</strong><br>
    #25 Luiz evenue, Lagos
</div>
<center>
<button class="btn btn-pdf btn-download"  onclick="window.print()"><i class="fa fa-print" style="color:white"></i> Print</button></center>

    
<script>
const monthNames = [
   "Neutral", "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];
  var month_num = new Date().getMonth()+1;
const selectedMonth =  document.getElementById("selectedMonthText");
    selectedMonth.innerHTML=monthNames[month_num];
async function CheckReport(month) {
const guestPdf= document.getElementById("guestPdf");
const guestCsv= document.getElementById("guestCsv");
const revenueCsv= document.getElementById("revenueCsv");
const revenuePdf= document.getElementById("revenuePdf");


  try {
    const res = await fetch(`../../api/routes/downloadRoute.php?request=checkreport&&month=${month}`,{
      method: "GET"
    });

    const data = await res.json();
    if (!data.exists) {
        document.getElementById("reportTable").style.display = "none";
        document.getElementById("noReportMsg").style.display = "block";
        return;
    }
 document.getElementById("reportTable").style.display = "";
 document.getElementById("noReportMsg").style.display = "none";

        guestCsv.href =  `downloads.php?request=checkcsv&&month=${month}`;
        guestPdf.href = `downloads.php?request=checkpdf&&month=${month}`;

          revenueCsv.href = `downloadrev.php?request=revcsv&&month=${month}`;
       revenuePdf.href  = `downloadrev.php?request=revpdf&&month=${month}`;

  } catch (err) {
    console.error("Error fetching report:", err);
  }
}
CheckReport(new Date().getMonth()+1);
Monthselect=  document.getElementById("monthSelect")
Monthselect.addEventListener("change", async (e) => {
  const month_id = e.target.value;
   selectedMonth.innerHTML=monthNames[month_id];
CheckReport(month_id);
  });
</script>

</body>
</html>