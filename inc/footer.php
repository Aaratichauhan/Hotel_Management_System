<div class="container-fluid bg-white mt-5 ">
  <div class="row">
    <div class="col-lg-4 p-4">
      <h3 class="h-font fw-blod fs-3 mb-2">HOTEL</h3>
      <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.
        Vero reprehenderit quo, atque quia, aliquid numquam minus cum, exercitationem repudiandae corrupti illo?
        Ut temporibus voluptates molestias debitis quisquam atque, deleniti est.</p>
    </div>
    <div class="col-lg-4 p-4">
      <h5 class="mb-3">Links</h5>
      <a href="index.php" class="d-inline-block mb-2 text-dark text-decoration-none">Home</a><br>
      <a href="rooms.php" class="d-inline-block mb-2 text-dark text-decoration-none">Rooms</a><br>
      <a href="facilities.php" class="d-inline-block mb-2 text-dark text-decoration-none">Facilities</a><br>
      <a href="contact.php" class="d-inline-block mb-2 text-dark text-decoration-none">Contact us</a><br>
      <a href="about.php" class="d-inline-block mb-2 text-dark text-decoration-none">About</a>
    </div>
    <div class="col-lg-4 p-4">
      <h5 class="mb-3">Follow us</h5>
      <?php 
      if($contact_r['tw'] != ''){
        echo "<a href='{$contact_r['tw']}' class='d-inline-block text-dark text-decoration-none mb-2'>
          <i class='bi bi-twitter me-1'></i> {$contact_r['tw']}
        </a><br>";
      }
      ?>
      <a href="<?php echo $contact_r['fb']; ?>" class="d-inline-block text-dark text-decoration-none mb-2">
        <i class="bi bi-facebook me-1"></i> <?php echo $contact_r['fb']; ?>
      </a><br>
      <a href="<?php echo $contact_r['insta']; ?>" class="d-inline-block text-dark text-decoration-none mb-2">
        <i class="bi bi-instagram me-1"></i> <?php echo $contact_r['insta']; ?>
      </a><br>
      <a href="<?php echo $contact_r['wsp']; ?>" class="d-inline-block text-dark text-decoration-none">
        <i class="bi bi-whatsapp me-1"></i> <?php echo $contact_r['wsp']; ?>
      </a>
    </div>
  </div>
</div>

<h6 class="text-center bg-dark text-white p-3 m-0">Design and Developed by Aarati Chauhan</h6>


<!-- Include Bootstrap's JavaScript and CSS if not already included -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
