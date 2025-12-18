<?php
    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\roomController.php';
    // Initiatie class
    $room_Object = new Room();
    if(isset($_SESSION['username'])&& isset($_SESSION['role']) && $_SESSION['role']=="Receptionist"){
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
    <title>Hotel Receptionist Dashboard</title>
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
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <center>
        <div class="logo">Hotel Receptionist</div></center>
    </nav>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="admin-profile">
                <img src="../asset/user.jpeg" alt="Admin Avatar">
                <p>Hi, <?php echo $username;?></p>
            </div>
            <ul class="sidebar-menu">
               <li  onclick="dashboard()" id="dashboard" style="background: rgba(255,255,255,0.1);width:100%;margin:0px;display:block;padding:5px"><i class="fa fa-dashboard"></i> Dashboard</li>
                  
                <li onclick="showCheckouT()" id="check-out"><i class="fa fa-sign-out-alt" style="color:#0fcbecff"></i> Check-out</li>
        
                <li><a href="logout.php"><i class="fa fa-sign-out" style="color:#f5836fff"></i> Logout</a></li>
            </ul>
        </aside>

        <!-- Main Dashboard Area -->
        <main class="main-content">
            <!-- Row 1: Cards -->
             <h1>Dashboard</h1>
            <div class="cards-row">
                
            
                <div class="card">
                    <i class="fa fa-door-open card-icon"></i>
                    <h2><?php 
            $room_Object->Available_rooms();
            ?></h2>
                    <p>Available Rooms</p>
                </div>
                 
                <div class="card">
                    <i class="fa fa-door-closed card-icon"></i>
                    <h2><?php 
            $room_Object->Occupied_rooms();
            ?></h2>
                    <p>Occupied Rooms</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-in-alt card-icon"></i>
                    <h2 id="in"></h2>
                    <p>Active Checkins</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-out-alt card-icon"></i>
                    <h2 id="check"> </h2>
                    <p>Check-outs Today</p>
                </div>
            </div>
   
              <button onclick="openForm()" class="btn btn-primary" style="font-size:13px"> <i class="fa fa-plus"></i> Add Guest</button>
             <br>
               <h5 id="checkin-label" style="font-weight:bold">Latest Check-ins</h5>
            <!-- Row 2: Earnings -->
            <div class="earnings-row" id="checkin">
            <div class="guest-table" id="guest-table">
           
        
            </div>
            </div>
            <!-- cehckout-->
               <h5 id="checkout-label" style="font-weight:bold">Latest Check-outs</h5>
 <div class="earnings-row" id="checkout">
            <div class="guest" id="checkout-container">
  
            </div>
            </div>
            <!-- Row 3: checkin form -->
             <div class="report-section" id="form-wrapper"
            style="background: rgba(13, 14, 13, 0.6);
            display:flex;justify-content:center;position:fixed;z-index:9;height:100Vh;
            top:0;left:0;width:100%">
                
                <div class="form-container" id="form" style="margin-top:20px;height:650px; width:500px;">
                    <span  onclick="closeForm()"
                    style="float:right;color:red;font-weight:bolder;font-size:15px;cursor:pointer">X</span>
        <h2>Check-in Form</h2>
        <form id=regform>
            <label for="fullname">Guest Name</label>
            <input type="text" name="fullname" id="fullname" placeholder="Enter guest name" required>

            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
                <option value="" disabled selected>Select gender</option>
                <option>Male</option>
                <option>Female</option>
            </select>

            <label for="username">No. of occupant</label>
            <input type="number" pattern="\d+" oninput="this.value=this.value.replace(/[^0-9]/g,'')" name="occupant" id="occupant" placeholder="occupant" value="1" required>

             <label for="Room">Select Availale rooms</label>
            <div class="room-drop" id="room-drop">
            </div>
            
        
            <label for="username">Duraction in Days</label>
            <input  type="number" pattern="\d+" oninput="this.value=this.value.replace(/[^0-9]/g,'')" name="duration" id="duration" placeholder="enter duration" value="1" required>
            <span>Room cost:<strong>$<span id="cost-container">0</span></strong></span> <span style="float:right">Bill:<strong><span id="bill-container">0</span></strong></span>

             <input type="hidden" name="cost" id="cost" value="0">
              <input type="hidden" name="bill" id="bill" >
                
            <button type="submit" style=" width: 100%;
            padding: 12px;
            background: #4b7bec;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;">Checkin <i class="fa fa-sign-in-alt" style="color:white"></i></button>
        </form>
    </div>
            </div>
        
        </main>
    </div>
    <script>
       $("#form-wrapper").hide();   
        $("#checkout").hide();  
         $("#checkout-label").hide();      
function closeForm(){
       $("#form-wrapper").hide("slow");
}

function openForm(){
       $("#form-wrapper").show("slow");
}
function showCheckouT(){
     $("#checkin").hide(); 
     $("#checkin-label").hide(); 
    $("#check-out").css("background","rgba(255,255,255,0.1)");  
      $("#dashboard").css("background","#030d27ff");  
       $("#checkout").show();  
         $("#checkout-label").show();   
}
    

function dashboard(){
     $("#checkin").show(); 
     $("#checkin-label").show(); 
    $("#check-out").css("background","#030d27ff");  
      $("#dashboard").css("background","rgba(255,255,255,0.1)");  
       $("#checkout").hide();  
         $("#checkout-label").hide();   
}</script>


<script>
// display latest checkins
async function showGuest(page=1, status="") {
    const guestCard = document.getElementById("guest-table");
    // Fetch data
    const res = await fetch(`../../api/routes/checkinRoute.php?request=actives&page=${page}&status=${status}`
    );
    const response = await res.json();
    const totalPages = response.TotalPages;
    const currentPage = response.page;
    const info = response.info;
    const guest_data = response.data;
    // Build table
     let html = `
        <select id="status" name="status"  class="form-select" style="width:350px"
            onchange="showGuest(1, this.value)">
            <option value="" ${status === "" ? "selected" : ""} disabled>Filter BY</option>
            <option value="today" ${status === "today" ? "selected" : ""}>Today</option>
            <option value="" ${status === "" ? "selected" : ""}>All</option>
            
        </select>
    `;
    html += `  <table class= "table table-striped table-bordered table-hover">
       <tr>     <th>S/N</th>
                <th>Guest name</th>
                <th>No of occupants</th>
                <th>Room No</th>
                  <th>Duration(days)</th>
                  <th>Bill</th>
                  <th>Checkin-date</th>
                  <th>Receptionist</th>
             <th>Action</th>
                             </tr>
       
    `;

    if (guest_data.length > 0) {
        let count = 1;
        html += guest_data.map(guest => `
                
            <tr>
              <td>${count ++}<br>
                <td>${guest.Guest_name}<br>
                
                </td>
                 <td>${guest.Occupant}</td>
                <td>${guest.Room}</td>
                <td>${guest.Duration}</td>
                <td>${guest.Bill}</td>
                  <td>${guest.Checkin_date}</td>
                    <td>${guest.Receptionist}</td>
              <td>  <button class="btn btn-info del"  data-id="${guest.id}" style="margin-left:15px"><i class="fa fa-sign-out-alt"></i>Checkout</button></td>
            </tr>
        `).join("");
    } else {
        html += `<tr><td colspan="8" style="text-align:center;">No record yet</td></tr>`;
    }

    html += `
            </tbody>
        </table>
    `;
 guestCard.innerHTML = html;
 
    // Pagination controls
    guestCard.innerHTML += `
        <button ${currentPage <= 1 ? "disabled" : ""} 
            onclick="showGuest(${currentPage - 1}, '${status}')" class="btn btn-primary">Prev</button>
        
        <span> ${info}</span>
        
        <button ${currentPage >= totalPages ? "disabled" : ""} 
            onclick="showGuest(${currentPage + 1}, '${status}')" class="btn btn-primary">Next</button>
    `;
}
showGuest(1, "");

 </script>
<script>
    //avoiding  negativtive value
        
        const duration= document.getElementById("duration");
        duration.addEventListener("input", async (e) => {
            e.preventDefault();
            if(duration.value<1){
                duration.value=1;
            }
  }
);
  const occupant= document.getElementById("occupant");
        occupant.addEventListener("input", async (e) => {
            e.preventDefault();
            if(occupant.value<1){
                occupant.value=1;
            }
  }
);

//script to display price based on selection
const cost_container = document.getElementById("cost-container");
const bill_container = document.getElementById("bill-container");
const cost = document.getElementById("cost");
const bill = document.getElementById("bill");
async function RoomPrice(id) {
  try {
    const res = await fetch(`../../api/routes/roomRoute.php?request=roomcost&&id=${id}`);
    const data = await res.json();
 const room_cost = data.data;
 duration.value = 1;
 console.error("Result:", data.data);
 cost_container.innerHTML= room_cost;
 bill_container.innerHTML= room_cost;
 cost.value= room_cost;
 bill.value= room_cost;
  } catch (err) {
    console.error("Error occoured:", err);
  }
}

// auto update price based of duration 
duration.addEventListener("input",  (e) => {
    e.preventDefault();
    const id = e.target.value;
    const billing= parseInt(cost.value);
bill_container.innerHTML= billing*id;
bill.value= billing*id;
});
</script>
 <script>
        //script to checking guest
const regform= document.getElementById("regform");
//const pagination= document.getElementById("pagination");
 regform.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(regform);
     const res = await fetch('../../api/routes/checkinRoute.php?request=checkin', {
      method: "POST",
      body: formData,
    });
    const data = await res.json();
    console.log(data.message);
    document.getElementById("fullname").value="";
    document.getElementById("gender").value="";
    document.getElementById("duration").value="1";
    document.getElementById("occupant").value="1";
      alert(data.message);
        $("#form-wrapper").hide();
        window.location.href="dashboard.php";  
      //showUsers();
      return;
    }
 );
 </script>
  <script>
//checkout guest
// ✅ 

 const guestCard = document.getElementById("guest-table");
async function Checkout(id) {
  try {
    const res = await fetch(`../../api/routes/checkinRoute.php?request=checkout&&id=${id}`, {
      method: "GET"
    });

    const data = await res.json();

  } catch (err) {
    console.error("Error checking out guest:", err);
  }
}
guestCard.addEventListener("click", async (e) => {
  if (e.target.classList.contains("del")) {
    const Id = e.target.dataset.id;

Swal.fire({
   title: "Are you sure You want to check-Out guest?",
   text: "This cannot be undone!",
   icon: "warning",
   showCancelButton: true,
}).then(async(result)=>{
   if(result.isConfirmed){
        await Checkout(Id);
         showGuest(1, "");
        window.location.href= `print_receipt.php?id=${Id}`;
       

   }
});





  }
});
    </script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

   
        <script>
// display latest checkout
async function showChecks(page=1, status="today") {
    const Card = document.getElementById("checkout-container");
    // Fetch data
    const res = await fetch(`../../api/routes/checkinRoute.php?request=checkouts&page=${page}&status=${status}`
    );
    const response = await res.json();
    const totalPages = response.TotalPages;
    const currentPage = response.page;
    const info = response.info;
    const checkout_data = response.data;
    // Build table
  
  let  html = ` <table class= "table table-striped table-bordered table-hover">
       <tr>    
        <th>S/N</th>
                <th>Guest name</th>
                <th>Room No</th>
                  <th>Duration(days)</th>
                  <th>Bill</th>
                  <th>Checkout-date</th>
                  <th>Receptionist</th>
                             </tr>  `;

    if (checkout_data.length > 0) {
        let count = 1;
        html += checkout_data.map(checkout => `
                
            <tr key=${checkout.id}>
              <td>${count ++}</td>
                <td>${checkout.Guest_name}
                
                </td>
                <td>${checkout.Room}</td>
                <td>${checkout.Duration}</td>
                <td>${checkout.Bill}</td>
                  <td>${checkout.Checkout_date}</td>
                    <td>${checkout.Receptionist}</td>
             
            </tr>
        `).join("");
    } else {
        html += `<tr><td colspan="7" style="text-align:center;">No record yet</td></tr>`;
    }

    html += `
            </tbody>
        </table>
    `;
 Card.innerHTML = html;
 
    // Pagination controls
    Card.innerHTML += `
        <button ${currentPage <= 1 ? "disabled" : ""} 
            onclick="showChecks(${currentPage - 1}, '${status}')" class="btn btn-primary">Prev</button>
        
        <span> ${info}</span>
        
        <button ${currentPage >= totalPages ? "disabled" : ""} 
            onclick="showChecks(${currentPage + 1}, '${status}')" class="btn btn-primary">Next</button>
    `;
}
showChecks(1,"");
 </script>
 
        <script>
// display latest room
async function roomSelect() {
    const roomSel = document.getElementById("room-drop");
    // Fetch data
    const res = await fetch(`../../api/routes/roomRoute.php?request=selectroom`
    );
    const response = await res.json();
    const data = response.data;
      let   html = `<select id="room" name="room" required>
                <option value="" disabled selected>Select Rooms</option>`;
    if (data.length > 0) {

        html += data.map(item => `
                
            
              <option value="${item.Room_num}">${item.Room_num}</option>
               
        `).join("");
    } else {
        html += `<option value="" disabled selected>No room available yet</td></option>`;
    }
html += `</select>`;

 roomSel.innerHTML= html;
//change price based on room selevction
const room = document.getElementById("room");
room.addEventListener("change", async (e) => {
    e.preventDefault();
    const id = e.target.value;
    await RoomPrice(id);
});   
}
roomSelect();
 </script>
 <script>   

 const checkinCount = document.getElementById("in");
 const checkoutCount = document.getElementById("check");
async function Dashboard_data() {
     const checkin_res = await fetch('../../api/routes/checkinRoute.php?request=totalcheckins');
      const checkout_res = await fetch('../../api/routes/checkinRoute.php?request=totalcheckouts');
    const total_checkin = await checkin_res.json();
    const total_checkout = await checkout_res.json();
    checkinCount.innerHTML= total_checkin.checkins;
    checkoutCount.innerHTML= total_checkout.checkouts;
    console.log(total_checkout.checkouts);
 
}
Dashboard_data();
</script>
</body>
</html>
