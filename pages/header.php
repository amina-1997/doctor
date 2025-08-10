<?php
  include('../config/database.php');
  $db= new Database();

  $ip = $_SERVER['REMOTE_ADDR'];
$date = date("Y-m-d");

$sql = "INSERT INTO visitor (ip_address, visit_date) 
        SELECT * FROM (SELECT '$ip', '$date') AS tmp 
        WHERE NOT EXISTS (
            SELECT * FROM visitor WHERE ip_address = '$ip' AND visit_date = '$date'
        )";

$visitres = $db->insert($sql);

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dr. Shiffin Rijvi | Gynecologist & Obstetrician in Dhaka</title>
<!-- bootstarp5.3 -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

<!--  AOS Library -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Lineicons CSS -->
  <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="page.css">
  <link rel="icon" type="image/x-icon" href="../img/sipu.png">

</head>


<body>
<div class="p01">
  <!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg py-4 shadow">
    <div class="container px-4">
      <!-- Logo -->
      <a class="navbar-brand" href="../index.php">
        <b style="color:#e84393;">Dr.</b> <span class="fs-6" style="color:#f06aab;">Shiffin Rijvi</span>
      </a>

      <!-- Toggle Button for Mobile -->
   <button class="navbar-toggler custom-toggler" id="navbar-toggler" type="button" data-bs-toggle="collapse"
  data-bs-target="#top-navbar" aria-controls="top-navbar" aria-expanded="false"
  aria-label="Toggle navigation">

  <i class="bi bi-list" id="menu-icon"></i>
</button>

      <!-- Navigation Menu -->
      <div class="collapse navbar-collapse" id="top-navbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a href="../index.php" class="nav-link">Home</a>
          </li>
          <li class="nav-item">
            <a href="cv.php" class="nav-link">Cv</a>
          </li>

          <li class="nav-item">
            <a href="service.php" class="nav-link">Service</a>
          </li>
         

          <li class="nav-item">
            <a href="appointment.php" class="nav-link">Appointment</a>
          </li>

          <li class="nav-item">
            <a href="gallery.php" class="nav-link">Gallery</a>
          </li>

         
          <li class="nav-item">
            <a href="blog.php" class="nav-link">Blog</a>
          </li>
          <li class="nav-item">
            <a href="contact.php" class="nav-link">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
 

  <!-- Navbar End -->