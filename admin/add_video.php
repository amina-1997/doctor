<?php  include('header.php');


if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $code = $_POST['code'];

    if(empty($title) || empty($code)){

    echo "<script>alert('Every field must be fullfilled!');</script>";

    }else{
        $addsql = "insert into video (title, embed_code) values ('$title', '$code')";
        $addres = $db->insert($addsql);
        if($addres){
            echo "<script>alert('video added successfully');
                 window.location.href='manage_video.php';
            </script>";

        }else{
        echo "<script>alert('process failed! please try again');
            </script>";
        }
    }
}



?>


<div class="col-md-9">
    <div class="card">
        <div class="card-header">
            <h4 id="pro1">Add  New Video</h4>
        </div>

        <div class="card-body">

            <form action="" method="post">
                <div class="mb-3">
                    <label for="exampleInputname" class="form-label">Video Title:</label>
                    <input type="text" name="title"  class="form-control" id="exampleInputname" placeholder="video title">
                </div>
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Video Embed Code:</label>
                    <input type="text" name="code"  class="form-control" id="exampleInputEmail1" placeholder="enter embed code">
                </div>

                
                <div class="mb-3">
                    <input type="submit" name="submit"  class="form-control w-50" value="ADD VIDEO">
                </div>
         </form>
        </div>
    </div>
    

</div>
<?php  include('footer.php'); ?>