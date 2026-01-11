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
  <title>Admin Panel - setting</title>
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
        <h3 class="mb-4">SETTINGS</h3>

        <!-- General settings section -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="card-title m-0">General Settings</h5>
              <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                data-bs-target="#general-s">
                <i class="bi bi-pencil-square"></i> Edit
              </button>
            </div>
            <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
            <p class="card-text" id="site_title"></p>
            <h6 class="card-subtitle mb-1 fw-bold">About Us</h6>
            <p class="card-text" id="site_about"></p>
          </div>
        </div>

        <!-- General settings modal -->

        <div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
          aria-labelledby="staticBackdropLabel">
          <div class="modal-dialog">
            <form id="general_s_form">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">General Settings</h5>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label fw-bold" for="site_title_inp">Site Title</label>
                    <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-bold" for="site_about_inp">About Us</label>
                    <textarea name="site_about" id="site_about_inp" class="form-control shadow-none"
                      rows="6" required></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button"
                    onclick="$('#site_title_inp').val(general_data.site_title); $('#site_about_inp').val(general_data.site_about);"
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

        <!-- General settings section -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="card-title m-0">Shutdown Website</h5>
              <div class="form-check form-switch">
                <form>
                  <input class="form-check-input" onchange="upd_shutdown(this.value)" id="shutdown_toggle" type="checkbox" role="switch" checked>
                  <!-- upd_shutdown(this.checked ? 1 : 0)  -->
                </form>
              </div>
            </div>
            <p>No customer will be allowed to book room, When shoutdown mode is turned on.</p>
          </div>
        </div>

        <!-- Contact details section -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="card-title m-0">Contacts Settings</h5>
              <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                data-bs-target="#contacts-s">
                <i class="bi bi-pencil-square"></i> Edit
              </button>
            </div>
            <div class="row">
              <div class="col-lg-6">
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">Address</h6>
                  <p class="card-text" id="address"></p>
                </div>
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">Google Map</h6>
                  <p class="card-text" id="gmap"></p>
                </div>
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">Phone Numbers</h6>
                  <p class="card-text mb-1">
                    <i class="bi bi-telephone-fill"></i>
                    <span id="pn1"></span>
                  </p>
                  <p class="card-text">
                    <i class="bi bi-telephone-fill"></i>
                    <span id="pn2"></span>
                  </p>
                </div>
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">E-mail</h6>
                  <p class="card-text" id="email"></p>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">Social Links</h6>
                  <p class="card-text mb-1">
                    <i class="bi bi-facebook me-1"></i>
                    <span id="fb"></span>
                  </p>
                  <p class="card-text mb-1">
                    <i class="bi bi-instagram me-1"></i>
                    <span id="insta"></span>
                  </p>
                  <p class="card-text mb-1">
                    <i class="bi bi-whatsapp me-1"></i>
                    <span id="wsp"></span>
                  </p>
                  <p class="card-text">
                    <i class="bi bi-twitter me-1"></i>
                    <span id="tw"></span>
                  </p>
                </div>
                <div class="mb-4">
                  <h6 class="card-subtitle mb-1 fw-bold">Iframe</h6>
                  <iframe id="iframe" class="border p-2 w-100" loading="lazy">

                  </iframe>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact settings modal -->
        <div class="modal fade" id="contacts-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
          aria-labelledby="staticBackdropLabel">
          <div class="modal-dialog modal-lg">
            <form id="contacts_s_form">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Contacts Settings</h5>
                </div>
                <div class="modal-body">
                  <div class="container-fluid p-0">
                    <div class="row">
                      <div class="col-md-6">
                        <label class="form-label fw-bold mb-1" for="address_inp">Address</label>
                        <input class="form-control mb-3" type="text" id="address_inp" name="address_inp" placeholder="Enter Address" required>
                        <label class=" form-label fw-bold mb-1" for="gmap_inp">Google Map Link</label>
                        <input class="form-control mb-3" type="text" id="gmap_inp" name="gmap_inp" placeholder="Enter gmap link" required>
                        <label class=" form-label fw-bold mb-1" for="pn_inp">Phone Number (with country code)</label>
                        <div class="input-group mb-3">
                          <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                          <input type="number" class="form-control" id="pn1_inp" placeholder="Phone Number 1" required>
                        </div>
                        <div class="input-group mb-3">
                          <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                          <input type="number" class="form-control" id="pn2_inp" placeholder="Phone Number 2">
                        </div>
                        <label class="form-label fw-bold mb-1" for="email_inp">Email</label>
                        <input class="form-control mb-3" type="text" id="email_inp" name="email_inp" placeholder="Enter Email" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-bold mb-1" for="pn_inp">Social Links</label>
                        <div id="pn_inp" class="">
                          <div class="input-group mb-3">
                            <span class="input-group-text"><i class="bi bi-facebook me-1"></i></span>
                            <input type="text" class="form-control" id="fb_inp" placeholder="Facbook ID" required>
                          </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text"><i class="bi bi-instagram me-1"></i></span>
                            <input type="text" class="form-control" id="insta_inp" placeholder="Instagram ID" required>
                          </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text"><i class="bi bi-whatsapp me-1"></i></span>
                            <input type="text" class="form-control" id="wsp_inp" placeholder="Whatsapp ID" required>
                          </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text"><i class="bi bi-twitter me-1"></i></span>
                            <input type="text" class="form-control" id="tw_inp" placeholder="Twitter ID" required>
                          </div>
                          <label class="form-label fw-bold mb-1" for="iframe_inp">Iframe Src</label>
                          <input class="form-control mb-3" type="text" id="iframe_inp" name="iframe_inp" required>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button"
                      onclick="contacts_inp(contacts_data)"
                      class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <!-- onclick event: onclick="document.getElementById('site_title').value = general_data.site_title;
                  site_title.value = general_data.site_title, site_about.value = general_data.site_about 
                  -->
                    <button type="submit"
                      class="btn custom-bg text-white shadow-none">SUBMIT</button>
                    <!-- upd_general(site_title.value,site_about.value) -->
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Manage Teamn section -->
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="card-title m-0">Management Team</h5>
              <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                data-bs-target="#team-s">
                <i class="bi bi-plus-circle"></i> Add
              </button>
            </div>

            <div class="row" id="team-data">
              <!-- dynamic data -->
            </div>

          </div>
        </div>

        <!-- Team members modal -->
        <div class="modal fade" id="team-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
          aria-labelledby="staticBackdropLabel">
          <div class="modal-dialog">
            <form id="team_s_form">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Add Team Members</h5>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label class="form-label fw-bold" for="name_inp">Name</label>
                    <input type="text" name="name" id="name_inp" class="form-control shadow-none" required>
                  </div>
                  <div class="mb-3">
                    <label class="form-label fw-bold" for="image_inp">About Us</label>
                    <input type="file" name="image" id="image_inp" accept=".png, .jpg, .jpeg, .webp" class="form-control shadow-none" required>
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
    let general_data, contacts_data;
    let shutdown = $("#shutdown_toggle");


    function get_general() { // Declare globally
      $.ajax({
        url: 'ajax/settings_crud.php', //ajax/settings_crud
        type: 'POST',
        data: {
          action: 'get_general'
        }, //action: get_general
        success: function(response) {
          general_data = JSON.parse(response);
          $('#site_title').text(general_data.site_title);
          $('#site_about').text(general_data.site_about);
          $('#site_title_inp').val(general_data.site_title); //target value
          $('#site_about_inp').val(general_data.site_about);
          // console.log(general_data);

          if (general_data.shutdown === 0) {
            $("#shutdown_toggle").prop("checked", false).val(0);
            // console.log(general_data.shutdown);
            // shutdown.checked = false;
            // shutdown.value = 0;
          } else {
            $("#shutdown_toggle").prop("checked", true).val(1);
            // shutdown.checked = true;
            // shutdown.value = 1;
          }


        },
        error: function(xhr, status, error) { // Function executed on error
          console.error("Error: " + error);
        }

      });
    }


    $('#general_s_form').on('submit', function(e) {
      e.preventDefault();
      upd_general($('#site_title_inp').val(), $('#site_about_inp').val());
    });

    function upd_general(site_title_val, site_about_val) {
      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: {
          action: 'upd_general',
          site_title: site_title_val,
          site_about: site_about_val
        },
        success: function(response) {
          // console.log(response);
          // console.log({
          //   action: 'upd_general',
          //   site_title: site_title_val,
          //   site_about: site_about_val
          // });
          $('#general-s').modal('hide');
          if (response == 1) {
            alert('success', 'Changes Saved!')
            get_general();
          } else {
            alert('danger ', 'No Changes Made!')
          }
          // },
          // error: function (xhr, status, error) {
          //   console.error('AJAX error:', error);
          // }
          //  upd_general = JSON.parse(response);
          // console.log(upd_general);
          // location.reload();
        }
      });
    }

    function upd_shutdown(val) {
      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: {
          action: 'upd_shutdown',
          value: val
        },
        success: function(response) {
          console.log(response);
          if (response == 1 && general_data.shutdown == 0) {
            alert('success', 'Site has been shutdown!')
          } else {
            alert('success ', 'Shutdown mode off!')
          }
          get_general();
        }

      });
    }

    function get_contacts() {

      let contacts_id = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'insta', 'wsp', 'tw'];



      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: {
          action: 'get_contacts'
        },
        success: function(response) {
          contacts_data = Object.values(JSON.parse(response));
          // contacts_data = JSON.parse(response);
          // contacts_data = Object.values(contacts_data);
          // console.log(contacts_data);
          // console.log(contacts_id);


          for (let i = 0; i < contacts_id.length; i++) {
            // console.log(contacts_id[i]);
            // console.log(contacts_data[i]);
            $('#' + contacts_id[i]).text(contacts_data[i + 1]);
          }

          $('#iframe').attr('src', contacts_data[10]);
          contacts_inp(contacts_data);

        }
      });
    }

    function contacts_inp(data) {

      let contacts_inp_id = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'insta_inp', 'wsp_inp', 'tw_inp', 'iframe_inp'];

      for (let i = 0; i < contacts_inp_id.length; i++) {
        // console.log(contacts_inp_id[i]);
        // console.log(data[i+1]);
        $('#' + contacts_inp_id[i]).val(data[i + 1]);
      }


    }

    $('#contacts_s_form').on('submit', function(e) {
      e.preventDefault();
      // console.log("Hello Aarati");
      upd_contacts();

    });

    function upd_contacts() {

      let index = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'insta', 'wsp', 'tw', 'iframe'];
      let contacts_inp_id = ['address_inp', 'gmap_inp', 'pn1_inp', 'pn2_inp', 'email_inp', 'fb_inp', 'insta_inp', 'wsp_inp', 'tw_inp', 'iframe_inp'];

      // console.log(index);
      // console.log(contacts_inp_id);
      let data_str = "";

      for (let i = 0; i < index.length; i++) {
        // console.log(index[i]);
        // console.log($('#' + index[i]));

        // console.log($('#' + contacts_inp_id[i]).val());

        let contacts_inp_data = $('#' + contacts_inp_id[i]).val();
        data_str += index[i] + "=" + contacts_inp_data + "&";
        // console.log(data_str += "upd_contacts");

      }
      data_str += "upd_contacts";

      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: data_str,
        success: function(response) {
          $('#contacts-s').modal('hide');
          // console.log(response);
          if (response == 1) {
            alert('success', 'Changes Saved!');
            get_contacts();
          } else {
            alert('error', 'No Changes Made!');
          }
          get_contacts();
        }

      });
    }

    $('#team_s_form').on('submit', function(e) {
      e.preventDefault();
      // console.log("Hello");
      add_member();
    });

    function add_member() {
      let data = new FormData();
      data.append('name', $('#name_inp').val());
      data.append('image', $('#image_inp')[0].files[0]);
      data.append('add_member', '');

      //       let file = $('#image_inp')[0].files[0];
      // console.log(file.name); Outputs: photo.jpg

      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: data,
        contentType: false, // Fixes Illegal invocation
        processData: false, // Fixes Illegal invocation
        success: function(response) {
          $('#team-s').modal('hide');
          // console.log(response);
          if (response == 'inv_img') {
            alert('error', 'Onlt JPG and PNG images are allowed!');
          } else if (response == 'inv_size') {
            alert('error', 'Image size should be less than 2 mb!');
          } else if (response == 'upd_failed') {
            alert('error', 'Image upload failed. Server Down!');
          } else {
            alert('success', 'New member added!');
            $('#team_s_form').trigger('reset');
            get_members();
          }

        }
      });
    }



    function get_members() {
      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: {
          action: 'get_members'
        },
        success: function(response) {
          $('#team-data').html(response);

        }

      });
    }

    function rem_members(val) {

      $.ajax({
        url: 'ajax/settings_crud.php',
        type: 'POST',
        data: {
          action: 'rem_members',
          value: val
        },
        success: function(response) {
          console.log(response);
          if(response == 1){
            alert('success','Member removed!');
            get_members();
          }else{
            alert('error','Server down!');
          }

        }
      });

    }

    $(document).ready(function(){

      $('#reset_modal').click(function(){
        
        $('#team_s_form').trigger('reset');

      });
    });

    $(document).ready(function() {
      get_general();
      get_contacts();
      get_members();
    });
  </script>
</body>

</html>