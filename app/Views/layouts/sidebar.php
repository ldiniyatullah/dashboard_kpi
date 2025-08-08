<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
        margin: 0;
        font-family: Arial, sans-serif;
        }

        .sidebar {
        width: 220px;
        height: 100vh;
        background-color: #e74c3c;
        color: white;
        }
        .sidebar h2 {
        text-align: center;
        padding: 2px 0;
        padding-bottom: 20px;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .menu-header {
        background-color: #e74c3c;
        padding: 10px 0px ;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        }

        .dropdown-menu {
        background-color: #34495e;
        display: none;
        flex-direction: column;
        }

        .dropdown-menu a {
        color: #bdc3c7;
        text-decoration: none;
        display: flex;
        align-items: center;
        }

        .dropdown-menu a:hover {
        background-color: #3b536c;
        }

        .dropdown-menu a i {
        margin-right: 10px;
        }

        .rotate {
        transform: rotate(180deg);
        transition: 0.3s;
        }

        .arrow {
        transition: 0.3s;
        }
    </style>
</head>
<body>
    <div class="sidebar">
    <div class="header">
        <h2>Trusmi Group</h2>
    </div>
    <div class="menu-header">
        <div><i class="fas fa-home" ></i> Dashboard</div>
    </div>
    <div class="menu-header" onclick="toggleDropdown()">
        <div><i class="fas fa-chart-bar"></i> KPI</div>
        <i class="fas fa-chevron-down arrow" id="arrow-icon"></i>
    </div>
    <div class="dropdown-menu" id="dropdown">
        <a href="#"><i class="fas fa-chart-bar"></i> Hitung KPI</a>
        <a href="#"><i class="fas fa-chart-line"></i> Chart</a>
    </div>
    <div class="menu-header">
        <div><a href="/karyawan"><i class="fas fa-users"></i> Karyawan</a></div>
    </div>
    </div>
    
<script>
  function toggleDropdown() {
    const dropdown = document.getElementById("dropdown");
    const arrow = document.getElementById("arrow-icon");
    dropdown.style.display = dropdown.style.display === "flex" ? "none" : "flex";
    arrow.classList.toggle("rotate");
  }
</script>
</body>
</html>
