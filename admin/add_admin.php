<?php  include('header.php');
    $db = new Database();

    if(isset($_POST['submit'])){

        $name = $_POST ['name'];
        $email = $_POST ['email'];
        $phone = $_POST ['phone'];
        $address = $_POST ['address'];
        $password = $_POST ['password'];

        if(empty($name) || empty($email) ||empty($phone) ||empty($address) ||empty($password)){
             echo"<script>
            alert('Every field must be fullfilled');
            </script>";
        }else{
            $adminsql = "insert into admin (name, email, phone, address, password) values ('$name', '$email',
            '$phone', '$address', '$password')";

            $adminres = $db->insert($adminsql);
            if($adminres){
                 echo"<script>
            alert('New Admin added sccessfully');
            window.location.href='admin.php';
        </script>";
            }else{
                 echo"<script>
            alert('Process failed! Try again');
        </script>";
            }
        }
    }

?>

<div class="col-sm-9">
  <h4>Add Admin</h4>

     <form action="" method="post" enctype="multipart/form-data" class="mt-3">
        <div class="mb-3">
            <label for="exampleInputname" class="form-label">Admin Name:</label>
            <input type="text"  name="name" class="form-control" id="exampleInputname" placeholder="Enter admin name">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Admin Email:</label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Enter admin email">
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Admin phone:</label>
            <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter admin Phone">
        </div>

        <div class="mb-3">
            <label for="add" class="form-label">Admin Address:</label>
            <input type="text" class="form-control"  name="address" id="add" placeholder="Enter admin address">
        </div>

        <div class="mb-3">
            <label for="pass" class="form-label">Admin password:</label>
            <input type="text" class="form-control" name="password"  id="pass" placeholder="Enter admin password">
        </div>

        <button type="submit"  name="submit" class="btn btn-dark px-5 w-100">Add Admin</button>
       
    </form>    
</div>
<?php  include('footer.php'); ?>
