<?php

require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

if (isset($_POST['add_features'])) {
    // print_r($_POST);
    $frm_data = filteration($_POST);
    $q = "INSERT INTO `features` (`name`) VALUES (?)";
    $values = [$frm_data['name']];
    if (insert($q, $values, "s")) {
        alert('success', 'Features Add!');
    } else {
        alert('error', 'Enable to add features!');
    }
}


if (isset($_POST['action']) && $_POST['action'] === 'features') {
    // print_r($_POST);
    // $conn = $_GLOBAL['conn'];
    $features_q = "SELECT * FROM `features` ORDER BY `sr_no` DESC";

    $features_r = mysqli_query($conn, $features_q);

    // print_r($features_r);
    $data = [];
    $i = 1;
    while ($row = mysqli_fetch_assoc($features_r)) {
        $data[] = [
            "id" => $i,
            "name" => $row['name'],
            "sr_no" => $row['sr_no']
        ];
        $i++;
    }
    echo json_encode($data);
    // echo $data;
}

// if (isset($_POST['action']) && $_POST['action'] === 'delete') {
//     $frm_data = filteration($_POST);
//     // print_r($frm_data);

//     // echo $id;
//     $features_q = "DELETE FROM `features` WHERE sr_no=?";
//     $values = [$frm_data['id']];
//     $features_r = delete($features_q, $values, 'i');
//     echo $features_r ? "success" : "error";
// }

if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $frm_data = filteration($_POST);

    // Required: table name and id field
    $table = $frm_data['table'] ?? '';
    $id = $frm_data['id'] ?? 0;
    $id_col = $frm_data['id_col'] ?? 'sr_no'; // default primary key column

    // Security: whitelist tables
    $allowed_tables = ['features', 'facilities']; // add more here

    if ($table !== "" && in_array($table, $allowed_tables)) {
        $delete_q = "DELETE FROM `$table` WHERE `$id_col`=?";
        $values = [$id];
        $delete_r = delete($delete_q, $values, 'i');
        echo $delete_r ? "success" : "error";
    } else {
        echo "invalid";
    }
}


if (isset($_POST['add_facility'])) {
    // print_r($_POST);
    $frm_data = filteration($_POST);

    // print_r($_FILES['image']['type']);
    $img_r = uploadSVGImage($_FILES['image'], FACILITIES_FOLDER);

    if ($img_r == 'inv_img') {
        echo $img_r;
    } elseif ($img_r == 'inv_size') {
        echo $img_r;
    } elseif ($img_r == 'upd_failed') {
        echo $img_r;
    } else {
        $q = "INSERT INTO `facilities`(`name`,`image`,`description`) VALUES (?,?,?)";
        $values = [$frm_data['name'], $img_r, $frm_data['description']];
        $res = insert($q, $values, 'sss');
        echo $res;
        print_r($_FILES);
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'facilities') {
    $frm_data = filteration($_POST);
    // print_r($frm_data['name']);
    $facilities_q = "SELECT * FROM `facilities` ORDER BY `sr_no` DESC";
    $facilities_r = mysqli_query($conn, $facilities_q);
    // print_r($facilities_r);
    $data = [];
    $i = 1;
    $path = FACILITIES_IMG_PATH;
    while ($row = mysqli_fetch_assoc($facilities_r)) {
        // print_r($row);
        $data[] = [
            "id" => $i,
            "name" => $row['name'],
            "image" => $path . $row['image'],
            "description" => $row['description'],
            "sr_no" => $row['sr_no']
        ];
        $i++;
    }
    echo json_encode($data);
}
