<?php  include('header.php'); 

 if(isset($_GET['dellid'])){

        $del = $_GET['dellid'];

        $delsql = "delete from appointment where id = '$del'";

        $delres= $db->delete($delsql);

        if($delres){
             echo"<script>
            alert('Deleted successfully');
            window.location.href= 'view_appointment.php';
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
                <h4>Appointment</h4>
            </div>
            
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">

        
                <?php
                $sql_app="select * from appointment";
                $res_app=$db->select($sql_app);
                if($res_app=='0'){
                    echo" 
                        <div class='text-center mt-5'>
                            <i class='fas fa-calendar-times fa-3x text-muted'></i>
                            <h2 class='text-danger mt-3'>No Appointments Yet</h2>
                            <p class='text-muted'>You haven't received any appointment requests.</p>
                        </div>

                        ";

                     }else{
                    ?>

            <tr>
                <th>Id:</th>
                <th>Name:</th>
                <th>Email:</th>
                <th>Phone:</th>
                <th>Date of Birth</th>
                <th>Sent on:</th>
                <th>Message</th>
                <th>Action</th>
            </tr>

            
          <?php

                $appointment = "select * from appointment";
                $apntres = $db->select($appointment);
                if($apntres){
                    while($row =mysqli_fetch_assoc($apntres)){
                        ?>
                <tr>
                    <td><?php echo $row ['id'] ?> </td>
                    <td><?php echo $row ['name']?><td>
                    <td><?php echo $row ['email'] ?> </td>
                    <td><?php echo $row ['phone'] ?> </td>
                    <td><?php echo $row ['birth'] ?> </td>
                    <td><?php echo $row ['date'] ?> </td>
                    <td><?php echo $row ['message'] ?> </td>
                    <td>
                        <a href="view_appointment.php?dellid=<?php echo $row ['id'] ?>" onclick="return confirm('Are you sure you want to delete?')" class="btn btn-danger text-light">Delete</a>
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
