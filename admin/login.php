<?php 
    include('../config/database.php');
    $db = new Database();

    $message="";

    if(isset($_POST['submit'])){

        $email = $_POST['email'];
        $password = $_POST['password'];

        if(empty($email) || empty($password)){
            $message= "Email & password both must be fullfilled";
        }else{
            $sql = "select * from admin where email ='$email' and password ='$password'";
            $result = $db->select($sql);

            if($result){
                while($row = mysqli_fetch_assoc($result)){

                    session_start();
                    $_SESSION['name'] = "admin";
                    $_SESSION['id'] = $row['id'];
                    
                    header("location:index.php");
                }

            }else{
                $message = "Login failed";
            }
        }
    }
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <style>
        .adminlogin{
            background-image: url('../img/login.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            height:100vh;
        }

        form{
            background-color: rgba(0, 0, 0, 0.4);
            padding:60px;
            border: 1px solid rgb(234, 237, 236);
            border-radius: 20px;
        }
    </style>
</head>
<body class="adminlogin">

    <?php

        if(empty($message)){

        }else{
            echo"<script>
                alert('$message');
            </script>";
        }
    ?>

    <br><br><br>
    <form  method="post" action=""  class="w-50 m-auto mt-5">
    <h4 class="text-center mb-5"><b style="color:white;">ADMIN LOGIN</b></h4>

    <div class="mb-3">
            <input type="email" class="form-control" name="email" placeholder="Enter Your Email">
        </div>

        <div class="mb-3">
            <input type="password" class="form-control" name="password" placeholder="Enter Your Password">
        </div>
        <button type="submit" name="submit" class="btn btn-light px-5">LOGIN</button>

    </form>
</body>
</html>