<?php include('header.php'); 

  if(isset($_GET['bid'])){
    $bid = $_GET['bid'];

  }
  if(isset($_POST['submit'])){

    $ntitle = $_POST['news1'];
    $description = $_POST['des'];

        
    $permitted= array('jpg', 'png', 'jpeg');

    $photo_name = $_FILES['image']['name'];
    $photo_size = $_FILES['image']['size'];
    $photo_tmp = $_FILES['image']['tmp_name'];

    $div = explode('.', $photo_name);
    $file_extension = strtolower(end($div));

    $unique_name = substr(md5(time()), 0, 10) . '.' . $file_extension;
    $upload_photo ="upload/blog/" . $unique_name;

    
    if(empty($ntitle) || empty($description)){
        echo"<script>
            alert('Enery field must be fullfilled!');
        </script>";
    }else{
      if(empty($photo_name)){

        $upsql = "update blog set title = '$ntitle', description = '$description' where id= '$bid'";

        $upres = $db->update($upsql);

        if($upres){

            echo"<script>
                alert('Blog update successfully');
                    window.location.href='manage_blog.php';
            </script>";
        }else{

            echo"<script>
                alert('process failed');
            </script>";
        }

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
            //new photo upload old photo deleted

            $ures = "select photo from  blog where id ='$bid'";
            $ures = $db->select($ures);
            if($ures){
              while($row = mysqli_fetch_assoc($ures)){

                $photo = $row['photo'];

                unlink($photo);
              }
            }

            move_uploaded_file($photo_tmp,  $upload_photo);

               $updsql = "update blog set title = '$ntitle', description = '$description', photo ='$upload_photo' where id= '$bid'";

            $updres = $db->update($updsql);

            if($updres){

                echo"<script>
                    alert('Blog update successfully');
                        window.location.href='manage_blog.php';
                </script>";
            }else{

                echo"<script>
                    alert('process failed');
                </script>";
            }
        }
      }

    }
  }

?>

<div class="col-sm-9 w-100">
    <h3>Edit blog</h3>
        
<?php
    $bsql = "select * from blog where id = '$bid'";

    $blogres = $db->select($bsql);

    if($blogres){

      while($rows = mysqli_fetch_assoc($blogres)){
        ?>

                        
            <form action="" method="post" enctype="multipart/form-data" class="mt-3">
              <div class="mb-3">
                <label for="news1" class="form-label"><b>Blog Title:</b></label>
                <textarea name="news1" id="news1" class="form-control w-100"><?php echo $rows['title']; ?></textarea>
              </div>

              <div class="mb-3">
                <label for="des" class="form-label"><b>Blog Description:</b></label>
                <textarea name="des" id="des" rows="10" class="form-control w-100"><?php echo $rows['description'];?>
                </textarea>
              </div>

              <div class="mb-3">
                <label for="des" class="form-label"><b>Blog Image:</b></label>
                <input type="file" class="form-control" name="image">
              </div>
              <img src="<?php echo $rows['photo']; ?>" width="150px" alt="">

              <div>
                  <input type="submit" class="btn btn-dark mt-3 PX-3" name="submit" value="U P D A T E">
              </div>
            </form>    


        <?php

      }
    }
?>

</div>

<?php include('footer.php'); ?>
