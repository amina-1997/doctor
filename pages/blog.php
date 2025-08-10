<?php include('header.php'); ?>
<!-- Header -->
<header class="py-5">
  <div class="container text-center">
    <h1 class="display-5 " style="color:#ee7fb5;">Dr. Shiffin Rijvi's Blog</h1>
    <p class="lead">Latest health tips, news & expert advice</p>
  </div>
</header>

<!-- Main Content -->
<div class="container" data-aos="fade-up" data-aos-duration="2000">
  <div class="row">

  <div class="col-lg-9 m-auto">
    
    <?php
    
      $blog ="select * from blog ORDER BY id DESC";

      $bres = $db->select($blog);

      if($bres){

        while($brows=mysqli_fetch_assoc($bres)){
          ?>
    <!-- Blog Posts -->

      <div class="card mb-4 shadow-sm">
        <img src="../admin/<?php echo $brows['photo'];?>" class="card-img-top" alt="Dr.Shiffin Rijvi's Blog Image">
        <div class="card-body">
          <h5 class="card-title"><?php echo $brows['title'];?></h5>
          <p class="text-muted mb-2"><i class="bi bi-calendar"> </i><?php echo $brows['date'];?> <i class="bi bi-person-circle"></i> Dr. Shiffin Rijvi</p>
          <p class="card-text"><?php echo $brows['description'];?></p>
          <a href="single.php?blogid=<?php echo $brows['id'];?>" class="btn book btn-sm">Read More</a>
        </div>
      </div>
<?php
        }
      }
      ?>
        </div>
        </div>
  </div>

<?php include('footer.php'); ?>