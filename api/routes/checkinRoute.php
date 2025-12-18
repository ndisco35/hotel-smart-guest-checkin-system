<?php
    
    require  "../../config.php";  
    require BASE_PATH ."\api\controllers\checkinController.php";
    // Initiatie class
    $guest_Object = new Checkin();
    //hospital registration route
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "checkin") {
    // Save membership info
           $guest_Object->addGuest($_POST);
        return;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "actives") {
    // Save membership info
           $guest_Object->displayCheckIns($_POST);
        return;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "checkout") {
    // Save membership info
           $guest_Object->CheckOut();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "checkouts") {
    // Save membership info
           $guest_Object->displayCheckouts();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "totalcheckouts") {
    // Save membership info
           $guest_Object->Active_checkouts();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "totalcheckins") {
    // Save membership info
           $guest_Object->Active_checkins();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "returning") {
    // Save membership info
           $guest_Object->Returning_guest();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "unique") {
    // Save membership info
           $guest_Object->Unique_guest();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "total") {
    // Save membership info
           $guest_Object->Total_guest();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "pdf") {
    // Save membership info
           $guest_Object->Download_pdf();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "csv") {
    // Save membership info
           $guest_Object->Download_csv();
        return;
    }
}