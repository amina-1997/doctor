<?php  include('header.php'); ?>

<div class="col-md-9">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 id="pro1">Add New Image</h4>
            <a href="manage_image.php" class="btn btn-info">View All Images</a>
        </div>
        </div>

        <div class="card-body">

        <?php

     if(isset($_POST['submit'])){

                
        date_default_timezone_set('Asia/Dhaka');

        $date = date('d M, Y');

        $permitted= array('jpg', 'png', 'jpeg');

        $photo_name = $_FILES['img']['name'];
        $photo_size = $_FILES['img']['size'];
        $photo_tmp = $_FILES['img']['tmp_name'];

        $div = explode('.', $photo_name);
        $file_extension = strtolower(end($div));

        $unique_name = substr(md5(time()), 0, 10) . '.' . $file_extension;
        $upload_photo ="upload/image/" . $unique_name;

        if(empty($photo_name)){
            echo"<script>
                alert('Enery field must be fullfilled!');
            </script>";
        }else{

        if($photo_size > 1048576){
            echo"<script>
                alert('Photo size must be less then 1 MB');
            </script>";

        }elseif(in_array($file_extension, $permitted) == false){

            echo"<script>
                alert('You can only upload jpg, jpeg, and png format image !! );
            </script>";
        }else{

            move_uploaded_file($photo_tmp, $upload_photo);

            $blogsql = "insert into photo (photo, date) values ('$upload_photo', '$date')";
        
            $blogres = $db->insert($blogsql);

            if($blogres){

                    echo"<script>
                    alert('image added successfully');
                        window.location.href='manage_image.php';

                </script>";
            }else{
                echo"<script>
                    alert('Process failed! try again');
                </script>";
            }
        
            }
              }
     }
        ?>
            <form action="" method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <input type="file" name="img"  class="form-control" id="image">
            </div>

            <div class="mb-3">
                <input type="submit" name="submit"  class="form-control w-50 fw-bold btn btn-info" value="UPLOAD">
            </div>
            </form>

            </div>
    </div>
    
</div>
<?php  include('footer.php'); ?>