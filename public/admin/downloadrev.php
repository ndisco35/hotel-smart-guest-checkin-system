<?php
    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\earningsController.php';
    // Initiatie class
    $download_Object = new Earnings();
    if (isset($_GET["request"]) && $_GET["request"] === "revpdf") {
    // Save membership info
           $download_Object->Revenue_pdf();
        return;
    }
     if (isset($_GET["request"]) && $_GET["request"] === "revcsv") {

           $download_Object->Revenue_csv();
        return;
    }
        //$checkin_Object = new Checkin();
    ?>