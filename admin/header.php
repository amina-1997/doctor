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
  session_start();

  if($_SESSION['name'] !="admin"){
    header('location:login.php');
  }

  $aid = $_SESSION['id'];


$appt_sql = "SELECT COUNT(*) as total FROM appointment WHERE seen = 0";
$appt_res = $db->select($appt_sql);
$new_appt_count = 0;
if($appt_res){
    $data = mysqli_fetch_assoc($appt_res);
    $new_appt_count = $data['total'];
}
?>








<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor Website</title>
<!-- bootstarp5.3 -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

<!--  AOS Library -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Lineicons CSS -->
  <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<!-- ckeditor tools link -->
<script src="../tools/ckeditor/ckeditor.js" type="text/javascript"></script>
<!-- Font Awesome 6 -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- fancybox link -->
<script type="text/javascript" src="fancybox/jquery-1.10.2.min.js"></script>
<script type="text/javascript" src="fancybox/jquery.fancybox.pack.js"></script>
<link rel="stylesheet"  type="text/css" href="fancybox/jquery.fancybox.css">

<script type="text/javascript">
  $(document).ready(function(){
    $('.fancybox').fancybox();

  });
</script>
<!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
  <style>
    body{
      overflow-x: hidden;
    }
  
  </style>
</head>


<body>
    
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar d-flex flex-column">
    

       <h4 class="text-white text-center py-3"><a href="index.php" ><i class="bi bi-speedometer2"></i> Dashboard</a> </h4>
      <a href="add_service.php"><i class="bi bi-briefcase"></i> Add Services</a>
      <a href="manage_service.php" class="ms-3 mb-3"> Manage Services</a>
      <a href="add_slider.php"><i class="bi bi-briefcase"></i> Add Slider</a>
      <a href="manage_slider.php" class="ms-3 mb-3"> Manage Slider</a>

      <a href="add_video.php"><i class="bi bi-camera-reels"></i> Add Video</a>
      <a href="manage_video.php" class="ms-3 mb-3"> Manage Video </a>

      <a href="add_image.php"><i class="bi bi-images"></i> Add Image</a>
      <a href="manage_image.php" class="ms-3 mb-3"> Manage Image </a>


      <a href="add_blog.php"><i class="bi bi-journal-text"></i> Add Blog</a>
      <a href="manage_blog.php" class="ms-3 mb-3"> Manage Blog</a>

  <a href="view_appointment.php" class="mb-3">	
    <i class="fa-solid fa-user-doctor"></i> Appointment
   
    <?php if($new_appt_count > 0): ?>
      <span class="badge bg-danger ms-1"><?php echo $new_appt_count; ?></span>
    <?php else: ?>
      <span class="badge bg-secondary ms-1">0</span>
    <?php endif; ?>
  </a>
           <?php
                $msg_sql = "SELECT COUNT(*) as total FROM message WHERE seen = 0";
                $msg_res = $db->select($msg_sql);
                $new_msg_count = 0;
                if($msg_res){
                    $data = mysqli_fetch_assoc($msg_res);
                    $new_msg_count = $data['total'];
                }

          
                    ?>


     <a href="message.php" class="mb-3">
        <i class="bi bi-envelope"></i> Message
        <?php if($new_msg_count > 0): ?>
          <span class="badge bg-danger ms-1"><?php echo $new_msg_count; ?></span>
        <?php else: ?>
          <span class="badge bg-secondary ms-1">0</span>
        <?php endif; ?>
      </a>



       <?php
                $rev_sql = "SELECT COUNT(*) as totall FROM review WHERE seen = 0";
                $rev_res = $db->select($rev_sql);
                $new_rev_count = 0;
                if($rev_res){
                    $data = mysqli_fetch_assoc($rev_res);
                    $new_rev_count = $data['totall'];
                }

          
                    ?>


     <a href="review.php" class="mb-3">
        <i class="fas fa-star"></i> Review
        <?php if($new_rev_count > 0): ?>
          <span class="badge bg-danger ms-1"><?php echo $new_rev_count; ?></span>
        <?php else: ?>
          <span class="badge bg-secondary ms-1">0</span>
        <?php endif; ?>
      </a>


      <a href="admin.php" class="mb-3"><i class="bi bi-person"></i> Admin</a>

      <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
       <!-- Content -->
  <div class="col-md-10 dashboard-content">
       <div class="d-flex justify-content-between align-items-center mb-4">
  <?php

  $namesql = "select * from admin where id = '$aid'";

  $result = $db->select($namesql);

  if($result){
      while($row= mysqli_fetch_assoc($result)){
        $name= $row['name'];

    }}
            ?>
  <h2 class="mb-0 fw-bold" style="border-bottom:2px solid black;">Welcome-<?php echo $name; ?></h2>
    <!-- Profile Image with Dropdown -->
    <div class="dropdown">
      <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="../img/sipu.jpg" alt="Doctor Profile" class="rounded-circle" width="50" height="50">
      </a>
      <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="profileDropdown">
      <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
      <li><a class="dropdown-item" href="changepassword.php"><i class="bi bi-lock me-2"></i>change password</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
      </ul>
    </div>
    
    </div>


