<?php include('header.php'); 


if(isset($_POST['submit'])){

  $title1 = $_POST['title1'];
  $des1 = $_POST['des1'];

  $title2 = $_POST['title2'];
  $des2 = $_POST['des2'];

  $title3 = $_POST['title3'];
  $des3 = $_POST['des3'];

  $permitted = array('jpg', 'png', 'jpeg');

  // ----------------- Image 1 -----------------
  $image1_name = $_FILES['image1']['name'];
  $image1_size = $_FILES['image1']['size'];
  $image1_tmp = $_FILES['image1']['tmp_name'];

  $div1 = explode('.', $image1_name);
  $ext1 = strtolower(end($div1));
  $unique1 = substr(md5(time()), 0, 10) . '_1.' . $ext1;
  $upload1 = "upload/slider/". $unique1;

  // ----------------- Image 2 -----------------
  $image2_name = $_FILES['image2']['name'];
  $image2_size = $_FILES['image2']['size'];
  $image2_tmp = $_FILES['image2']['tmp_name'];

  $div2 = explode('.', $image2_name);
  $ext2 = strtolower(end($div2));
  $unique2 = substr(md5(time()+1), 0, 10) . '_2.' . $ext2;
  $upload2 = "upload/slider/". $unique2;

  // ----------------- Image 3 -----------------
  $image3_name = $_FILES['image3']['name'];
  $image3_size = $_FILES['image3']['size'];
  $image3_tmp = $_FILES['image3']['tmp_name'];

  $div3 = explode('.', $image3_name);
  $ext3 = strtolower(end($div3));
  $unique3 = substr(md5(time()+2), 0, 10) . '_3.' . $ext3;
  $upload3 = "upload/slider/". $unique3;

  // ------------ Validation ----------
  if(empty($title1) || empty($des1) || empty($image1_name) || 
     empty($title2) || empty($des2) || empty($image2_name) || 
     empty($title3) || empty($des3) || empty($image3_name)) {

    echo "<script>alert('Every field must be fullfilled!');</script>";

  } elseif ($image1_size > 1048576 || $image2_size > 1048576 || $image3_size > 1048576) {
    echo "<script>alert('Each image must be less than 1MB!');</script>";

  } elseif (!in_array($ext1, $permitted) || !in_array($ext2, $permitted) || !in_array($ext3, $permitted)) {
    echo "<script>alert('Only jpg, jpeg, png formats are allowed!');</script>";

  } else {
    // Upload all 3 images
    move_uploaded_file($image1_tmp, $upload1);
    move_uploaded_file($image2_tmp, $upload2);
    move_uploaded_file($image3_tmp, $upload3);

    // Example insert (you can customize table/fields)
    $sql = "INSERT INTO slider 
            (title1, des1, image1, title2, des2, image2, title3, des3, image3) 
            VALUES ('$title1', '$des1', '$upload1', '$title2', '$des2', '$upload2', '$title3', '$des3', '$upload3')";

    $res = $db->insert($sql);

    if ($res) {
      echo "<script>alert('Uploaded successfully!'); window.location.href='manage_slider.php';</script>";
    } else {
      echo "<script>alert('Upload failed. Try again.');</script>";
    }
  }
}
?>



<div class="col-sm-9">
  <h4>Add New Slider</h4>



  <form action="" method="post" enctype="multipart/form-data" class="mt-4">
    <div class="mb-3">
      <label for="title1" class="form-label">Slider Title-1:</label>
      <input type="text" name="title1" id="title1" class="form-control" placeholder="Enter slider title">
    </div>

    <div class="mb-3">
      <label for="des1" class="form-label">Slider Description-1:</label>
      <textarea name="des1" id="des1" rows="10" class="form-control w-100" placeholder="Enter slider description"></textarea>
  
      <script>
        CKEDITOR.replace('des1');
      </script>
    </div>

    <div class="mb-5">
      <label for="image1" class="form-label">Upload Image-1:</label>
      <input type="file" name="image1" id="image1" class="form-control">
    </div>

    <div class="mb-3">
      <label for="title2" class="form-label">Slider Title-2:</label>
      <input type="text" name="title2" id="title2" class="form-control" placeholder="Enter slider title">
    </div>

    <div class="mb-3">
      <label for="des2" class="form-label">Slider Description-2:</label>
      <textarea name="des2" id="des2" rows="10" class="form-control w-100" placeholder="Enter slider description"></textarea>

      <script>
        CKEDITOR.replace('des2');
      </script>
    </div>

    <div class="mb-5">
      <label for="image2" class="form-label">Upload Image-2:</label>
      <input type="file" name="image2" id="image2" class="form-control">
    </div>

    <div class="mb-3">
      <label for="title3" class="form-label">Slider Title-3:</label>
      <input type="text" name="title3" id="title3" class="form-control" placeholder="Enter slider title">
    </div>

    <div class="mb-3">
      <label for="des3" class="form-label">Slider Description-3:</label>
      <textarea name="des3" id="des3" rows="10" class="form-control w-100" placeholder="Enter slider description"></textarea>

      <script>
        CKEDITOR.replace('des3');
      </script>

    </div>

    <div class="mb-3">
      <label for="image3" class="form-label">Upload Image-3:</label>
      <input type="file" name="image3" id="image3" class="form-control">
    </div>

    <button type="submit" name="submit" class="btn btn-dark px-5">Add Slider</button>
  </form>    
</div>

<?php include('footer.php'); ?>
