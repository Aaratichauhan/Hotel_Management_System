<?php

$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'hmsystem';

$conn = mysqli_connect($hname, $uname, $pass, $db);

if (!$conn) {
  die("connection failed" . mysqli_connect_error());
}

function filteration($data)
{
  foreach ($data as $key => $value) {
    // $data[$key] = trim($value);
    // $data[$key] = stripslashes($value);
    // $data[$key] = htmlspecialchars($value);
    // $data[$key] = strip_tags($value); 
    // You're calling stripslashes, htmlspecialchars, strip_tags on the original $value, not the updated one.
    // $data[$key] = strip_tags(
    //   htmlspecialchars(
    //     stripslashes(
    //       trim($value)
    //     )
    //   )
    // );
    // Otherwise, the filters may not apply as expected.
    // $value = preg_replace("/[^a-zA-Z0-9@._\-]/", "", $value); //If you only need alphanumeric inputs, you could also use a regex:
    $value = trim($value);
    $value = stripslashes($value);
    $value = strip_tags($value);
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $data[$key] = $value;
  }
  return $data; 
}

function select($sql, $values, $datatypes)
{
  $conn = $GLOBALS['conn'];
  if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if (mysqli_stmt_execute($stmt)) {
      $res = mysqli_stmt_get_result($stmt);
      // $res = mysqli_fetch_assoc($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    } else {
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Select");
    }
  } else {
    die("Query cannot be prepared - Select");
  }
}

function update($sql, $values, $datatypes)
{
  $conn = $GLOBALS['conn'];
  if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    if (mysqli_stmt_execute($stmt)) {
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    } else {
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Update");
    }
  } else {
    die("Query cannot be prepared - Update");
  }
}

function insert($sql, $values, $datatypes){
  $conn = $GLOBALS['conn'];
  if($stmt = mysqli_prepare($conn,$sql)){
    mysqli_stmt_bind_param($stmt,$datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;
    }else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Insert");
    }

  }else {
    die("Query cannot be prepared - Insert");
  }


}

function selectALL($table){
  $conn = $GLOBALS['conn'];
  $res = mysqli_query($conn, "SELECT * FROM $table");
  return $res;
}

function delete($sql, $values, $datatypes){
  $conn = $GLOBALS['conn'];
  if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt,$datatypes, ...$values);
    if(mysqli_stmt_execute($stmt)){
      $res = mysqli_stmt_affected_rows($stmt);
      mysqli_stmt_close($stmt);
      return $res;

    }else{
      mysqli_stmt_close($stmt);
      die("Query cannot be executed - Delete");
    }
  }else {
    die("Query cannot be prepared - Delete");
  }

}

?>