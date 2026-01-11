<?php
require('inc/essentials.php');
adminLogin();
session_regenerate_id(true);
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - carousel</title>
  <?php
  require('inc/links.php');
  ?>
</head>

<body class="bg-light">

  <?php
  require('inc/header.php');
  ?>

  <div class="container-fluid" id="main-content">
    <div class="row">
      <div class="col-lg-10 ms-auto p-4 overflow-hidden">
        <h3 class="mb-4">CAROUSEL</h3>


        <!-- Carousel section -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="card-title m-0">Images</h5>
              <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                data-bs-target="#carousel-s">
                <i class="bi bi-plus-circle"></i> Add
              </button>
            </div>

            <div class="row" id="carousel-data">
              <!-- dynamic data -->
            </div>

          </div>
        </div>

        <!-- Carousel modal -->
        <div class="modal fade" id="carousel-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
          aria-labelledby="staticBackdropLabel">
          <div class="modal-dialog">
            <form id="carousel_s_form">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Add Images</h5>
                </div>
                <div class="modal-body">
                  <div class="my-3">
                    <label class="form-label fw-bold" for="carousel_image_inp">Carousel_img</label>
                    <input type="file" name="carousel_image" id="carousel_image_inp" accept=".png, .jpg, .jpeg, .webp" class="form-control shadow-none" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button"
                    id="reset_modal"
                    class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                  <!-- onclick event: onclick="document.getElementById('site_title').value = general_data.site_title;
                  site_title.value = general_data.site_title, site_about.value = general_data.site_about 
                  -->
                  <button type="submit"
                    class="btn custom-bg text-white shadow-none">SUBMIT</button>
                  <!-- upd_general(site_title.value,site_about.value) -->
                </div>
              </div>
            </form>
          </div>
        </div>


      </div>
    </div>
  </div>

  <?php
  require('inc/scripts.php');
  ?>

  <script>


    $('#carousel_s_form').on('submit', function(e) {
      e.preventDefault();
      // console.log("Hello");
      add_image();
    });

    function add_image() {
      let data = new FormData();
      data.append('carousel_image', $('#carousel_image_inp')[0].files[0]);
      data.append('add_image', '');

      //       let file = $('#carousel_image_inp')[0].files[0];
      // console.log(file.name); Outputs: photo.jpg

      $.ajax({
        url: 'ajax/carousel_crud.php',
        type: 'POST',
        data: data,
        contentType: false, // Fixes Illegal invocation
        processData: false, // Fixes Illegal invocation
        success: function(response) {
          $('#carousel-s').modal('hide');
          // console.log(response);
          if (response == 'inv_img') {
            alert('error', 'Onlt JPG and PNG images are allowed!');
          } else if (response == 'inv_size') {
            alert('error', 'Image size should be less than 2 mb!');
          } else if (response == 'upd_failed') {
            alert('error', 'Image upload failed. Server Down!');
          } else {
            alert('success', 'New member added!');
            $('#carousel_s_form').trigger('reset');
            get_images();
          }

        }
      });
    }



    function get_images() {
      $.ajax({
        url: 'ajax/carousel_crud.php',
        type: 'POST',
        data: {
          action: 'get_images'
        },
        success: function(response) {
          $('#carousel-data').html(response);

        }

      });
    }

    function rem_images(val) {

      $.ajax({
        url: 'ajax/carousel_crud.php',
        type: 'POST',
        data: {
          action: 'rem_images',
          value: val
        },
        success: function(response) {
          console.log(response);
          if(response == 1){
            alert('success','Member removed!');
            get_images();
          }else{
            alert('error','Server down!');
          }

        }
      });

    }

    $(document).ready(function(){

      $('#reset_modal').click(function(){
        
        $('#carousel_s_form').trigger('reset');

      });
    });

    $(document).ready(function() {
      get_images();
    });
  </script>
</body>

</html>