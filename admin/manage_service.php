<?php include('header.php'); 

$db = new Database();



if(isset($_GET['deleteid'])){

  $iddel= $_GET['deleteid'];

  $delsql = "delete from service where id ='$iddel'";

  $resdel = $db->delete($delsql);

  if($resdel){
     echo"<script>
            alert('Deleted successfully');
            window.location.href= 'manage_service.php';
        </script>";
        }else{
             echo"<script>
            alert('Process failed!');
        </script>";
        
  }
}


?>

<div class="col-sm-12">
  <div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Manage Services</h4>
        <a href="add_service.php" class="btn btn-info">+ Add New Service</a>
    </div>
    </div>

    <div class="card-body">
                
  <table class="table table-bordered table-striped">
    <thead class="table-dark">

      <tr>
        <th>#</th>
        <th>Icon</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <!-- Example row (replace with dynamic data from DB) -->
       
    <?php

        $service = "select * from service";

        $serres = $db->select($service);

        if($serres){
          while($servicerow = mysqli_fetch_assoc($serres)){

            ?>


            <tr>
              <td><?php  echo $servicerow['id'] ; ?></td>
              <td><?php  echo $servicerow['icon'] ; ?></td>
              <td><?php  echo $servicerow['title'] ; ?></td>
              <td><?php  echo $servicerow['description'] ; ?></td>
              <td>
                <a href="edit_service.php?id= <?php  echo $servicerow['id'] ; ?>" class="btn btn-sm btn-success mb-2">Edit</a>
                <a href="manage_service.php?deleteid=<?php echo $servicerow['id'] ; ?>" onclick= "return confirm
                ('Are you sure you want to delete?')" class="btn btn-sm btn-danger mb-2">Delete</a>
              </td>
            </tr>



            <?php


          }
        }
    ?>
        </td>
     
    </tbody>
  </table>

    </div>
  </div>

</div>

<?php include('footer.php'); ?>
