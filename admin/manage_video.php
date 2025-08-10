<?php  include('header.php'); 

if(isset($_GET['vdid'])){

    $vid = $_GET['vdid'];

    $vdel = "delete from video where id = '$vid'";

    $vres = $db->delete($vdel);

    if($vres){
          echo"<script>
            alert('Deleted successfully');
            window.location.href= 'manage_video.php';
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
            <h4>Manage Video</h4>
            <a href="add_video.php" class="btn btn-info">+ Add New video</a>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Video Id</th>
                <th>Video TItle</th>
                <th>Embed_code</th>
                <th>Action</th>
            </tr>
        <?php

            $mngvideo = "select * from video";

            $videores = $db->select($mngvideo);

            if($videores){
                while($row = mysqli_fetch_assoc($videores)){
                    ?>

                     <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['embed_code']; ?></td>
                        <td>
                            <a href="manage_video.php?vdid=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure to delete this video?');" class="btn btn-danger text-light">Delete</a>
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
