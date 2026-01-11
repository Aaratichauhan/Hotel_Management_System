<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>contact</title>
  <?php
  require('inc/links.php');
  ?>
</head>

<body class="bg-light">

  <?php
  require('inc/header.php');
  ?>

  <div class="alert-container"></div>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Lorem, ipsum dolor sit amet consectetur adipisicing elit.
      Provident sit animi odit, inventore at molestias in. <br>
      Voluptate iste mollitia non qui, officiis asperiores obcaecati iure unde esse, sequi quo delectus!
    </p>
  </div>


  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-md-6 mb-5 px-4">

        <div class="bg-white rounded shadow p-4">
          <iframe class="w-100 rounded mb-4" height="320px"
            src="<?php echo $contact_r['iframe']; ?>"
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

          <h5>Address</h5>
          <a href="<?php echo $contact_r['gmap']; ?>" target="_blank"
            class="d-inline-block text-decoration-none text-dark mb-2"><i class="bi bi-geo-alt-fill"></i> <?php echo $contact_r['address']; ?></a>

          <h5 class="mt-4">Call us</h5>
          <a href="tel: <?php echo $contact_r['pn1'];  ?>" class="d-inline-block mb-2 text-decoration-none text-dark"><i
              class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn1']; ?>
          </a>
          <br>
          <a href="tel: <?php echo $contact_r['pn2']; ?>" class="d-inline-block text-decoration-none text-dark"><i
              class="bi bi-telephone-fill"></i> +<?php echo $contact_r['pn2']; ?>
          </a>

          <h5 class="mt-4">Email</h5>
          <a href="mailto: <?php echo $contact_r['email']; ?>" class="d-inline-block text-decoration-none text-dark"><i
              class="bi bi-envelope-fill"></i> <?php echo $contact_r['email']; ?></a>

          <h5 class="mt-4">Follow us</h5>

          <?php
          if ($contact_r['tw'] != '') {
            echo  "<a href='{$contact_r['tw']}' class='d-inline-block text-dark fs-5 me-2'>
            <i class='bi bi-twitter me-1'></i> 
          </a>";
          }
          ?>
          <a href="<?php echo $contact_r['fb']; ?>" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-facebook me-1"></i>
          </a>
          <a href="<?php echo $contact_r['insta']; ?>" class="d-inline-block text-dark fs-5 me-2">
            <i class="bi bi-instagram me-1"></i>
          </a>
          <a href="<?php echo $contact_r['wsp']; ?>" class="d-inline-block text-dark fs-5">
            <i class="bi bi-whatsapp me-1"></i>
          </a>

        </div>
      </div>

      <div class="col-lg-6 col-md-6 px-4">
        <div class="bg-white rounded shadow p-4">
          <form id="user_queries" method="POST">
            <h5>Send a message</h5>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Name</label>
              <input name="name" type="text" class="form-control shadow-none" required>
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Email</label>
              <input type="email" name="email" class="form-control shadow-none" required>
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Subject</label>
              <input type="text" name="subject" class="form-control shadow-none" required>
            </div>
            <div class="mt-3">
              <label class="form-label" style="font-weight: 500;">Message</label>
              <textarea class="form-control shadow-none" name="message" rows="5" style="resize: none;" required>
              </textarea>
            </div>
            <button type="submit" id="send" name="send" class="btn text-white custom-bg mt-3">SEND</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      $("form").on('submit', function(e) {
        e.preventDefault();

        let $form = $(this);
        let formData = $("form").serialize() + "&action=send";

        $.ajax({
          url: 'ajax/contact.php',
          type: 'POST',
          data: formData,
          success: function(response) {
            console.log(response);
            $(".alert-container").html(response);

            $form[0].reset();

          }
        });

      });

    });
  </script>


  <?php
  require('inc/footer.php');
  ?>

</body>

</html>