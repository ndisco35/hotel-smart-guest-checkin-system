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
    <link rel="stylesheet" href="admin.css">
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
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
    height: 120px;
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
    width: 220px;
    background-color: #030d27ff;
    color: #fff;
    padding:0px 0;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.admin-profile {
    text-align: center;
    margin-bottom: 40px;
    background: #182a57ff;
    width: 100%;
margin-top:0;
padding:10px;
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
    width: 100%;
}

.sidebar-menu li {
    padding: 12px 20px;
    display: flex;
    align-items: center;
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
                <h3>Hi, <?php echo $username ;?></h3>
            </div>
            <ul class="sidebar-menu">
                <li style="background: rgba(255,255,255,0.1);"><i class="fa fa-dashboard"></i> Dashboard</li>
                <li><a href="users.php"><i class="fa fa-users" style="color:orange"></i> Users</a></li>
                <li><a href="rooms.php"><i class="fa fa-bed" style="color:#f75322ff;"></i> Rooms</a></li>
                <li><a href="checkin.php"><i class="fa fa-sign-in-alt" style="color:#13a0f1ff"></i> Check-in</a></li>
                <li><a href="checkout.php"><i class="fa fa-sign-out-alt" style="color:#0fcbecff"></i> Check-out</a></li>
                <li><a href="earnings.php"><i class="fa fa-dollar-sign" style="color:#e6a416ff"></i> Earnings</a></li>
                <li><a href="downloads.php"><i class="fa fa-download" style="color:#e925d8ff"></i> Download</a></li>
                <li><a href="logout.php"><i class="fa fa-sign-out" style="color:#f5836fff"></i> Logouts</a></li>
            </ul>
        </aside>

        <!-- Main Dashboard Area -->
        <main class="main-content">
            <!-- Row 1: Cards -->
             <h1>Dashboard</h1>
            <div class="cards-row">
                <div class="card">
                    <i class="fa fa-bed card-icon"></i>
                    <h2>  <?php 
            $room_Object->Total_rooms();
            ?></h2>
                    <p>Total Rooms</p>
                </div>
                <div class="card">
                    <i class="fa fa-users card-icon"></i>
                    <h2 id="total-users"> 
           
            </h2>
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
     <h1>Earnings</h1>
            <!-- Row 2: Earnings -->
            <div class="earnings-row">
                <div class="earning-card">
                    <h4>Yesterday</h4>
                    <p id="yesterday"></p>
                </div>
                <div class="earning-card">
                    <h4>Today So Far</h4>
                    <p id="today"></p>
                </div>
                <div class="earning-card">
                    <h4>Last 7 Days</h4>
                    <p id="last7"></p>
                </div>
                <div class="earning-card">
                    <h4>Last Month</h4>
                    <p id="month"></p>
                </div>
            </div>

            <!-- Row 3: Report -->
            <div class="report-section">
                <h3>This Month Analytics</h3>
                 <div class="cards-row">
                <div class="card">
                    <i class="fa fa-user card-icon" style="color:#410586ff"></i>
                    <h2 id="return"></h2>
                    <p>Returning Guest</p>
                </div>
                <div class="card">
                    <i class="fa fa-users card-icon" style="color:#4bf259ff"></i>
                    <h2 id="unique"></h2>
                    <p>Unique</p>
                </div>
                <div class="card">
                    <i class="fa fa-users card-icon"></i>
                    <h2 id="total"></h2>
                    <p>Total</p>
                </div></div>
            </div>
              <!-- Row 4: Report -->
            <div class="report-section">
                <h3></h3>
                <div class="report-placeholder"> <canvas id="barChart" style="height: 450px;"></canvas></div>
            </div>
        </main>
    </div>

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
<script>
    
// ✅ Earning data

 const today = document.getElementById("today");
 const yesterday = document.getElementById("yesterday");
 const last7 = document.getElementById("last7");
 const lastMonth = document.getElementById("month");
async function Earning_data() {

    const today_res = await fetch('http://localhost/smartcheck/api/routes/earningRoute.php?request=today');
     const yes_res = await fetch('../../api/routes/earningRoute.php?request=yesterday');
      const last7_res = await fetch('../../api/routes/earningRoute.php?request=last7');
    const month_res = await fetch('../../api/routes/earningRoute.php?request=last_month');
    const sum_today = await today_res.json();
    const sum_yes = await yes_res.json();
      const sum_last7 = await last7_res.json();
        const sum_month = await month_res.json();
    const earnings_today= sum_today.earningToday;
  
  const earnings_yesterday= sum_yes.earningYesterday;
   
  const earnings_7= sum_last7.earning7;
  
const earnings_lastMonth= sum_month.earningLastMonth;

  today.innerHTML= '$' + earnings_today;
  yesterday.innerHTML= '$' + earnings_yesterday;
  last7.innerHTML= '$' + earnings_7;
  lastMonth.innerHTML= '$' + earnings_lastMonth;
  //  console.log(sum_yes.earningYesterday);
 
}
Earning_data();

</script>

<script>
    
// ✅ monthly visitors analysis

 const returnCount = document.getElementById("return");
 const uniqueCount = document.getElementById("unique");
 const totalCount = document.getElementById("total");
async function Analytic_data() {

    const return_res = await fetch('../../api/routes/checkinRoute.php?request=returning');
     const unique_res = await fetch('../../api/routes/checkinRoute.php?request=unique');
      const total_res = await fetch('../../api/routes/checkinRoute.php?request=total');
    const total_returns = await return_res.json();
    const total_unique = await unique_res.json();
    const total = await total_res.json();
    returnCount.innerHTML= total_returns.return;
    uniqueCount.innerHTML= total_unique.unique;
    totalCount.innerHTML= total.total;
   // console.log(total_checkin.checkins);
 
}
Analytic_data();
</script>
<script>
    const year = new Date().getFullYear()
async function loadMonthlyRevenue() {
    const response = await fetch("http://localhost/smartcheck/api/routes/earningRoute.php?request=earningchart");
    const data = await response.json();

    const labels = data.map(item => item.month);
    const values = data.map(item => item.total_revenue);

    const ctx = document.getElementById("barChart");

    new Chart(ctx, {
        type: "bar",
        data: {
            labels: labels,
            datasets: [{
                label: "Monthly Earnings",
                data: values,
                backgroundColor: "#070216ff",
                barThickness: 55,       // 👈 reduces bar width
                maxBarThickness: 90,    // 👈 max width cap
            }]
        },
        plugins: [ChartDataLabels],     // 👈 MUST add plugin here
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: { display: true },

                // 📌 Data labels on each bar
                datalabels: {
                    color: 'white',
                    anchor: 'center',
                    align: 'center',
                    font: {
                        weight: 'bold',
                        size: 12
                    },
                    formatter: (value) => {
                        return value.toLocaleString(); // formatting e.g. 250,000
                    }
                },

                title: {
                    display: true,
                    text: 'Monthly Revenue Generated By Checkins'+'(' + year + ')',
                    font: { size: 18, weight: 'bold' }
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

loadMonthlyRevenue();
</script>

</body>
</html>