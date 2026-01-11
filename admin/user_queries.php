<?php
require('inc/db_config.php');
require('inc/essentials.php');
adminLogin();
session_regenerate_id(true);


if (isset($_GET['seen'])) {

    $frm_data = filteration($_GET);
    if ($frm_data['seen'] == 'all') {
        $q = "UPDATE `user_queries` SET `seen`=?";
        $values = [1];
        if(update($q,$values,'i')){
            alert('success','Mark all as read!');
        }else{
            alert('error','Enable to mark all!');
        }
    } else {
        // echo "Hello";
        $q = "UPDATE `user_queries` SET `seen`=? WHERE `sr_no`=?";
        $values = [1, $frm_data['seen']];
        if (update($q, $values, "ii")) {
            alert('success', 'Mark as Read!');
        } else {
            alert('success', 'Enable to mark as read!');
        }
    }
}

if (isset($_GET['del'])) {
    //    print_r($_GET);
    $frm_data = filteration($_GET);

    if ($frm_data['del'] == 'all') {
        $q = "DELETE FROM `user_queries`";
        // $values = [$frm_data['del']];
        // if(delete($q,$values,'i')){
        //     alert('success','Deleted all!');
        // }else{
        //     alert('error','Operation failed!');
        // }
        if(mysqli_query($conn,$q)){
            alert('success','All data is deleted!');
        }else{
            alert('error','Enable to delete all data!');
        }
    }else{
       $q = "DELETE FROM `user_queries` WHERE `sr_no`=?";
       $values = [$frm_data['del']];
       if(delete($q,$values,"i")){
        alert('success','Data delete!');
       }else{
         alert('error','Enable to delete data!');
       }
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - user queries</title>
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
                <h3 class="mb-4">USER Queries</h3>

                <div class="text-end mb-4">
                    <a href="?seen=all" class="btn btn-sm btn-primary"><i class="bi bi-check-all"></i> Mark as all</a>
                    <a href="?del=all" class="btn btn-sm btn-danger"><i class="bi bi-x"></i> Delete all</a>
                </div>


                <!-- User_queries section -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <div class="table-responsive-md" style="height: 450px; overflow-y: scroll">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-white">
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col" width="20%">Subject</th>
                                        <th scope="col" width="25%">Message</th>
                                        <th scope="col" width="15%">Date</th>
                                        <th scope="col" width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php

                                    // $q= selectALL('user_queries');
                                    $q = "SELECT * FROM `user_queries` ORDER BY `sr_no` DESC";
                                    $data = mysqli_query($conn, $q);
                                    $count = 1;

                                    while ($row = mysqli_fetch_assoc($data)) {
                                        // print_r($row);

                                        $seen = "";
                                        if ($row['seen'] != 1) {
                                            $seen =  "<a href='?seen=$row[sr_no]' class='btn btn-sm btn-primary'>Mark as Read</a><br>";
                                        }
                                        $seen .= "<a href='?del=$row[sr_no]' class='btn btn-sm btn-danger mt-2'>Delete</a>";

                                        echo "<tr>
                                        <td>$count</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['email']}</td>
                                        <td>{$row['subject']}</td>
                                        <td>{$row['message']}</td>
                                        <td>{$row['date']}</td>
                                        <td>{$seen}</td>
                                        </tr>";
                                        $count++;
                                    }


                                    ?>

                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </div>

    <?php
    require('inc/scripts.php');
    ?>

    <script>
    </script>
</body>

</html>