<?php

//frontend purpose data
define('SITE_URL', 'http://127.0.0.1/hmsystem/');
define('ABOUT_IMG_PATH', SITE_URL . 'images/about/');
define('CAROUSEL_IMG_PATH', SITE_URL . 'images/carousel/');
define('FACILITIES_IMG_PATH',SITE_URL . 'images/facilities/');
/* 
SITE_URL → constant → PHP replaces with 'http://127.0.0.1/hmsystem/'.
'images/about/' → string literal.
. → concatenates them → 'http://127.0.0.1/hmsystem/images/about/'.

define('ABOUT_IMG_PATH', 'SITE_URL' . 'images/about/');
→ You’d literally get SITE_URLimages/about/ as the result, which is useless.
*/

//backend upload process needs this data
define('UPLOAD_IMAGE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/hmsystem/images/');
define('ABOUT_FOLDER', 'about/');
define('CAROUSEL_FOLDER', 'carousel/');
define('FACILITIES_FOLDER','facilities/');

function adminLogin()
{
  session_start();
  if (!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
    echo "<script>
      window.location.href='index.php';
    </script>";
    exit;
  }
  // session_regenerate_id(true);
}

function redirect($url)
{
  echo "<script>
    window.location.href='$url';
  </script>";
  exit;
}

function alert($type, $msg)
{
  $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
  //   echo <<<alert
  //   <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
  //     <strong class="me-3">$msg</strong>
  //     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  //   </div>
  // alert;
  echo <<<ALERTMSG
  <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
    <strong class="me-3">$msg</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>

  <script>
    setTimeout(function() {
      $(".alert").alert('close');
    }, 3000);
  </script>
ALERTMSG;
}

function uploadImage($image, $folder)
{
  //.png, .jpg, .jpeg, .webp
  $valid_mime = ['image/png', 'image/jpg', 'image/jpeg', 'image/webp'];
  $img_mime = $image['type'];

  if (!in_array($img_mime, $valid_mime)) {
    return 'inv_img'; //invalid image msg
  } elseif (($image['size'] / (1024 * 1024)) > 2) {
    return 'inv_size'; //invalid size greater than 2mb
  } else {
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $rand_name = 'IMG_' . random_int(11111, 99999) . ".$ext";
    $img_path = UPLOAD_IMAGE_PATH . $folder . $rand_name;
    if (move_uploaded_file($image['tmp_name'], $img_path)) {
      return $rand_name;
    } else {
      return 'upd_failed';
    }
  }
}

function deleteImage($image, $folder)
{
  if (unlink(UPLOAD_IMAGE_PATH . $folder . $image)) {
    return  true;
  } else {
    return false;
  }
}

function uploadSVGImage($image, $folder){

  $valid_mime = 'image/svg+xml';
  $img_mime = $image['type'];

  if($valid_mime !== $img_mime){
    return 'inv_img';
  }elseif(($image['size'] /  (1024*1024)) > 1){
    return 'inv_img';
  }else{
    $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
    $rand_name = 'IMG_' . random_int(11111, 99999) . ".$ext";
    $img_path = UPLOAD_IMAGE_PATH . $folder . $rand_name;
    if (move_uploaded_file($image['tmp_name'], $img_path)) {
      return $rand_name;
    } else {
      return 'upd_failed';
    }
  }


}