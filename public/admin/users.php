
<?php
    require  "../../config.php";             
    require BASE_PATH .'\api\controllers\roomController.php';
    // Initiatie class
    $room_Object = new Room();
     // $user_Object = new User();
        //$checkin_Object = new Checkin();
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
                <li style="background: rgba(255,255,255,0.1);width:100%;margin:0px;display:block;padding:5px"><i class="fa fa-users" style="color:orange"></i> Users</li>
                 <li><a href="rooms.php"><i class="fa fa-bed" style="color:#f75322ff;"></i> Rooms</a></li>
                <li><a href="checkin.php"><i class="fa fa-sign-in-alt" style="color:#13a0f1ff"></i> Check-in</a></li>
                <li><a href="checkout.php"><i class="fa fa-sign-out-alt" style="color:#0fcbecff"></i> Check-out</a></li>
                <li><a href="earnings.php"><i class="fa fa-dollar-sign" style="color:#e6a416ff"></i> Earnings</a></li>
                <li><a href="downloads.php"><i class="fa fa-download" style="color:#e925d8ff"></i> Downloads</a></li>
            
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
                   <h2 id="total-users"> </h2>
                    <p>Users</p>
                </div>
                <div class="card">
                    <i class="fa fa-door-open card-icon"></i>
                    <h2>
                        <?php 
            $room_Object->Occupied_rooms();
            ?>  </h2>
                    <p>Active Rooms</p>
                </div>
                 
                <div class="card">
                    <i class="fa fa-door-closed card-icon"></i>
                    <h2><?php 
            $room_Object->Available_rooms();
            ?></h2>
                    <p>Available Rooms</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-in-alt card-icon"></i>
                    <h2 id="checkin"> </h2>
                    <p>Check-ins Today</p>
                </div>
                <div class="card">
                    <i class="fa fa-sign-out-alt card-icon"></i>
                    <h2 id="checkout"></h2>
                    <p>Check-outs Today</p>
                </div>
            </div>
   
             <button onclick="openForm()" class="btn btn-primary" style="font-size:13px"> <i class="fa fa-plus"></i> Add user</button>
             <br>
               <h5>System Users</h5>
            <!-- Row 2: Earnings -->
            <div class="earnings-row">
            <div class="user-table" id="user-table">
           
            </div>
            </div>

            <!-- Row 3: Report -->
            <div class="report-section" id="form-wrapper"
            style="background: rgba(13, 14, 13, 0.6);
            display:flex;justify-content:center;position:fixed;z-index:9;height:100Vh;
            top:0;left:0;width:100%">
                
                <div class="form-container" id="form" style="margin-top:20px">
                    <span  onclick="closeForm()"
                    style="float:right;color:red;font-weight:bolder;font-size:15px;cursor:pointer">X</span>
        <h2>Sytem user</h2>
        <form id="regform">
            <label for="fullname">Full Name</label>
            <input type="text" name="fullname" id="fullname" placeholder="Enter your full name" required>

            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
                <option value="" disabled selected>Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="username">Username</label>
            <input type="text" name="username" id="username" placeholder="Choose a username" required>

            <label for="password">Password</label>
            <input type="text" id="password" name="password"  placeholder="Enter your password" required>
              <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="" disabled selected>Select </option>
                <option value="Receptionist">Receptionist</option>
                <option value="Accountant">Accountant</option>
                 <option value="Admin">Admin</option>
            </select>


            <button type="submit" style=" width: 100%;
            padding: 12px;
            background: #4b7bec;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;">Submit</button>
        </form>
    </div>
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
        //script to add user
const regform= document.getElementById("regform");
//const pagination= document.getElementById("pagination");
 regform.addEventListener("submit", async (e) => {
    e.preventDefault();

    //const password = document.getElementById("password").value.trim();
    const formData = new FormData(regform);
     const res = await fetch('../../api/routes/userRoute.php?request=adduser', {
      method: "POST",
      body: formData,
    });
    const data = await res.json();
    console.log(data.message);
    document.getElementById("fullname").value="";
    document.getElementById("gender").value="";
    document.getElementById("username").value="";
    document.getElementById("password").value="";
    document.getElementById("role").value="";
      alert(data.message);
      showUsers();
      return;
    }
 );
 </script>
 <script>
// display users
async function showUsers() {
    const userCard = document.getElementById("user-table");
    // Fetch data
    const res = await fetch('../../api/routes/userRoute.php?request=fetchusers'
    );
    const response = await res.json();

    const user_data = response.user_data;
    // Build table
    html = `
        <table class= "table table-striped table-bordered table-hover" style="text-align:center">
                <tr>
                <th>S/N</th>
                <th>Full name</th>
                 <th>Gender</th>
                <th>Username</th>
                <th>Password</th>
                 <th>Role</th>
                  <th>Action</th></tr>
    `;

    if (user_data.length > 0) {
        let count = 1;
        html += user_data.map(user => `
            <tr>
                <td>${count++}</td>
                <td>${user.FullName}</td>
                 <td>${user.Gender}</td>
                <td>${user.Username}</td>
                <td>${user.Password}</td>
                <td>${user.Role}</td>
                <td><a href="edituser.php?id=${user.id}" class="btn btn-info" style="text-decoration:none"><i class="fa fa-edit"></i> Edit</a>
                    <button class="btn btn-danger del"  data-id="${user.id}" style="margin-left:15px"><i class="fa fa-trash"></i> Delete</button>
                </td>
            </tr>
        `).join("");
    } else {
        html += `<tr><td colspan="7" style="text-align:center;">No record yet</td></tr>`;
    }

    html += `
            </tbody>
        </table>
    `;
 userCard.innerHTML = html;
}
showUsers();
 </script>
 <script>
//delete user
// ✅ Remove item from cart
const userCard = document.getElementById("user-table");
async function DeleteUser(id) {
  try {
    const res = await fetch(`../../api/routes/userRoute.php?request=deleteuser&&id=${id}`, {
      method: "DELETE"
    });

    const data = await res.json();

    if (data.message==="error") {
      alert( "Error Deleting user");
      return;
    }
    alert("User deleted");
    //ShowUsers();
  } catch (err) {
    console.error("Error deleting user:", err);
  }
}
//script to delete user
userCard.addEventListener("click", async (e) => {
  if (e.target.classList.contains("del")) {
    const Id = e.target.dataset.id;
    
Swal.fire({
   title: "Are you sure You want to delete User?",
   text: "This cannot be undone!",
   icon: "warning",
   showCancelButton: true,
}).then(async(result)=>{
   if(result.isConfirmed){
        await DeleteUser(Id);
        showUsers();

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
