<?php
    // starting the connection by mysqli_coonect(HOST, USERNAME, PASSWORD, NAME OF DATABASE)
    $conn = mysqli_connect('localhost', 'root', 'root', 'win');
      if(!$conn){
        // print the error of connection if occurs 
        echo 'error: '. mysqli_connect_error();
        }