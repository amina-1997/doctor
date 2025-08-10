<?php include('header.php'); 

if(isset($_GET['blogid'])){

    $blogid = $_GET['blogid'];
}





?>

<!-- Single Blog Section -->
<section class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <?php

            $sql = "select * from blog where id ='$blogid'";
            $result = $db->select($sql);
            if($result){
                while($blogrow = mysqli_fetch_assoc($result)){
                    ?>

            <h2 class="fw-bold mb-3"><?php echo $blogrow['title'] ;?></h2>

                    <img src="../admin/<?php echo $blogrow['photo'] ;?>" class="img-fluid rounded shadow mb-4" alt="Blog Image">


                    <p class="text-muted">
                    <i class="bi bi-calendar-event me-2"></i> <?php echo $blogrow['date'] ;?>
                    <span class="mx-3">|</span>
                    <i class="bi bi-person-circle me-2"></i> Dr. Shiffin Rijvi
                    </p>

                    <div class="blog-description mt-4">
                    <p style="text-align:justify;"><?php echo $blogrow['description'] ;?></p>
                    
                    </div>


                    <?php
                }
            }
?>
       


      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
