<?php include('header.php'); ?>
<?php
$db = new Database();

if (!isset($_GET['id'])) {
  echo "<script>window.location.href='manage_slider.php';</script>";
  exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title1 = $_POST['title1'];
  $des1 = $_POST['des1'];
  $title2 = $_POST['title2'];
  $des2 = $_POST['des2'];
  $title3 = $_POST['title3'];
  $des3 = $_POST['des3'];

  $old1 = $_POST['old1'];
  $old2 = $_POST['old2'];
  $old3 = $_POST['old3'];

  $upload1 = $old1;
  $upload2 = $old2;
  $upload3 = $old3;

  $permitted = array('jpg', 'jpeg', 'png');

  if (!empty($_FILES['image1']['name'])) {
  $ext1 = strtolower(pathinfo($_FILES['image1']['name'], PATHINFO_EXTENSION));
  if (in_array($ext1, $permitted)) {
    if (file_exists($old1)) {
      unlink($old1); 
    }

    $upload1 = "upload/slider/" . uniqid() . '_1.' . $ext1;
    move_uploaded_file($_FILES['image1']['tmp_name'], $upload1);
  }
}
if (!empty($_FILES['image2']['name'])) {
  $ext2 = strtolower(pathinfo($_FILES['image2']['name'], PATHINFO_EXTENSION));
  if (in_array($ext2, $permitted)) {
    if (file_exists($old2)) {
      unlink($old2);
    }
    $upload2 = "upload/slider/" . uniqid() . '_2.' . $ext2;
    move_uploaded_file($_FILES['image2']['tmp_name'], $upload2);
  }
}

if (!empty($_FILES['image3']['name'])) {
  $ext3 = strtolower(pathinfo($_FILES['image3']['name'], PATHINFO_EXTENSION));
  if (in_array($ext3, $permitted)) {
    if (file_exists($old3)) {
      unlink($old3);
    }
    $upload3 = "upload/slider/" . uniqid() . '_3.' . $ext3;
    move_uploaded_file($_FILES['image3']['tmp_name'], $upload3);
  }
}

  $sql = "UPDATE slider SET 
            title1 = '$title1',
            des1 = '$des1',
            image1 = '$upload1',
            title2 = '$title2',
            des2 = '$des2',
            image2 = '$upload2',
            title3 = '$title3',
            des3 = '$des3',
            image3 = '$upload3'
          WHERE id = '$id'";

  $res = $db->update($sql);
  if ($res) {
    echo "<script>alert('Slider Updated Successfully!'); window.location.href='manage_slider.php';</script>";
  } else {
    echo "<script>alert('Update Failed!');</script>";
  }
}

$slider = $db->select("SELECT * FROM slider WHERE id='$id'");
$data = mysqli_fetch_assoc($slider);
?>

<div class="col-sm-9">
  <h4>Edit Slider</h4>
  <form action="" method="post" enctype="multipart/form-data" class="mt-4">

    <!-- Slide 1 -->
    <div class="mb-3">
      <label>Title 1</label>
      <input type="text" name="title1" value="<?= $data['title1']; ?>" class="form-control">
    </div>
    <div class="mb-3">
      <label>Description 1</label>
      <textarea name="des1" class="form-control"><?= $data['des1']; ?></textarea>
      <script>CKEDITOR.replace('des1');</script>
    </div>
    <div class="mb-3">
      <label>Current Image 1</label><br>
      <img src="<?= $data['image1']; ?>" width="150">
      <input type="hidden" name="old1" value="<?= $data['image1']; ?>">
      <input type="file" name="image1" class="form-control mt-2">
    </div>

    <!-- Slide 2 -->
    <div class="mb-3">
      <label>Title 2</label>
      <input type="text" name="title2" value="<?= $data['title2']; ?>" class="form-control">
    </div>
    <div class="mb-3">
      <label>Description 2</label>
      <textarea name="des2" class="form-control"><?= $data['des2']; ?></textarea>
      <script>CKEDITOR.replace('des2');</script>
    </div>
    <div class="mb-3">
      <label>Current Image 2</label><br>
      <img src="<?= $data['image2']; ?>" width="150">
      <input type="hidden" name="old2" value="<?= $data['image2']; ?>">
      <input type="file" name="image2" class="form-control mt-2">
    </div>

    <!-- Slide 3 -->
    <div class="mb-3">
      <label>Title 3</label>
      <input type="text" name="title3" value="<?= $data['title3']; ?>" class="form-control">
    </div>
    <div class="mb-3">
      <label>Description 3</label>
      <textarea name="des3" class="form-control"><?= $data['des3']; ?></textarea>
      <script>CKEDITOR.replace('des3');</script>
    </div>
    <div class="mb-3">
      <label>Current Image 3</label><br>
      <img src="<?= $data['image3']; ?>" width="150">
      <input type="hidden" name="old3" value="<?= $data['image3']; ?>">
      <input type="file" name="image3" class="form-control mt-2">
    </div>

    <button type="submit" class="btn btn-warning">Update Slider</button>
  </form>
</div>

<?php include('footer.php'); ?>
