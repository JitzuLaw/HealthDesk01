<?php

// HOME PAGE PHP

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Health - Admin Dashboard</title>
    <style>
        /* --- GLOBAL RESET & TYPOGRAPHY --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* STRICT NO BORDER RADIUS POLICY */
        * {
            border-radius: 0 !important;
        }

        body {
            background-color: #ffffff;
            color: #003366;
            display: flex; /* Flexbox for Side + Main layout */
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            transition: 0.3s;
        }

        ul {
            list-style: none;
        }

        /* --- SIDEBAR NAVIGATION (LEFT) --- */
        .sidebar {
            width: 280px;
            background-color: #e6f2ff; /* Light Blue Background */
            border-right: 1px solid #b3d7ff;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            top: 0;
            left: 0;
        }

        .logo-area {
            background-color: #003366;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .logo-area h2 {
            font-size: 1.4rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }

        .logo-area span {
            font-size: 0.8rem;
            color: #b3d7ff;
            display: block;
            margin-top: 5px;
        }

        .nav-links {
            padding-top: 20px;
            flex: 1;
        }

        .nav-links li a {
            display: block;
            padding: 18px 25px;
            color: #003366;
            font-weight: 600;
            font-size: 1rem;
            border-bottom: 1px solid #d9eaff;
            border-left: 4px solid transparent;
        }

        .nav-links li a:hover, 
        .nav-links li a.active {
            background-color: #cce5ff; /* Slightly darker light blue on hover */
            border-left: 4px solid #003366; /* Accent on the left */
            color: #002244;
        }

        .nav-footer {
            padding: 20px;
            border-top: 1px solid #b3d7ff;
            background-color: #d9eaff;
        }

        .btn-logout {
            display: block;
            text-align: center;
            background-color: #003366;
            color: white !important;
            padding: 12px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .btn-logout:hover {
            background-color: #002244;
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content {
            margin-left: 280px; /* Offset by sidebar width */
            flex: 1;
            background-color: #f9fbff;
        }

        /* --- HEADER BAR INSIDE MAIN --- */
        .top-bar {
            background-color: #ffffff;
            height: 70px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
        }

        .page-title h1 {
            font-size: 1.5rem;
            color: #003366;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            font-weight: 600;
        }

        /* --- CONTENT SECTIONS --- */
        .content-container {
            padding: 40px;
        }

        .hero-banner {
            background-color: #0055A4; /* Professional Medium Blue */
            color: white;
            padding: 40px;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero-text h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .hero-text p {
            max-width: 600px;
            color: #e6f2ff;
        }

        /* --- GRID SYSTEM FOR MODULES --- */
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .module-card {
            background: #ffffff;
            border: 1px solid #d1e3f3;
            padding: 30px;
            transition: 0.2s;
        }

        .module-card:hover {
            border-color: #0055A4;
            box-shadow: 0 5px 15px rgba(0, 51, 102, 0.08);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .icon-placeholder {
            width: 50px;
            height: 50px;
            background-color: #e6f2ff;
            color: #0055A4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .module-card h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #002244;
        }

        .module-card p {
            font-size: 0.9rem;
            color: #556677;
            margin-bottom: 20px;
            height: 60px; /* Fixed height for alignment */
            overflow: hidden;
        }

        .card-action {
            display: block;
            width: 100%;
            padding: 10px;
            text-align: center;
            border: 1px solid #0055A4;
            color: #0055A4;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .card-action:hover {
            background-color: #0055A4;
            color: white;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 900px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid #b3d7ff;
            }
            .main-content {
                margin-left: 0;
            }
            .nav-links {
                display: flex;
                flex-wrap: wrap;
            }
            .nav-links li {
                flex: 1 1 50%;
            }
            .nav-links li a {
                text-align: center;
                border-bottom: none;
                border-right: 1px solid #d9eaff;
            }
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="logo-area">
            <h2>HealthDesk</h2>
            <span>Student Portal</span>
        </div>
        
        <ul class="nav-links">
            <li><a href="#" class="active">Dashboard Overview</a></li>
            <li><a href="#">Visit Logs</a></li>
            <li><a href="#">Medical Requirements</a></li>
            <li><a href="#">Inventory & Barrowing</a></li>
        </ul>

        <div class="nav-footer">
            <a href="logout.php" class="btn-logout">Sign Out</a>
        </div>
    </nav>

    <main class="main-content">
        
        <div class="top-bar">
            <div class="page-title">
                <h1>System Dashboard</h1>
            </div>
            <div class="user-profile">
                
             <!--   <span>Logged in as: <?php echo htmlspecialchars($_SESSION['username']);?></span> -->

            </div>
        </div>

        <div class="content-container">
            
            <div class="hero-banner">
                <div class="hero-text">
                    <h2>Welcome!</h2>
                    <p>Check your Clinic visits history, Medical requirements, Items you borrow</p>
                </div>
            </div>

            <div class="modules-grid">

                <div class="module-card">
                    <div class="card-header">
                    <div class="icon-placeholder">01</div>
                </div>
                    <h3>Clinic Visit History</h3>
                    <p>Digital log-in system. Add logs everytime you visit the clinic, Recieve clinical notes from medical staff, View your visit history</p>
                    <button type="button" class="card-action" id = "History" onclick="openVisitManagement()">Manage Visits
                    </button>
            </div>

                <div class="module-card">
                    <div class="card-header">
                    <div class="icon-placeholder">02</div>
                    </div>
                    <h3>Medical Requirements</h3>
                    <p>Upload your medical files. (Medical Forms, Medical Certificates, X-ray Results, Birth Certificate)</p>
                    <button type="button" class="card-action" id = "Requirements">Check Requirements</button>
                    </button>

                </div>
                <div class="module-card">
                    <div class="card-header">
                    <div class="icon-placeholder">03</div>
                    </div>
                    <h3>Inventory & Borrowing</h3>
                    <p>Monitor clinic supplies and track the items you have borrowed from the clinic</p>
                    <button type = "class" class="card-action" id = "Inventory">View Inventory</button>
                </div>
            </div>
        </div>
    </main>
    <script src="homepage.js"></script>

</body>
</html>
