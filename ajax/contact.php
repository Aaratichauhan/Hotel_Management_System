<?php

// require __DIR__ . '/../header.php';
require __DIR__ . '/../admin/inc/db_config.php';
require __DIR__ . '/../admin/inc/essentials.php';

if (isset($_POST['action'])) {
    if ($_POST['action'] === 'send') {
        $frm_data = filteration($_POST);
        // print_r($_POST);
        $q = "INSERT INTO `user_queries`(`name`,`email`,`subject`,`message`) VALUES (?,?,?,?)";
        $values = [$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']];
        $res = insert($q,$values,'ssss');
        if($res == 1){
            alert('success','Data Send!');
        }else{
            alert('error','Server Down! Try again later.');
        }
        // echo $res;

    }
}
