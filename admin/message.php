<?php include('header.php'); ?>

<?php
$db = new Database();

$updateSeen = "UPDATE message SET seen = 1 WHERE seen = 0";
$db->update($updateSeen);

if(isset($_GET['mdelid'])){
    $delid = $_GET['mdelid'];
    $msgsql = "DELETE FROM message WHERE id ='$delid'";
    $msgres = $db->delete($msgsql);

    if($msgres){
        echo"<script>
            alert('Deleted successfully');
            window.location.href= 'message.php';
        </script>";
    } else {
        echo"<script>alert('Process failed!');</script>";
    }
}
?>

<div class="card mt-3">
  <div class="card-header">
    <h4>Message</h4>
  </div>

  <div class="card-body">
    <table class="table table-bordered">

     <?php
           $sql_msg="select * from message";
                $res_msg=$db->select($sql_msg);
                if($res_msg=='0'){
                    echo" 
                        <div class='text-center mt-5'>
                            <i class='fas fa-calendar-times fa-3x text-muted'></i>
                            <h2 class='text-danger mt-3'>No Message Yet</h2>
                            <p class='text-muted'>You haven't received any appointment requests.</p>
                        </div>

                        ";

                     }else{
                      ?>
      <tr>
        <th>Id:</th>
        <th>Name:</th>
        <th>Email:</th>
        <th>Website:</th>
        <th>Message:</th>
        <th>Sent on:</th>
        <th>Action</th>
      </tr>

      <?php
      $msgsql = "SELECT * FROM message ORDER BY date DESC";
      $msgres = $db->select($msgsql);

      if($msgres){
          while($row = mysqli_fetch_assoc($msgres)){
              ?>
              <tr>
                  <td><?php echo $row['id']; ?></td>
                  <td><?php echo $row['name']; ?></td>
                  <td><?php echo $row['email']; ?></td>
                  <td><?php echo $row['website']; ?></td>
                  <td><?php echo $row['message']; ?></td>
                  <td><?php echo $row['date']; ?></td>
                  <td>
                      <a href="message.php?mdelid=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete?')" class="btn btn-danger text-light">Delete</a>
                  </td>
              </tr>
              <?php
          }}
        }
   
      ?>
    </table>
  </div>
</div>

<?php include('footer.php'); ?>
