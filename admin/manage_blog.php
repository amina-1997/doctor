<?php include('header.php'); 
 
 if(isset($_GET['blogid'])){

 $blogid = $_GET['blogid'];

 $bsql ="select photo from blog where id = '$blogid'";

  $bres= $db->select($bsql);

if($bres){
    while($rows = mysqli_fetch_assoc($bres)){
        $photo = $rows['photo'];
        unlink($photo);
    }
}

  $delsql = "delete from blog where id ='$blogid'";

  $resdel = $db->delete($delsql);

  if($resdel){
     echo"<script>
            alert('Deleted successfully');
            window.location.href='manage_blog.php';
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
        <h4>Manage Post</h4>
        <a href="add_blog.php" class="btn btn-info">+ Add New post</a>
      </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>News Id</th>
                <th>TItle</th>
                <th>Image</th>
                <th>Posted On</th>
                <th>Action</th>
            </tr>


            <?php

            $blog = "select * from blog order by id desc";

            $bres= $db->select($blog);

            if($bres){
                while($row = mysqli_fetch_assoc($bres)){
                    ?>

                        <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><img src="<?php echo $row['photo']; ?>" width="100px" alt=""></td>
                        <td><?php echo $row['date']; ?></td>
                        <td>
                            <a href="#magic<?php echo $row['id']; ?>" class="fancybox btn btn-success text-light mb-2">View</a>
                            <a href="edit_blog.php?bid=<?php echo $row['id']; ?>" class="btn btn-warning text-light mb-2">Edit</a>
                            <a href="manage_blog.php?blogid=<?php echo $row['id']; ?>" onclick= "return confirm
                ('Are you sure you want to delete?')" class="btn btn-danger text-light">Delete</a>
                        </td>
                    </tr>


                        
           <div id="magic<?php echo $row['id']; ?>" style="display:none; width:600px;">
            <h3><?php echo $row['title']; ?></h3>
            <h5><?php echo $row['date']; ?></h5>
            <img src="<?php echo $row['photo']; ?>" alt="" width="400px">
            <p><?php echo $row['description']; ?>

            </p>

           </div>

                    <?php
                }
            }

            ?>
        



        </table>
    </div>
</div>
<?php  include('footer.php'); ?>
