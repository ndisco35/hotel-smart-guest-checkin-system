<?php
    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\roomController.php';
    // Initiatie class
    $room_Object = new Room();
    //page protection
      if(isset($_SESSION['username'])&& isset($_SESSION['role']) && $_SESSION['role']=="Admin"){
        $username= $_SESSION['username'];
    }else{
        header("Location: ../../index.html"); 
    }
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Admin Dashboard</title>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Font Awesome CDN -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../form.css">
<style>
    /* General Styles */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    flex-direction: column;
    height: 100vh;
    background-color: #f5f6fa;
}

/* Navbar */
.navbar {
    height: 40px;
    background: linear-gradient(to right,#182a57ff, #030d27ff);
    display: flex;
    align-items: center;
    padding: 0 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    font-weight: 600;
    font-size: 1.2rem;
    color:white;
    z-index: 99;
    justify-content:center;

}

.logo {
    color: #f2f4f7ff; /* Navy accent */
}

/* Dashboard Container */
.dashboard-container {
    display: flex;
    flex: 1;

}

/* Sidebar */
.sidebar {
    width: 200px;
    background-color: #030d27ff;
    color: #fff;
    padding-top:  0;
    display: flex;
    flex-direction: column;
    align-items: left;
    padding-left:0;
}

.admin-profile {
    text-align: center;
    margin-bottom: 40px;
    background: #182a57ff;
    width: 100%;
    padding: 10px;
    margin-top:0;
}

.admin-profile img {
    border-radius: 50%;
    width: 80px;
    height: 80px;
    object-fit: cover;
    margin-bottom: 10px;
}

.admin-profile h3 {
    font-weight: 600;
    font-size: 1rem;
}

.sidebar-menu {
    list-style: none;
    width: 80%;
    margin-left:0px;
}

.sidebar-menu li {
    padding: 12px 0px;
    display: flex;
    align-items: center;
    padding 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.sidebar-menu li i {
    margin-right: 12px;
    font-size: 15px;
}

.sidebar-menu li:hover {
    background-color: rgba(255,255,255,0.1);
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 20px;
    background-color: #fff;
    overflow-y: auto;
}

/* Row 1: Cards */
.cards-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background-color: #f0f4ff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.card-icon {
    font-size: 2rem;
    color: #1e3a8a;
    margin-bottom: 10px;
}

.card h2 {
    font-size: 1.5rem;
    margin-bottom: 5px;
    font-weight: 600;
}

.card p {
    color: #555;
    font-size: 0.9rem;
}

/* Row 2: Earnings */
.earnings-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.earning-card {
    background-color: #fff3e0;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.earning-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 22px rgba(0,0,0,0.12);
}

.earning-card h4 {
    font-weight: 600;
    margin-bottom: 8px;
    color: #ff9800;
}

.earning-card p {
    font-size: 1.3rem;
    font-weight: 700;
    color: #0f086bff;
}

/* Row 3: Report */
.report-section {
    background-color: #e3f2fd;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.report-section h3 {
    font-weight: 600;
    margin-bottom: 15px;
}

.report-placeholder {
    text-align: center;
    color: #777;
    padding: 40px 0;
    border: 2px dashed #bbb;
    border-radius: 12px;
    font-size: 1rem;
    border: 2px dashed #4bf359ff;
}

.sidebar-menu li i {
    font-size:15px;
}
.btn{
font-size:12px;
}
th{
font-size:14px;
}
 a{color:white;
text-decoration:none;}
td{
    font-size:13px;
}
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <center>
        <div class="logo">Hotel Admin</div></center>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="admin-profile">
               <img src="../asset/user.jpeg" alt="Admin Avatar">
                <h3> Hi, <?php echo $username;?></h3>
            </div>
            <ul class="sidebar-menu">
               <li ><a href="admin.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                  <li><a href="users.php"><i class="fa fa-users" style="color:orange"></i> Users</a></li>
                 <li style="background: rgba(255,255,255,0.1);width:100%;margin:0px;display:block;padding:5px"><a href="#"><i class="fa fa-bed" style="color:#f75322ff;"></i> Rooms</a></li>
                <li><a href="checkin.php"><i class="fa fa-sign-in-alt" style="color:#13a0f1ff"></i> Check-in</a></li>
                <li><a href="checkout.php"><i class="fa fa-sign-out-alt" style="color:#0fcbecff"></i> Check-out</a></li>
                <li><a href="earnings.php"><i class="fa fa-dollar-sign" style="color:#e6a416ff"></i> Earnings</a></li>
                <li><a href="downloads.php"><i class="fa fa-download" style="color:#e925d8ff"></i> Download</a></li>
                
                <li><a href="logout.php"><i class="fa fa-sign-out" style="color:#f5836fff"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Dashboard Area -->
        <main class="main-content">
            <!-- Row 1: Cards -->
             <h1>Dashboard</h1>
            <div class="cards-row">
                
                <div class="card">
                    <i class="fa fa-users card-icon"></i>
                    <h2 id="total-users"></h2>
                    <p>Users</p>
                </div>
                <div class="card">
                    <i class="fa fa-door-open card-icon"></i>
                    <h2> <?php 
            $room_Object->Occupied_rooms();
            ?></h2>
                    <p>Active Rooms</p>
                </div>
                <div class="card">
                    <i class="fa fa-door-closed card-icon"></i>
                    <h2> <?php 
            $room_Object->Available_rooms();
            ?></h2>
                    <p>Available Rooms</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-in-alt card-icon"></i>
                    <h2 id="checkin"></h2>
                    <p>Check-ins Today</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-out-alt card-icon"></i>
                    <h2 id="checkout"></h2>
                    <p>Check-outs Today</p>
                </div>
            </div>
   
             <button onclick="openForm()" class="btn btn-primary" style="font-size:13px"> <i class="fa fa-plus"></i> Add Room</button>
             <br>
               <h5>Rooms</h5>
            <!-- Row 2: Earnings -->
            <div class="earnings-row">
            <div class="room-table" id="room-table">
         
            </div>
            
            </div>

            <!-- Row 3: Report -->
            <div class="report-section" id="form-wrapper" 
            style="background: rgba(13, 14, 13, 0.6);
            display:flex;justify-content:center;position:fixed;z-index:9;height:100Vh;
            top:0;left:0;width:100%">
                
                <div class="form-container" id="form" style="margin-top:20px ;height:450px;">
                    <span  onclick="closeForm()"
                    style="float:right;color:red;font-weight:bolder;font-size:15px;cursor:pointer">X</span>
        <h2>Room Info</h2>
        <form id="regform">
            <label for="room_num">Room number</label>
            <input type="text" name="room_num" id="room_num" placeholder="e.g RM 34" required>
             <label for="type">Type</label>
            <select id="type" name="type" required>
                <option value="" disabled selected>Select Room  type</option>
                <option value="REGULAR">REGULAR</option>
                <option value="VIP">VIP</option>
                 <option value="SUITE">SUITE</option>
            </select>

            <label for="price">Price</label>
            <input type="text" pattern="\d+" oninput="this.value=this.value.replace(/[^0-9]/g,'')" name="price" id="price" placeholder="Enter price" required>


            <button type="submit" style=" width: 100%;
            padding: 12px;
            background: #4b7bec;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;">Add</button>
        </form>
    </div>
            </div>
              <div id="checkout-container">
</div>
        
        </main>
    </div>
    <script>
       $("#form-wrapper").hide();   
function closeForm(){
       $("#form-wrapper").hide("slow");
}

function openForm(){
       $("#form-wrapper").show("slow");
}
    </script>
  <script>
    //avoiding  negativtive value
        //script to add user
        const price= document.getElementById("price");
        price.addEventListener("input", async (e) => {
            e.preventDefault();
            if(price.value<1){
                price.value=1;
            }
  }
);
const regform= document.getElementById("regform");
//const pagination= document.getElementById("pagination");
 regform.addEventListener("submit", async (e) => {
    e.preventDefault();

    //const password = document.getElementById("password").value.trim();
    const formData = new FormData(regform);
     const res = await fetch('../../api/routes/roomRoute.php?request=add', {
      method: "POST",
      body: formData,
    });
    const data = await res.json();
    console.log(data.message);
    document.getElementById("room_num").value="";
    document.getElementById("type").value="";
    document.getElementById("price").value="";
      alert(data.message);
      //showRooms();
      return;
    }
 );
 </script>
 <script>
// Display rooms with pagination + filtering
async function showRooms(page = 1, status = "") {
    const roomRecord = document.getElementById("room-table");
   // const pagination = document.getElementById("pagination");
    // Fetch data
    const res = await fetch(
        `../../api/routes/roomRoute.php?request=fetchall&page=${page}&status=${status}`,{}
    );
    const response = await res.json();

    const data = response.data;
    const totalPages = response.TotalPages;
    const currentPage = response.page;
    const info = response.info;

    // Build filter dropdown
    let html = `
        <select id="status" name="status"  class="form-select" style="width:300px"
            onchange="showRooms(1, this.value)">
            <option value="" ${status === "" ? "selected" : ""}>Filter By Availabilty</option>
            <option value="available" ${status === "availabe" ? "selected" : ""}>Available</option>
            <option value="occupied" ${status === "occupied" ? "selected" : ""}>Occupied</option>
            
        </select>
    `;

    // Build table
    html += `
       <table class= "table table-striped table-bordered table-hover" style="text-align:center">
                <tr>
                <th>S/N</th>
                <th>Room No</th>
                <th>Type</th>
                <th>Price/Day</th>
                  <th>Status</th>
                  <th>Action</th></tr>
    `;

    if (data.length > 0) {
        let count = 1;
        html += data.map(room => `
            <tr>
                <td>${count++}</td>
                <td>${room.Room_num}</td>
                <td>${room.Room_type}</td>
                <td>$${room.Price}</td>
                <td style="color: ${
                    room.Status.toLowerCase() === "available" ? "green" :
                    room.Status.toLowerCase() === "occupied" ? "red" : "gray"
                }">${room.Status}</td>
                <td>
                <a href="editroom.php?id=${room.id}" class="btn btn-info" style="text-decoration:none"><i class="fa fa-edit"></i> Edit</a>
                    <button class="btn btn-danger del"  data-id="${room.id}" style="margin-left:15px"><i class="fa fa-trash"></i> Delete</button>
                </td>
                </td>
            </tr>
        `).join("");
    } else {
        html += `<tr><td colspan="6" style="text-align:center;">No record yet</td></tr>`;
    }

    html += `
            </tbody>
        </table>
    `;

    roomRecord.innerHTML = html;

    // Pagination controls
    roomRecord.innerHTML += `
        <button ${currentPage <= 1 ? "disabled" : ""} 
            onclick="showRooms(${currentPage - 1}, '${status}')" class="btn btn-primary">Prev</button>
        
        <span> ${info}</span>
        
        <button ${currentPage >= totalPages ? "disabled" : ""} 
            onclick="showRooms(${currentPage + 1}, '${status}')" class="btn btn-primary">Next</button>
    `;
}
showRooms(1, "");
    </script>
    <script>
//delete room
// ✅ 

 const roomRecord = document.getElementById("room-table");
async function DeleteRoom(id) {
  try {
    const res = await fetch(`../../api/routes/roomRoute.php?request=delete&&id=${id}`, {
      method: "DELETE"
    });

    const data = await res.json();

    if (data.message==="error") {
      alert( "Error Deleting user");
      return;
    }
    alert("User deleted");
 showRooms(1, "");
  } catch (err) {
    console.error("Error deleting user:", err);
  }
}
roomRecord.addEventListener("click", async (e) => {
  if (e.target.classList.contains("del")) {
    const Id = e.target.dataset.id;

Swal.fire({
   title: "Are you sure You want to delete User?",
   text: "This cannot be undone!",
   icon: "warning",
   showCancelButton: true,
}).then(async(result)=>{
   if(result.isConfirmed){
        await DeleteRoom(Id);
        showRooms(1, "");

   }
});





  }
});
    </script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    
// ✅ room count

 const userCount = document.getElementById("total-users");
 const checkinCount = document.getElementById("checkin");
 const checkoutCount = document.getElementById("checkout");
async function Dashboard_data() {

    const user_res = await fetch('../../api/routes/userRoute.php?request=totalusers');
     const checkin_res = await fetch('../../api/routes/checkinRoute.php?request=totalcheckins');
      const checkout_res = await fetch('../../api/routes/checkinRoute.php?request=totalcheckouts');
    const total_users = await user_res.json();
    const total_checkin = await checkin_res.json();
    const total_checkout = await checkout_res.json();
    userCount.innerHTML= total_users.totalusers;
    checkinCount.innerHTML= total_checkin.checkins;
    checkoutCount.innerHTML= total_checkout.checkouts;
   // console.log(total_checkin.checkins);
 
}
Dashboard_data();
</script>
</body>
</html>
