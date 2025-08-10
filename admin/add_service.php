<?php include('header.php'); 

    $db = new Database();

    if(isset($_POST['submit'])){

        $icon = $_POST['icon_class'];
        $title = $_POST['title'];
        $description = $_POST['description'];

        if(empty($icon) || empty($title) || empty($description)){
              echo"<script>
            alert('Every field must be fullfilled');
            </script>";
        }else{
            $servicesql = "insert into service (icon, title, description) values('$icon', '$title', 
            '$description')";

            $serviceres = $db->insert($servicesql);
            if($serviceres){
                 echo"<script>
                    alert('New service added sccessfully');
                    window.location.href='manage_service.php';
                </script>";
                }else{
                    echo"<script>
                alert('Process failed! Try again');
            </script>";
                
                }
        }
    }

?>

<div class="col-sm-12">
 <div class="card">
    <div class="card-header">
         <h4 class="mb-4">Add New Service</h4>

    </div>
    <div class="card-body">
        <form action="" method="post" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label for="icon_class" class="form-label">Icon Class (Bootstrap Icons)</label>
            <input type="text" class="form-control" id="icon_class" name="icon_class" placeholder="e.g., bi bi-heart-pulse" required>
            <small class="text-muted">Use classes from <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></small>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Service Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter service title" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Service Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Write short description..." required></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-info w-100">Add Service</button>
        </form>
    </div>
 </div>
</div>

<?php include('footer.php'); ?>
