 <!-- Bootstrap Bundle JS (with Popper) -->
 <!-- Footer Start -->
<footer class="bg-dark text-light pt-5 pb-3">
  <div class="container-fluid">
    <div class="row">
      
      <!-- About -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase mb-3">Dr. Shiffin Rijvi</h5>
        <p>Experienced Gynae & Obs specialist providing compassionate care for women at all stages of life.</p>
      </div>
      
      <!-- Quick Links -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase mb-3">Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#wellcome" class="text-light text-decoration-none">Home</a></li>
          <li><a href="#gallery" class="text-light text-decoration-none">Gallery</a></li>
          <li><a href="#testimonials" class="text-light text-decoration-none">Reviews</a></li>
          <li><a href="#blog" class="text-light text-decoration-none">Blog</a></li>
          <li><a href="#contact" class="text-light text-decoration-none">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase mb-3">Contact Info</h5>
        <p><i class="lni lni-map-marker"></i> Dhanmondi, Dhaka, Bangladesh</p>
        <p><i class="lni lni-phone"></i> +880 1234-567890</p>
        <p><i class="lni lni-envelope"></i> info@drshiffin.com</p>
      </div>

    </div>

    <hr class="border-light">

    <div class="text-center">
      <p class="mb-0">&copy; <?php echo date("Y"); ?> Dr. Shiffin Rijvi. All rights reserved.</p>
    </div>
  </div>
</footer>
<!-- Footer End -->

 
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Custom JS for Navbar Toggle -->

<script>
  const toggler = document.getElementById('navbar-toggler');
  const icon = document.getElementById('menu-icon');

  toggler.addEventListener('click', function () {
    // Toggle icon between hamburger and close
    if (icon.classList.contains('bi-list')) {
      icon.classList.remove('bi-list');
      icon.classList.add('bi-x');
    } else {
      icon.classList.remove('bi-x');
      icon.classList.add('bi-list');
    }
  });
</script>

<!-- Before </body> -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();
</script>

</body>
</html>
