<?php
            if(isset($_POST['submit'])){
              include('dbcon.php');
              // Check connection
              if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
              }

              $email = $_POST['email'];
              $pass = $_POST['password'];
                                      
              $email = stripcslashes($email);
              $pass = stripcslashes($pass);
              
              $email = mysqli_real_escape_string($conn, $email);
              $pass = mysqli_real_escape_string($conn, $pass);

             

              

              $sql = " SELECT * FROM user where email = '$email'  ";
            
              $result = mysqli_query($conn, $sql);

            //   echo $result;
              $row = mysqli_fetch_array($result);
              if ($row['email'] == "$email" &&  $row['password'] == "$pass") {
                session_start();
                $_SESSION["userId"] = $row['email'];
                header("Location: dashboard.php");
              } else {
                echo "Sorry your password or email is wrong ";
              }
            
              
            
            }



            

              

            ?>