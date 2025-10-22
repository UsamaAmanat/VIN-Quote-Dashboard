<?php


if(isset($_POST['insertdb'])){

  require_once('dbcon.php');


  $uid = $_POST['uid'];

  $chat = $_POST['chat'];

  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $sql = "UPDATE `data` SET chat = '$chat' where id='$uid' ";

  if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
  } else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }

  $conn->close();
  
  header("Location: queries.php");

  }


?>