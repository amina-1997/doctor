<?php include('header.php'); 

  if(isset($_POST['submit'])){

    $ntitle = $_POST['news1'];
    $description = $_POST['des'];

    date_default_timezone_set('Asia/Dhaka');

    $date = date('d M, Y');

    $permitted= array('jpg', 'png', 'jpeg');

    $photo_name = $_FILES['image']['name'];
    $photo_size = $_FILES['image']['size'];
    $photo_tmp = $_FILES['image']['tmp_name'];

    $div = explode('.', $photo_name);
    $file_extension = strtolower(end($div));

    $unique_name = substr(md5(time()), 0, 10) . '.' . $file_extension;
    $upload_photo ="upload/blog/" . $unique_name;

    if(empty($ntitle) || empty($description) || empty($photo_name)){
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

        $blogsql = "insert into blog (title, description, photo, date) values ('$ntitle', '$description', '$upload_photo', '$date')";
      
          $blogres = $db->insert($blogsql);

          if($blogres){

                echo"<script>
                alert('Blog added successfully');
                    window.location.href='manage_blog.php';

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

<div class="col-sm-9 w-100">
<div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Add new post</h4>
        <a href="manage_blog.php" class="btn btn-info">See all post</a>
      </div>
        
  <form action="" method="post" enctype="multipart/form-data" class="mt-3">
    <div class="mb-3">
      <label for="news1" class="form-label"><b>Blog Title:</b></label>
      <textarea name="news1" id="news1" class="form-control w-100" placeholder="Enter Headline"></textarea>
    </div>

    <div class="mb-3">
      <label for="des" class="form-label"><b>Blog Description:</b></label>
      <textarea name="des" id="des" rows="10" class="form-control w-100" placeholder="Enter description"></textarea>
    
      <script>
        CKEDITOR.replace('des');
      </script>
    </div>

    <div class="mb-3">
      <label for="des" class="form-label"><b>Blog Image:</b></label>
      <input type="file" class="form-control" name="image">
    </div>

    <button type="submit" name="submit" class="btn btn-dark px-5 w-100">Add Blog</button>
  </form>    
</div>

<?php include('footer.php'); ?>
