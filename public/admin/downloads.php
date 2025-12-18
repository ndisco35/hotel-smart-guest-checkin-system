<?php
    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\checkinController.php';
    // Initiatie class
    $download_Object = new Checkin();
       //page protection
      if(isset($_SESSION['username'])&& isset($_SESSION['role']) && $_SESSION['role']=="Admin"){
        $username= $_SESSION['username'];
    }else{
        header("Location: ../../index.html"); 
    }
    if (isset($_GET["request"]) && $_GET["request"] === "checkpdf") {
    // Save membership info
           $download_Object->Download_pdf();
        return;
    }
     if (isset($_GET["request"]) && $_GET["request"] === "checkcsv") {
    // Save membership info
           $download_Object->Download_csv();
        return;
    }
        //$checkin_Object = new Checkin();
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Reports</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .report-container {
            max-width: 1100px;
            margin: 60px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        h1 {
            font-weight: 600;
            color: #333;
        }

        .month-select {
            max-width: 300px;
        }

        .table thead {
            background: #0d6efd;
            color: #fff;
        }

        .btn-download {
            padding: 6px 16px;
            font-size: 14px;
            border-radius: 20px;
        }

        .btn-pdf {
            background: #dc3545;
            color: #fff;
        }

        .btn-csv {
            background: #198754;
            color: #fff;
        }

        .btn-download:hover {
            opacity: 0.85;
        }

        .desc {
            color: #6c757d;
            font-size: 14px;
        }

        .no-report {
            display: none;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            padding: 15px;
            border-radius: 8px;
            color: #856404;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="report-container">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            Monthly Reports<br>
            <small class="text-muted fs-5">
                For the month of <span id="selectedMonthText"></span>
            </small>
        </h1>

        <!-- MONTH DROPDOWN -->
        
        <select class="form-select month-select" id="monthSelect">
            <option value="" >--Select Month--</option>
            <option value="1">January</option>
             <option value="2">February</option>
              <option value="3">March</option>
               <option value="4">April</option>
                <option value="5">May</option>
                 <option value="6">June</option>
                  <option value="7">July</option>
                   <option value="8">August</option>
                    <option value="9">September</option>
                     <option value="10">October</option>
                      <option value="11">November</option>
                       <option value="12">December</option>
        </select>
    </div>

    <!-- NO REPORT MESSAGE -->
    <div class="alert alert-danger" id="noReportMsg">
        No reports available for the selected month.
    </div>

    <!-- REPORT TABLE -->
    <table class="table table-bordered table-hover align-middle mt-3" id="reportTable">
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="30%">File Title</th>
                <th width="25%">Downloads</th>
                <th width="40%">Brief Description</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Guest Check-In Report</td>
                <td>
                    <a href="#" id="guestCsv" class="btn btn-csv btn-download me-2">CSV</a>
                    <a href="#" id="guestPdf" class="btn btn-pdf btn-download">PDF</a>
                </td>
                <td class="desc">
                    List of all guest check-ins recorded during the selected month.<br>
                  
                </td>
            </tr>

            <tr>
                <td>2</td>
                <td>Revenue Report</td>
                <td>
                    <a href="#" id="revenueCsv" class="btn btn-csv btn-download me-2">CSV</a>
                    <a href="#" id="revenuePdf" class="btn btn-pdf btn-download">PDF</a>
                </td>
                <td class="desc">
                    Summary of total revenue generated within the selected month.
                </td>
            </tr>
        </tbody>
    </table>
     <center> <strong style="color:orange;font-size:13px">Download Hint:</strong> <span style="font-size:13px"><b>CSV</b> download is best for further
      analysis while 
                    <b>PDF</b> is suitable for management report.</span></center>
</div>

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