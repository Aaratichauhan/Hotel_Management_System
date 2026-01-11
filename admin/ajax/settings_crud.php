<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();


if (isset($_POST['action'])) {
  if ($_POST['action'] === 'get_general') {

    $q = "SELECT * FROM `settings` WHERE `sr_no`=?";
    $values = [1];
    $res = select($q, $values, "i");

    if ($res && mysqli_num_rows($res) > 0) {
      $data = mysqli_fetch_assoc($res);
      echo json_encode($data);
      // print_r($data);

    } else {
      echo json_encode(['error' => 'No data found']);
    }
  } elseif ($_POST['action'] === 'upd_general') {

    $frm_data = filteration($_POST);
    $q = "UPDATE `settings` SET `site_title`=?, `site_about`=? WHERE `sr_no`=?";
    $values = [$frm_data['site_title'], $frm_data['site_about'], 1];
    $res = update($q, $values, 'ssi');
    echo $res;
  } elseif ($_POST['action'] === 'upd_shutdown') {
    // $frm_data = ($_POST['upd_shutdown'] == 0 ) ? 1 : 0;

    $val = $_POST['value']; // Correct key from AJAX
    $frm_data = ($val == 0) ? 1 : 0;


    $q = "UPDATE `settings` SET `shutdown`=? WHERE `sr_no`=?";
    $values = [$frm_data, 1];
    $res = update($q, $values, 'ii');
    echo $res;
    // print_r($frm_data);
    // echo json_encode($res);
  } elseif ($_POST['action'] === 'get_contacts') {
    // print_r($_POST);
    $q = "SELECT * FROM `contact_details` WHERE `sr_no` = ?";
    $values = [1];
    $res = select($q, $values, "i");

    if ($res && mysqli_num_rows($res) > 0) {
      $data = mysqli_fetch_assoc($res);
      echo json_encode($data);
      // print_r($data);
    }
  } elseif ($_POST['action'] === 'get_members'){

      $res = selectALL('team_details');
      // print_r($res);
      while($row = mysqli_fetch_assoc($res)){
        // print_r($row); Array ( [sr_no] => 1 [name] => Komal [image] => IMG_49190.jpeg )


        $path = ABOUT_IMG_PATH;
        echo '<div class="col-md-2">
                <div class="card text-bg-dark">
                  <img src="' . $path . $row['image'] . '" class="card-img">
                  <div class="card-img-overlay text-end">
                    <button type="button" onclick="rem_members('. $row['sr_no'] .')" class="btn btn-danger btn-sm shadow-none">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                  <p class="card-text text-center px-3 py-2">' . $row['name'] .' </p>
                </div>
              </div>';

      }

  }elseif ($_POST['action'] === 'rem_members'){

    $frm_data = filteration($_POST);
    
    $values = [$frm_data['value']];
    // print_r($values);

    $q = "SELECT * FROM `team_details` WHERE `sr_no`=?";
    $res = select($q,$values,'i');
    $img = mysqli_fetch_assoc($res);
    // print_r($img);

    if(deleteImage($img['image'], ABOUT_FOLDER)){
      $q = "DELETE FROM `team_details` WHERE `sr_no`=?";
      $res = delete($q, $values,'i');
      echo $res;
    }else{
      return 0;
    }





  }else {
    echo json_encode(['error' => 'Invalid action']);
    // echo "hello";
  }
} else {
  echo json_encode(['error' => 'Action not set']);
}

if (isset($_POST['upd_contacts'])) {

  $frm_data = filteration($_POST);

  print_r($_POST);
  $q = "UPDATE `contact_details` SET `address`=?,`gmap`=?,`pn1`=?,`pn2`=?,`email`=?,`fb`=?,`insta`=?,`wsp`=?,`tw`=?,`iframe`=? WHERE `sr_no`=? ";
  $values = [$frm_data['address'], $frm_data['gmap'], $frm_data['pn1'], $frm_data['pn2'], $frm_data['email'], $frm_data['fb'], $frm_data['insta'], $frm_data['wsp'], $frm_data['tw'], $frm_data['iframe'], 1];
  $res = update($q, $values, 'ssssssssssi');
  echo $res;
}


if (isset($_POST['add_member'])) {

  $frm_data = filteration($_POST);

  print_r($_FILES['image']['type']);

  /* print_r($_POST); (
    [name] => Aarati
    [add_member] => 
) */


  /* print_r($_FILES); Array
(
    [image] => Array
        (
            [name] => images.jpeg
            [full_path] => images.jpeg
            [type] => image/jpeg
            [tmp_name] => C:\xampp\tmp\phpEA5D.tmp
            [error] => 0
            [size] => 8005
        )

)*/

  /* print_r($_FILES['image']);
  Array
(
    [name] => images.jpeg
    [full_path] => images.jpeg
    [type] => image/jpeg
    [tmp_name] => C:\xampp\tmp\phpEA5D.tmp
    [error] => 0
    [size] => 8005
)
  */
/* print_r($_SERVER['DOCUMENT_ROOT']);  C:/xampp/htdocs */

$img_r = uploadImage($_FILES['image'],ABOUT_FOLDER);

if($img_r == 'inv_img'){
  echo $img_r;
}elseif($img_r == 'inv_size'){
  echo $img_r;
}elseif($img_r == 'upd_failed'){
  echo $img_r;
}else{
  $q = "INSERT INTO `team_details`(`name`,`image`) VALUES (?,?)";
  $values = [$frm_data['name'],$img_r];
  $res = insert($q, $values, 'ss');
  echo $res;
}

}
