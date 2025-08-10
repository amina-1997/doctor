<?php  include('header.php'); 
    $db= new Database();

    if(isset($_POST['submit'])){
        $oldpass = $_POST['oldpass'];
        $newpass = $_POST['newpass'];
        $conpass = $_POST['conpass'];

        if(empty($oldpass) || empty($newpass) || empty($conpass)){
            echo"<script>
            alert('Every field must be fullfilled');
        </script>";
        }else{

            $sql = "select * from admin where id = '$aid'";
            $result = $db->select($sql);
            if($result){
                while($row = mysqli_fetch_assoc($result)){
                    if($row['password']==$oldpass){
                        
                        if($newpass == $conpass){

                            $updatesql = "update admin set password = '$conpass' where id = '$aid'";
                            $upresult = $db->update($updatesql);
                            if($upresult){
                                echo"<script>
                                alert('password changed successfully');
                                 window.location.href='login.php';
                                
                            </script>";
                            }
                        }else{
                                echo"<script>
                        alert('Type new password correctly, process failed!');
                    </script>";
                        }
                    }else{
                        echo"<script>
                    alert('Old password is wrong');
                </script>";
                    }
                }
            }
        }
    }




?>

<div class="col-md-9">

    <form action="" method="post">
    <div class="mb-3">
            <label for="oldpass" class="form-label">Old Password</label>
            <input type="password" class="form-control" name="oldpass" id="oldpass" placeholder="enter your old password">
        </div>

        <div class="mb-3">
            <label for="newpass" class="form-label">New Password</label>
            <input type="password" class="form-control" name="newpass" id="newpass" placeholder="enter your new password">
        </div>

        <div class="mb-3">
            <label for="conpass" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" name="conpass" id="conpass" placeholder="confirm password">
        </div>

        <button type="submit" name="submit" class="btn btn-light px-5 mt-3">Change Password</button>

    </form>
</div>
<?php  include('footer.php'); ?>
