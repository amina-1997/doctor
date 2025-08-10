<?php include('header.php'); 

  if(isset($_GET['slideid'])){

    $slideid = $_GET['slideid'];

    $slide = "select image1, image2, image3 from slider where id= '$slideid'";
    $slideres = $db->select($slide);

    if($slideres){
      while($row = mysqli_fetch_assoc($slideres)){

   if (file_exists($row['image1'])) {
            unlink($row['image1']);
        }
        if (file_exists($row['image2'])) {
            unlink($row['image2']);
        }
        if (file_exists($row['image3'])) {
            unlink($row['image3']);
        }
    }

    }

    $slidedel = "delete from slider where id = '$slideid'";

    $slres = $db->delete($slidedel);

    if($slres){
        echo"<script>
            alert('Deleted successfully');
            window.location.href= 'manage_slider.php';
        </script>";
        }else{
             echo"<script>
            alert('Process failed!');
        </script>";
        
    }
  }


?>

<!-- ✅ Fancybox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

<div class="container-fluid mt-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Manage Sliders</h4>
        <a href="add_slider.php" class="btn btn-info">+ Add New Slider</a>
      </div>

      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th>Id</th>
                <th>Image1</th>
                <th>Title1</th>
                <th>Description1</th>

                <th>Image2</th>
                <th>Title2</th>
                <th>Description2</th>

                <th>Image3</th>
                <th>Title3</th>
                <th>Description3</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $slidersql = "SELECT * FROM slider";
              $sliderres = $db->select($slidersql);

              if ($sliderres) {
                while ($rows = mysqli_fetch_assoc($sliderres)) {
              ?>
                  <tr>
                    <td><?= $rows['id'] ?></td>

                    <td>
                      <a data-fancybox="slider<?= $rows['id'] ?>" href="<?= $rows['image1'] ?>">
                        <img src="<?= $rows['image1'] ?>" width="80" class="img-thumbnail rounded">
                      </a>
                    </td>
                    <td><?= $rows['title1'] ?></td>
                    <td class="text-truncate"><?= $rows['des1'] ?></td>

                    <td>
                      <a data-fancybox="slider<?= $rows['id'] ?>" href="<?= $rows['image2'] ?>">
                        <img src="<?= $rows['image2'] ?>" width="80" class="img-thumbnail rounded">
                      </a>
                    </td>
                    <td><?= $rows['title2'] ?></td>
                    <td class="text-truncate"><?= $rows['des2'] ?></td>

                    <td>
                      <a data-fancybox="slider<?= $rows['id'] ?>" href="<?= $rows['image3'] ?>">
                        <img src="<?= $rows['image3'] ?>" width="80" class="img-thumbnail rounded">
                      </a>
                    </td>
                    <td><?= $rows['title3'] ?></td>
                    <td class="text-truncate"><?= $rows['des3'] ?></td>

                    <td>
                      <div class="btn-group" role="group">
                        <a href="edit_slider.php?id=<?= $rows['id'] ?>" class="btn btn-sm btn-warning me-2">Edit</a>
                        <a href="manage_slider.php?slideid=<?= $rows['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this slider?');">Delete</a>
                      </div>
                    </td>
                  </tr>
              <?php
                }
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Fancybox JS -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

<!-- ✅ Custom Back Button Script -->
<script>
  Fancybox.bind("[data-fancybox]", {
    on: {
      reveal: (fancybox, slide) => {
        const backBtn = document.createElement("button");
        backBtn.textContent = "⬅ Back";
        backBtn.style.position = "absolute";
        backBtn.style.bottom = "20px";
        backBtn.style.left = "20px";
        backBtn.style.padding = "10px 20px";
        backBtn.style.background = "#000";
        backBtn.style.color = "#fff";
        backBtn.style.border = "none";
        backBtn.style.borderRadius = "5px";
        backBtn.style.cursor = "pointer";
        backBtn.style.zIndex = "9999";
        backBtn.onclick = () => {
          fancybox.close();
        };
        slide.$el.appendChild(backBtn);
      }
    }
  });
</script>

<?php include('footer.php'); ?>
