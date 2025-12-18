<?php

    require  "../../config.php";  
      require BASE_PATH .'\api\controllers\earningsController.php';
    // Initiatie class
    $earning_Object = new Earnings();
    
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "displayall") {
             $earning_Object->Display_earnings();
    }
}
  
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "yesterday") {
             $earning_Object->Revenue_yes();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "today") {
             $earning_Object->Revenue_today();
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "last7") {
             $earning_Object->Revenue_last7_days();
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "last_month") {
             $earning_Object->Revenue_month();
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "earningchart") {
             $earning_Object->monthly_Revenue();
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "pdf") {
             $earning_Object->Revenue_pdf();
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "csv") {
             $earning_Object->Revenue_csv();
    }
}