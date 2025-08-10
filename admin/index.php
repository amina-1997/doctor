<?php include('header.php'); 
?>


<div class="container-fluid py-4">
  <div class="row g-4">
    
    <!-- Card 1: Appointments -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">

        <?php 

          $sqlcount = "select count(*) as counting from appointment";

          $countres = $db->select($sqlcount);

          if($countres){

            while($rows = mysqli_fetch_assoc($countres)){
              ?>


           <div>
                <h6 class="text-muted">Appointments</h6>
                <h4><?php echo $rows['counting']; ?></h4>
              </div>
              <div class="icon bg-primary text-white rounded-circle p-3">
                <i class="bi bi-calendar-check fs-4"></i>
              </div>
            </div>
            <a href="view_appointment.php" class="text-decoration-none text-primary text-end pe-3 pb-2">View</a>
          </div>
        </div>
       <?php

            }

          }

        ?>
      

    <!-- Card 2: Services -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">

         <?php 

          $sqlcount = "select count(*) as count from service";

          $countres = $db->select($sqlcount);

          if($countres){

            while($rows = mysqli_fetch_assoc($countres)){
              ?>
                
                <div>
                  <h6 class="text-muted">Services</h6>
                    <h4><?php echo $rows['count']; ?></h4>

                </div>
                <div class="icon bg-success text-white rounded-circle p-3">
                  <i class="bi bi-gear fs-4"></i>
                </div>
              </div>
              <a href="manage_service.php" class="text-decoration-none text-success text-end pe-3 pb-2">Manage</a>
            </div>
          </div>
              <?php

            }

          }

        ?>
         

    <!-- Card 3: Blogs -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">

         <?php 

          $sqlcount = "select count(*) as count2 from blog";

          $countres = $db->select($sqlcount);

          if($countres){

            while($rows = mysqli_fetch_assoc($countres)){
              ?>
          
              <div>
                <h6 class="text-muted">Blogs</h6>
               <h4><?php echo $rows['count2']; ?></h4>

              </div>
              <div class="icon bg-warning text-white rounded-circle p-3">
                <i class="bi bi-journal-text fs-4"></i>
              </div>
            </div>
            <a href="manage_blog.php" class="text-decoration-none text-warning text-end pe-3 pb-2">View</a>
          </div>
        </div>
              <?php

            }

          }

        ?>
         

    <!-- Card 4: Messages -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">

         <?php 

          $sqlcount = "select count(*) as count3 from message";

          $countres = $db->select($sqlcount);

          if($countres){

            while($rows = mysqli_fetch_assoc($countres)){
              ?>

         
              <div>
                <h6 class="text-muted">Messages</h6>
                <h4><?php echo $rows['count3']; ?></h4>

              </div>
              <div class="icon bg-danger text-white rounded-circle p-3">
                <i class="bi bi-envelope fs-4"></i>
              </div>
            </div>
            <a href="message.php" class="text-decoration-none text-danger text-end pe-3 pb-2">Inbox</a>
          </div>
        </div>
      <?php

            }

          }

        ?>





    <!-- Card 5: reviews -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">

         <?php 

          $sqlcount = "select count(*) as count4 from review";

          $countres = $db->select($sqlcount);

          if($countres){

            while($rows = mysqli_fetch_assoc($countres)){
              ?>

         
              <div>
                <h6 class="text-muted">Reviews</h6>
                <h4><?php echo $rows['count4']; ?></h4>

              </div>
              <div class="icon bg-danger text-white rounded-circle p-3">
                 <i class="fas fa-star text-warning fs-4"></i>
              </div>
            </div>
            <a href="review.php" class="text-decoration-none text-danger text-end pe-3 pb-2">See</a>
          </div>
        </div>
      <?php

            }

          }

        ?>


   <!-- Card 6: visitors -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
           <div>
                <h6 class="text-muted">visitors</h6>

              <?php
              $visitsql ="select count(*) as total from visitor";
              $result = $db->select($visitsql);
              if($result){
                  $total = $result->fetch_assoc()['total'];

              }

                  $today = date("Y-m-d");
                  $srlvisit = "SELECT COUNT(*) as today FROM visitor WHERE visit_date = '$today'";
                  $result = $db->select($srlvisit);
                  $todayCount = $result->fetch_assoc()['today'];
                  ?>

                  <p>📅 Total Visits: <strong><?php echo $total; ?></strong></p>
                  <p>🕒 Today's Visits: <strong><?php echo $todayCount; ?></strong></p>

                            </div>
              <div class="icon bg-danger text-white rounded-circle p-3">
               <i class="fas fa-user-check fs-4"></i>

              </div>
            </div>
          </div>
        </div>
    <!-- Add more cards below as needed -->

  </div>
</div>

<?php include('footer.php'); ?>
