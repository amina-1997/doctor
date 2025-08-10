<?php 

  include('config/database.php');
  $db = new Database();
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

  <meta name="description" content="Official website of Dr. Shiffin Rijvi – Gynecologist & Obstetrician in Dhaka. Book appointments, view services, gallery, patient reviews, and health tips.">
  <meta name="keywords" content="Dr. Shiffin Rijvi, gynecologist Dhaka, obstetrician, FCPS, women's health, high-risk pregnancy, infertility specialist, Anwer Khan Medical College, appointment booking">
  <meta name="author" content="Dr. Shiffin Rijvi">
  <meta name="robots" content="index, follow">

<!-- bootstarp5.3 -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

<!--  AOS Library -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- bootstarp Lineicons CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">

    <link rel="icon" type="image/x-icon" href="img/sipu.png" alt="Dr. Shiffin Rijvi | Gynecologist & Obstetrician in Dhaka">
    <style>

      body{
        overflow-x: hidden;
      }

  
  /* Optional: icon color */
  .custom-toggler i {
    color: black;
    font-size: 1.5rem;
  }
    </style>

</head>


<body>
<div class="p01">
  <nav class="navbar navbar-expand-lg py-4 shadow">
    <div class="container px-4">
      <!-- Logo -->
      <a class="navbar-brand" href="../index.php">
        <b style="color:#e84393;">Dr.</b> <span class="fs-6" style="color:#f06aab;">Shiffin Rijvi</span>
      </a>
<button class="navbar-toggler custom-toggler" id="navbar-toggler" type="button" data-bs-toggle="collapse"
  data-bs-target="#top-navbar" aria-controls="top-navbar" aria-expanded="false"
  aria-label="Toggle navigation">

  <i class="bi bi-list" id="menu-icon"></i>
</button>


    <!-- Navigation Menu -->
    <div class="collapse navbar-collapse" id="top-navbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="pages/cv.php" class="nav-link">Cv</a></li>
        <li class="nav-item"><a href="pages/service.php" class="nav-link">Service</a></li>
        <li class="nav-item"><a href="pages/appointment.php" class="nav-link">Appointment</a></li>
        <li class="nav-item"><a href="pages/gallery.php" class="nav-link">Gallery</a></li>
        <li class="nav-item"><a href="#testimonialCarousel" class="nav-link">Reviews</a></li>
        <li class="nav-item"><a href="pages/blog.php" class="nav-link">Blog</a></li>
        <li class="nav-item"><a href="pages/contact.php" class="nav-link">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>




 

  <!-- Navbar End -->
<style>
  .tn{
   width:100%;
  }
</style>
  <!-- Welcome Section -->
  <section id="wellcome"  data-aos="zoom-in"  data-aos-duration="3000">
    <div class="container-fluid">
      <div class="row slide-img ">
        <div class="col-sm-1"></div>
          <div class="col-sm-5 slider-text ps-5 text-light">
                <h3 class="text1">Dr. Shiffin Rijvi</h3>
                <h3>Gynae & ObsG</h3>
                
                <p>MBBS, DGO, FCPS
                Associate Professor, Dept. of Gynae & Obs
                Anwer Khan Modern Medical College</p>
                <p><a href="pages/appointment.php" class="btn book">book an Appointment</a>
                <a href="pages/contact.php" class="btn book">Contact</a>
              </p>
          </div>
          <div class="col-sm-5 im1">
            <img src="img/sipu.png" alt="" class="im1">
          </div>
          <div class="col-sm-1"></div>
        </div>
        
      </div>
  </section>
  </div>
  <div class="design"></div>
<!-- Carousel -->
<div id="demo" class="carousel slide" data-bs-ride="carousel">

  <!-- Indicators/dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>

  <?php 

    $slider ="select * from slider";
    $sliderres = $db->select($slider);

    if($sliderres){
      while($row = mysqli_fetch_assoc($sliderres)){
        ?>

  <!-- The slideshow/carousel -->
  <div class="carousel-inner">
  <div class="carousel-item active">
    <img src="admin/<?php echo $row['image1']; ?>" alt="Dr. Shiffin Rijvi | Gynecologist & Obstetrician in Dhaka" class="d-block w-100">
    <div class="carousel-caption d-none d-md-block">
      <h5><?php echo $row['title1']; ?></h5>
      <p><?php echo $row['des1'] ;?></p>
    </div>
  </div>
  <div class="carousel-item">
    <img src="admin/<?php echo $row['image2'] ;?>" alt="Dr.Shiffin Rijvi " class="d-block w-100">
    <div class="carousel-caption d-none d-md-block">
      <h5><?php echo $row['title2'] ;?></h5>
      <p><?php echo $row['des2'] ;?></p>
    </div>
  </div>
  <div class="carousel-item">
    <img src="admin/<?php echo $row['image3'] ;?>" alt="Dr.Shiffin Rijvi " class="d-block w-100">
    <div class="carousel-caption d-none d-md-block">
      <h5><?php echo $row['title3']; ?></h5>
      <p><?php echo $row['des3']; ?></p>
    </div>
  </div>
</div>


<?php
      }
    }


  ?>
  <!-- Left and right controls/icons -->
  <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>
<div class="design"></div>
<!-- about -->
<section id="about" class="py-5 bg-light"  data-aos="zoom-in-down"  data-aos-duration="3000">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <img src="img/sipu.png" class="img-fluid rounded shadow" alt="Dr. Shiffin Rijvi">
      </div>
      <div class="col-md-6">
        <h3>About Dr. Shiffin Rijvi</h3>
        <p>Dr. Shiffin Rijvi is a renowned gynecologist with over 25 years of experience. She is dedicated to providing the highest quality care to women at all stages of life.</p>
        <ul>
          <li>MBBS, DGO, FCPS</li>
          <li>Associate Professor, Anwer Khan Modern Medical College</li>
          <li>Specialist in High Risk Pregnancy & Infertility</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<a href="pages/service.php">
  
<!-- service -->
<section id="services" class="py-5" data-aos="fade-up"  data-aos-duration="3000">
  <div class="container text-center">
    <h3 class="mb-4 text-light fw-bold">Services</h3>
    <div class="row">

    <?php 
      $sersql = "select * from service order by id asc limit 3";

      $serres = $db->select($sersql);

      if($serres){

        while($row = mysqli_fetch_assoc($serres)){
          ?>

      <div class="col-md-4">
        <div class="card shadow p-3">
          <?php echo $row['icon'];?>
          <h5><?php echo $row['title'];?></h5>
          <p><?php echo $row['description'];?></p>
        </div>
      </div>
          <?php 
        }
      }
    ?>
      
  
    </div>
  </div>
</section>
</a>
<!-- gallery -->
<section id="gallery" class="py-5" data-aos="fade-up"  data-aos-duration="3000">
  <div class="container text-center">
    <h3 class="mb-4">Gallery</h3>
    <div class="row g-4 ms-5">

    
  <?php 
      $psql = "select * from photo order by id desc limit 3";

      $pres = $db->select($psql);

      if($pres){

        while($row = mysqli_fetch_assoc($pres)){
          ?>
       <div class="col-sm-5 col-md-5">
        <img src="admin/<?php echo $row['photo']; ?>" class="img-fluid rounded shadow" alt="Dr.Shiffin Rijvi's photos" style="height:350px;">
      </div>
        <?php
        }
      }

        ?>
    
    <a href="pages/gallery.php" class="book" >see more photos</a>

    </div>
  </div>
</section>
<section class="videos container my-5" data-aos="fade-left"  data-aos-duration="3000">

 <?php 
      $vdsql = "select * from video order by id desc limit 1";

      $vdres = $db->select($vdsql);

      if($vdres){

        while($row = mysqli_fetch_assoc($vdres)){
          ?>
  
  <div class="ratio ratio-16x9">
    <iframe src="<?php echo $row['embed_code']; ?>" title="YouTube video"
      allowfullscreen>

    </iframe>
  </div>

  <?php
        }
      }
      ?>
  <a href="pages/gallery.php" class="book" >see more videos</a>

</section>
<!-- testimonial -->
<div id="testimonialCarousel" class="carousel slide w-50 m-auto" data-bs-ride="carousel" data-aos="fade-right"  data-aos-duration="3000">
<h3 class="text-center fw-bold w-60 m-auto testhead p-3">Patient Reviews</h3>
  
<div class="carousel-inner">
<div class="carousel-inner">
  <?php 
  $reviewsql = "SELECT * FROM review ORDER BY id DESC LIMIT 6";
  $revres = $db->select($reviewsql);

  if($revres){
      $isFirst = true;
      while($row = mysqli_fetch_assoc($revres)){
          ?>
          <div class="carousel-item <?php echo $isFirst ? 'active' : ''; ?>">
            <div class="testimonial-item text-center p-4">
              <p class="testimonial-text px-5 pt-4">"<?php echo htmlspecialchars($row['review']); ?>"</p>
              <p class="testimonial-author">-<?php echo htmlspecialchars($row['name']); ?></p>
            </div>
          </div>
          <?php
          $isFirst = false;
      }
  } else {
      echo '<div class="carousel-item active"><div class="testimonial-item text-center p-4"><p>No reviews yet.</p></div></div>';
  }
  ?>
</div>



    
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<section id="review-toggle" class="pt-5">
  <div class="container text-center">
    <!-- Button to Show Form -->
    <button id="toggleReviewForm" class="btn btn-outline btn-sm px-4 rounded-pill mb-3">
      ✍️ Write a Review
    </button>

    <!-- Hidden Form Initially -->
    <div id="reviewForm" class="card shadow-sm p-4 mx-auto" style="max-width: 500px; display: none; border-radius: 1rem;">
      <h5 class="text-center mb-3">Share Your Feedback</h5>

      <?php
      if (isset($_POST['submit'])) {
       $name = $_POST['name'];
      $review = $_POST['review'];

          if(empty($name) || empty($review)){
              echo"<script>
            alert('Requied field must be fullfilled');
        </script>";
          }else{
            $resql = "insert into review (name, review) values ('$name', '$review')";
            $result = $db->insert($resql);
            if($result){
              
          echo"<script>
                  alert('review added successfully');
              </script>";
            }else{
              echo"<script>
                  alert('Process failed');
              </script>";
            }
            }
          }
        
    ?>

        
      <form action="" method="POST">
        <div class="mb-2">
          <input type="text" name="name" class="form-control form-control-sm" placeholder="Your Name" required>
        </div>
        <div class="mb-3">
          <textarea name="review" class="form-control form-control-sm" rows="3" placeholder="Your Review" required></textarea>
        </div>
        <div class="text-center">
          <button type="submit"  name="submit" class="btn btn-sm book px-4 rounded-pill">Submit</button>
        </div>

      </form>


    </div>
  </div>
</section>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const btn = document.getElementById("toggleReviewForm");
    const form = document.getElementById("reviewForm");

    btn.addEventListener("click", function () {
      if (form.style.display === "none") {
        form.style.display = "block";
        btn.textContent = "❌ Close Review Form";
      } else {
        form.style.display = "none";
        btn.textContent = "✍️ Write a Review";
      }
    });
  });
</script>



<!-- blog -->
<section id="blog" class="py-5"  data-aos="flip-left"  data-aos-duration="3000">
  <div class="container text-center">
    <h3 class="mb-4">Health Tips & Advice</h3>
    <div class="row">

    <?php
    
      $blog ="select * from blog ORDER BY id DESC LIMIT 3";

      $bres = $db->select($blog);

      if($bres){

        while($brows=mysqli_fetch_assoc($bres)){
          ?>

    <div class="col-md-4">
        <div class="card shadow-sm h-100 d-flex flex-column">
          <img src="admin/<?php echo $brows['photo'] ; ?>" class="card-img-top" alt="Dr.Shiffin Rijvi's blog">
          <div class="card-body">
            <h6 class="card-title"><?php echo $brows['title'] ; ?></h6>
            <a href="pages/blog.php" class="btn book btn-sm ">Read More</a>
          </div>
        </div>
      </div>

          <?php
        }
      }

    ?>
      
    </div>
  </div>
</section>
<section id="contact" class="py-5 bg-light"  data-aos="flip-right"  data-aos-duration="3000">
  <div class="container">
    <h3 class="text-center mb-4">Chamber's Address</h3>
    <div class="row">
      <div class="col-sm-1"></div>
      <div class="col-md-5">
        <h5>Dr. Shiffin Rijvi Chamber</h5>
        <p><i class="lni lni-map-marker"></i> House 123, Road 4, Dhanmondi, Dhaka</p>
        <p><i class="lni lni-phone"></i> +880 1234-567890</p>
        <p><i class="lni lni-envelope"></i> info@drshiffin.com</p>
        <p><strong>Visiting Hours:</strong> 5 PM - 9 PM (Sun - Thu)</p>
      </div>
      <div class="col-md-6">
        <iframe src="https://www.google.com/maps?q=Dhanmondi,+Dhaka,+Bangladesh&output=embed" width="100%" height="300" style="border:0;" allowfullscreen loading="lazy"></iframe>
      </div>
    </div>
  </div>
</section>

<section id="appointment" class="py-5 bg-light"  data-aos="fade-up"  data-aos-duration="3000">
  <div class="container">
    <h3 class="text-center mb-4">Book an Appointment</h3>
    <form action="submit_appointment.php" method="post" class="row g-3">
      <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
      </div>
      <div class="col-md-6">
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col-12">
        <textarea name="message" class="form-control" placeholder="Your Message..." rows="4"></textarea>
      </div>
      <div class="col-12 text-center">
        <button type="submit" class="btn book px-5">Submit</button>
      </div>
    </form>
  </div>
</section>


 <?php include('pages/footer.php');?>