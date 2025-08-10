<?php include('header.php'); 

$db = new Database();

?>



<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5 headtext">My Medical Services</h2>
    <div class="row g-4" data-aos="zoom-out"  data-aos-duration="3000">
        <?php

        $service = "select * from service order by id desc";

        $serres = $db->select($service);

        if($serres){
          while($servicerow = mysqli_fetch_assoc($serres)){

            ?>
               <div class="col-md-4">
              <div class="card h-100 shadow-sm text-center border-0">
                <div class="card-body">
                  <?php  echo $servicerow['icon'] ; ?>
                  <h5 class="card-title"><?php  echo $servicerow['title'] ; ?></h5>
                  <p class="card-text"><?php  echo $servicerow['description'] ; ?></p>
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
<?php include('footer.php'); ?>
