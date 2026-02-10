<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Navbar</title>

<!-- Icons -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

.navbar{
    height:70px;
    background:#2f66b3;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 35px;
    color:white;
}

/* LEFT */
.nav-left{
    display:flex;
    align-items:center;
    gap:25px;
}

.logo{
    font-size:32px;
    font-weight:500;
}

.menu{
    font-size:22px;
    cursor:pointer;
}

/* CENTER */
.nav-center{
    display:flex;
    align-items:center;
    gap:20px;
}

.dropdown{
    padding:10px 20px;
    border-radius:6px;
    border:none;
    font-size:15px;
}

.search-box{
    background:#e5e5e5;
    padding:9px 14px;
    border-radius:6px;
    display:flex;
    align-items:center;
    gap:10px;
}

.search-box input{
    border:none;
    background:transparent;
    outline:none;
    width:230px;
    font-size:14px;
}

/* RIGHT */
.nav-right{
    display:flex;
    align-items:center;
    gap:28px;
}

.nav-right a{
    text-decoration:none;
    color:white;
    font-size:16px;
    display:flex;
    align-items:center;
    gap:6px;
    transition:0.3s;
}

.nav-right a:hover{
    opacity:0.8;
}

/* LAYOUT */
.main-container{
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:calc(100vh - 70px);
    background:linear-gradient(180deg,#0f2027,#203a43);
    color:white;
    padding-top:20px;
}

/* Section title */
.sidebar h3{
    padding:15px 25px;
    font-weight:500;
}

/* Menu */
.menu-list{
    list-style:none;
}

.menu-list li{
    display:flex;
    align-items:center;
    gap:14px;
    padding:14px 25px;
    cursor:pointer;
    transition:0.3s;
}

.menu-list li:hover{
    background:#0f2027;
}

/* .menu-list li.active{
    background:linear-gradient(180deg,#0f2027,#203a43);
} */

/* Dummy image */
.sidebar-img{
    width:20px;
}

/* CONTENT AREA */
.content img{
    width:100%;        /* makes it responsive */
    max-width:1100px; /* prevents it from becoming too large */
    height:auto;      
    display:block;
    margin:0 auto;    /* centers the image */
    border-radius:10px; /* optional - modern UI look */
}

</style>
</head>

<body>

<nav class="navbar">

    <!-- Left -->
    <div class="nav-left">
        <div class="logo">Admin</div>
        <i class="fa-solid fa-bars menu"></i>
    </div>

    <!-- Center -->
    <div class="nav-center">
        <select class="dropdown">
            <option>FY: 2025-26</option>
        </select>

        <div class="search-box">
            <input type="text" placeholder="Search SO here...">
            <i class="fa-solid fa-caret-down"></i>
        </div>
    </div>

    <!-- Right -->
<div class="nav-right">
    <a href="#"><i class="fa-solid fa-chart-column"></i> SO</a>
    <a href="#"><i class="fa-solid fa-cart-shopping"></i> PO</a>
    <a href="#"><i class="fa-solid fa-file-lines"></i> GRR</a>
    <a href="#"><i class="fa-solid fa-box"></i> Items</a>
    <a href="#"><i class="fa-solid fa-indian-rupee-sign"></i> Invoices</a>

    <!-- NEW -->
    <a href="#"><i class="fa-solid fa-receipt"></i> Purchase Bills</a>
    <a href="#"><i class="fa-solid fa-building"></i> TrueERP</a>
</div>


</nav>

<div class="main-container">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h3>Features</h3>

        <ul class="menu-list">

    <li>
        <i class="fa-solid fa-gauge-high"></i>
        Features
    </li>

    <li>
        <i class="fa-solid fa-indian-rupee-sign"></i>
        Finance Dashboard
    </li>

    <li class="active">
        <i class="fa-solid fa-chart-line"></i>
        General Dashboard
    </li>

</ul>

    </div>

    <!-- RIGHT CONTENT -->
    <div class="content">
        <img src="erp_features.png" alt="">
    </div>

</div>

</body>
</html>
