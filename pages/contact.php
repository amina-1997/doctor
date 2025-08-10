<?php include('header.php');


  $db = new Database();

  if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $message = $_POST['message'];

    date_default_timezone_set('Asia/Dhaka');
    $datetime= date('d M, Y');

    if(empty($name) || empty($email) || empty($message)){

       echo"<script>
            alert('Requied field must be fullfilled');
        </script>";
    }else{
      $msgsql = "insert into message (name, email, website, message, date) values ('$name', '$email', 
      '$website', '$message', '$datetime')";

      $msgres = $db->insert($msgsql);
      if($msgres){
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
<style>
   
  .contact-page h2 {
    font-weight: 600;
  }
  .contact-page .form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
  }
</style>


<section class="contact-page bg-light py-5" data-aos="zoom-in"  data-aos-duration="3000">
  <div class="container poa">
    <h2 class="text-center mb-4 headtext">Contact Me</h2>
    <div class="row">
      <!-- Contact Form -->
      <div class="col-md-6">
        <form action ="" method="post">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" class="form-control" name= "name" id="name" placeholder="Enter your full name">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name= "email" id="email" placeholder="example@email.com">
          </div>

           <div class="mb-3">
            <label for="website" class="form-label">Website</label>
            <input type="website" class="form-control" name= "website" id="website" placeholder="www.rggygh.com">
          </div>

          <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message"  rows="4" placeholder="Write your message here..."></textarea>
          </div>
          <button type="submit" name="submit"  class="btn book">Send Message</button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="col-md-6">
        <div class="bg-light p-4 rounded shadow-sm">
          <h5 class="mb-3">Clinic Address</h5>
          <p><i class="bi bi-geo-alt-fill me-2"></i> Doctor's Chamber, Dhanmondi, Dhaka-1209</p>
          <p><i class="bi bi-telephone-fill me-2"></i> +8801712345678</p>
          <p><i class="bi bi-envelope-fill me-2"></i> dr.shiffin@example.com</p>

          <div class="ratio ratio-16x9 mt-3">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.902078563122!2d90.39123491543165!3d23.750903984590142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8952ec6ef47%3A0x6fdddb3826d637d4!2sDhanmondi%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1617800541684!5m2!1sen!2sbd" 
              allowfullscreen="" 
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php include('footer.php'); ?>
