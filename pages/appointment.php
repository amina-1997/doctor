    <?php
        include('header.php');

        $db = new Database();

      if(isset($_POST['submit'])){

        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $birth = $_POST['birth'];
        $msg = $_POST['message'];

        date_default_timezone_set('Asia/Dhaka');
        $date = date('d M, Y');

     
        if(empty($name) || empty($phone) || empty($birth) || empty($msg)){

          echo"<script>
                alert('Requied field must be fullfilled');
            </script>";
        }else{

          $appointsql = "insert into appointment (name, email, phone, birth, message, date) values('$name', '$email',
          '$phone', '$birth', '$msg', '$date')";

          $appoimres = $db->insert($appointsql);
          if($appoimres){
             echo"<script>
            alert('message send successfully');
          </script>";
        }else{
          echo"<script>
              alert('Process failed');
          </script>";
            }

          
        }

      }
    ?>
<link rel="stylesheet" href="page.css" class="css">

<section id="appointment" class="p-5 m-5 bg-light"  data-aos="fade-up"  data-aos-duration="3000">
  <div class="container">
    <h3 class="text-center mb-4">Book an Appointment</h3>
    <form action="" method="post" class="row g-3">
      <div class="col-md-6">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="col-md-6">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
      </div>
      <div class="col-md-6">
        <input type="text" name="birth" class="form-control" placeholder="Age" required>
      </div>
      <div class="col-12">
        <textarea name="message" class="form-control" placeholder="Your Message..." rows="4"></textarea>
      </div>
      <div class="col-12 text-center">
        <button type="submit" name="submit" class="btn book px-5">Submit</button>
      </div>
    </form>
  </div>
</section>

<?php
    include('footer.php');
?>