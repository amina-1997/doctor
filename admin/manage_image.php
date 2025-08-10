<?php  include('header.php'); 


    if(isset($_GET['imgid'])){

  $imgid= $_GET['imgid'];

  $psql ="select photo from photo where id = '$imgid'";

  $plres= $db->select($psql);

if($plres){
    while($rows = mysqli_fetch_assoc($plres)){
        $photo = $rows['photo'];
        unlink($photo);
    }
}

  $delsql = "delete from photo where id ='$imgid'";

  $resdel = $db->delete($delsql);

  if($resdel){
     echo"<script>
            alert('Deleted successfully');
            window.location.href='manage_image.php';
        </script>";
        }else{
             echo"<script>
            alert('Process failed!');
        </script>";
        
  }
}
?>

<div class="card mt-3">
    <div class="card-header">
    <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Manage Image</h4>
            <a href="add_Image.php" class="btn btn-info">+ Add New Image</a>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Image Id</th>
                <th>Image</th>
                <th>Posted On</th>
                <th>Action</th>
            </tr>

            <?php

        $photo = "select * from photo";

        $photores = $db->select($photo);

        if($photores){
          while($photorow = mysqli_fetch_assoc($photores)){

            ?>


            <tr>
              <td><?php  echo $photorow['id'] ; ?></td>
            <td><img src="<?php echo $photorow['photo']; ?>" width="100px" alt=""></td>
              <td><?php  echo $photorow['date'] ; ?></td>


              <td>
                <a href="manage_image.php?imgid=<?php echo $photorow['id'] ; ?>" onclick= "return confirm
                ('Are you sure you want to delete?')" class="btn btn-sm btn-danger mb-2">Delete</a>
              </td>
            </tr>



            <?php


          }
        }
    ?>

        </table>
    </div>
</div>
<?php  include('footer.php'); ?>
