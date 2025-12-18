<?php

    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\roomController.php';
    // Initiatie class
    $room_Object = new Room();
    //room registration route
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "add") {
    if(!empty($_POST['room_num']) && !empty($_POST['type']) && !empty($_POST['price']) ){
        $room_Object->addRoom($_POST);
        return;
    }
}

}
   //room update route
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "update") {
    if(!empty($_POST['room_num']) && !empty($_POST['type']) && !empty($_POST['price']) && !empty($_POST['status']) ){
        $room_Object->updateRoom($_POST);
        return;
    }
}}
   //room delete route
if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    if (isset($_GET["request"]) && $_GET["request"] === "delete") {
        $room_Object->deleteRoom($_POST);
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "fetchall") {
        $room_Object->fetchRooms($_POST);
        return;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "roomcost") {
        $room_Object->RoomPrice();
        return;
    }
}
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "selectroom") {
        $room_Object->selectRooms();
        return;
    }
}
?>