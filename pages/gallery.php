<?php
    include('header.php');

    $db = new Database();
?>


<link rel="stylesheet" href="../page.css" class="css">

</head>
<body>

<div class="container py-5 headtext">
  <h1 class="text-center fw-bold">Dr. Shiffin Rijvi – Gallery</h1>

  <!-- Photo Gallery -->
  <h2 class="headtext"><i class="bi bi-camera  headtext"></i> Photo Gallery</h2>
  <div class="row g-4" data-aos="fade-right"  data-aos-duration="3000">

  <?php 
      $phsql = "select * from photo";

      $phres = $db->select($phsql);

      if($phres){

        while($row = mysqli_fetch_assoc($phres)){
          ?>

      <div class="col-md-4">
          <img src="../admin/<?php echo $row['photo']; ?>" alt="Doctor with patient" class="gallery-img">
        </div>
          <?php
        }
      }
  ?>
 
   
  </div>

  <!-- Video Gallery -->
  <h2 class="mt-5  headtext"><i class="bi bi-camera-reels headtext"></i> Video Gallery</h2>
  <div class="row g-4" data-aos="fade-left"  data-aos-duration="3000">

    <?php 
      $vdsql = "select * from video";

      $vdres = $db->select($vdsql);

      if($vdres){

        while($row = mysqli_fetch_assoc($vdres)){
          ?>
  
        <div class="col-md-4">
        <iframe src="<?php echo $row['embed_code']; ?>" title="YouTube video"
          allowfullscreen>

        </iframe>
        </div>
          <?php 
        }
      }
      ?>

    

  </div>
</div>
<?php
    include('footer.php');
?>

