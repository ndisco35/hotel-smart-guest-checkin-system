<?php

    require  "../../config.php";  
      require BASE_PATH ."\api\controllers\userController.php";
    // Initiatie class
    $user_Object = new User();
    //hospital registration route
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "adduser") {
    // Save membership info
    if(!empty($_POST['fullname']) && !empty($_POST['gender']) && !empty($_POST['username']) && !empty($_POST['password'])&& !empty($_POST['role'])){
        $user_Object->addUser($_POST);
        return;
    }
}

}
//login
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "userlogin") {
    // Save membership info
    if(!empty($_POST['username']) && !empty($_POST['password'])){
        $user_Object->UserLogin($_POST);
        return;
    }
}

}
//fetch users
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "fetchusers") {
    // Save membership info
        $user_Object->displayUsers();
        return;
    
}

}

//updating user information
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_GET["request"]) && $_GET["request"] === "updateuser") {
    // Save membership info
        $user_Object->UpdateUser();
        return;
    
}

}
//updating user information
if ($_SERVER["REQUEST_METHOD"] === "DELETE") {
    if (isset($_GET["request"]) && $_GET["request"] === "deleteuser") {
    // Save membership info
        $user_Object->deleteUser();
        return;
    
}

}

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["request"]) && $_GET["request"] === "totalusers") {
    // Save membership info
        $user_Object->Total_users();
        return;
    
}
}
?>