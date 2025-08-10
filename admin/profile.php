<?php  
    
    include('header.php'); 
    $db= new Database();

    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $address = $_POST['add'];

        if(empty($name) || empty($phone) || empty($address)){
            echo"<script>
            alert('Every field must be fullfilled');
        </script>";

        }else{
            $updatesql = "update admin set name='$name', phone='$phone', address='$address' where id='$aid' ";

            $updateres= $db->update($updatesql);
            if($updateres){
                echo"<script>
                alert('updated successfully!');
            </script>";
            }else{
                echo"<script>
                alert('porcess failed');
            </script>";
            }
        }
    }
?>

<div class="col-md-9">
    <h4 id="pro1">Edit Your Profile Information</h4>
     <form action="" method="post" enctype="multipart/form-data">

     <?php

        $sql = "select * from admin where id = '$aid'";

        $result = $db->select($sql);

        if($result){
            while($row= mysqli_fetch_assoc($result)){
                ?>
                                
                <div class="mb-3">
                        <label for="exampleInputname" class="form-label">Your Name:</label>
                        <input type="text" name="name"  class="form-control" id="exampleInputname" value="<?php echo $row['name']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address:</label>
                        <input type="email" name="email"  class="form-control" id="exampleInputEmail1" value="<?php echo $row['email']; ?>"
                        readonly>
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputphone" class="form-label">Phone:</label>
                        <input type="text" name="phone" class="form-control" id="exampleInputphone" value="<?php echo $row['phone']; ?>">
                    </div>

                    <div class="mb-3">
                        <label for="add" class="form-label">Address:</label>
                        <input type="text" name="add" class="form-control" id="add" value="<?php echo $row['address']; ?>">
                    </div>

                <?php
            }
        }
     ?>


            
         <button type="submit"  name="submit" class="btn btn-light px-5">Update</button>

     </form>

</div>
<?php  include('footer.php'); ?>