<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();


if (isset($_POST['action'])) {
    if ($_POST['action'] === 'get_images') {

        $res = selectALL('carousel_img_details');
        // print_r($res);
        while ($row = mysqli_fetch_assoc($res)) {
            // print_r($row); Array ( [sr_no] => 1 [name] => Komal [image] => IMG_49190.jpeg )

            $path = CAROUSEL_IMG_PATH;
            echo '<div class="col-md-6 mb-4">
                <div class="card text-bg-dark">
                  <img src="' . $path . $row['carousel_image'] . '" class="card-img">
                  <div class="card-img-overlay text-end">
                    <button type="button" onclick="rem_images(' . $row['sr_no'] . ')" class="btn btn-danger btn-sm shadow-none">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </div>
              </div>';
        }
    } elseif ($_POST['action'] === 'rem_images') {

        $frm_data = filteration($_POST);

        $values = [$frm_data['value']];
        // print_r($values);

        $q = "SELECT * FROM `carousel_img_details` WHERE `sr_no`=?";
        $res = select($q, $values, 'i');
        $img = mysqli_fetch_assoc($res);
        // print_r($img);

        if (deleteImage($img['carousel_image'], CAROUSEL_FOLDER)) {
            $q = "DELETE FROM `carousel_img_details` WHERE `sr_no`=?";
            $res = delete($q, $values, 'i');
            echo $res;
        } else {
            return 0;
        }
    } else {
        echo json_encode(['error' => 'Invalid action']);
        // echo "hello";
    }
} else {
    echo json_encode(['error' => 'Action not set']);
}

if (isset($_POST['add_image'])) {

    print_r($_FILES['carousel_image']['type']);

    $img_r = uploadImage($_FILES['carousel_image'], CAROUSEL_FOLDER);

    if ($img_r == 'inv_img') {
        echo $img_r;
    } elseif ($img_r == 'inv_size') {
        echo $img_r;
    } elseif ($img_r == 'upd_failed') {
        echo $img_r;
    } else {
        $q = "INSERT INTO `carousel_img_details`(`carousel_image`) VALUES (?)";
        $values = [$img_r];
        $res = insert($q, $values, 's');
        echo $res;
    }
}
