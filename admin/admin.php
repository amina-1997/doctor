<?php  include('header.php'); 
    $db= new Database();

    if(isset($_GET['delid'])){

        $did = $_GET['delid'];

        $delsql = "delete from admin where id = '$did'";

        $delres= $db->delete($delsql);

        if($delres){
             echo"<script>
            alert('Deleted successfully');
            window.location.href= 'admin.php';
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
        <h4>Manage Admin Information</h4>
        <a href="add_admin.php" class="btn btn-info">+ Add New Admin</a>
      </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php

                $adminsql = "select * from admin";
                $adminres = $db->select($adminsql);
                if($adminres){
                    while($row =mysqli_fetch_assoc($adminres)){
                        ?>
                <tr>
                    <td><?php echo $row ['id'] ?> </td>
                    <td><?php echo $row ['name']?><td>
                    <td><?php echo $row ['email'] ?> </td>
                    <td><?php echo $row ['phone'] ?> </td>
                    <td><?php echo $row ['address'] ?> </td>
                    <td>
                        <a href="admin.php?delid=<?php echo $row ['id'] ?>" onclick="return confirm('Are you sure you want to delete?')" class="btn btn-danger text-light">Delete</a>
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
