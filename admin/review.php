<?php  include('header.php'); 

$db = new Database();
$updateSeen = "UPDATE review SET seen = 1 WHERE seen = 0";
$db->update($updateSeen);

if(isset($_GET['rid'])){

    $rid = $_GET['rid'];

    $resql = "delete from review where id ='$rid'";

    $reres = $db->delete($resql);

    if($reres){
        echo"<script>
            alert('Deleted successfully');
            window.location.href= 'review.php';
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
        <div class="row">
            <div class="col-md-6">
                <h4>Reviews</h4>
            </div>
            
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">

        <?php
                $sql_rev="select * from review";
                $res_rev=$db->select($sql_rev);
                if($res_rev=='0'){
                    echo" 
                        <div class='text-center mt-5'>
                            <i class='fas fa-calendar-times fa-3x text-muted'></i>
                            <h2 class='text-danger mt-3'>No Review Yet</h2>
                            <p class='text-muted'>You haven't received any appointment requests.</p>
                        </div>

                        ";

                     }else{
                    ?>
            <tr>
                <th>Id:</th>
                <th>Name:</th>
                <th>Review:</th>
                <th>Action</th>
            </tr>


            <?php

            $rsql = "select * from review  order by id desc";

            $rres = $db->select($rsql);

                if($rres){
                    while($row = mysqli_fetch_assoc($rres)){
                    ?>
                     <tr>

                        <td><?php echo $row['id'];?></td>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['review'];?></td>
                        <td>
                            <a href="review.php?rid=<?php echo $row['id'];?>" onclick= "return confirm('Are you sure you want to Delete?')"class="btn btn-danger text-light">Delete</a>
                        </td>
                  </tr>


                    <?php
                }
            }
        }
            ?>
                


        </table>
    </div>
</div>
<?php  include('footer.php'); ?>
