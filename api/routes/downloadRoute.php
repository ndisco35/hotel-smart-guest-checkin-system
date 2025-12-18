<?php
    
    require  "../../config.php";  
    require BASE_PATH ."\api\controllers\downloadController.php";
    // Initiatie class
    $download_Object = new Downloads();
        //hospital registration route
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "checkreport") {
    // Save membership info
           $download_Object->CheckReport();
        return;
    }
}