<?php
  $uid = "";

    // $currentPage = 'Queries';
    include("header.php");

    if(isset($_POST['addlog'])){
      $uid = $_POST['uid']; 
    }
    
 
    if(isset($_POST['insertdb'])){
      include('dbcon.php');

      $uid = $_POST['uid'];
    
      $chat = $_POST['chat'];

      if($chat == ""){
        echo "<p style='color:red;'>You didn't input any logs</p>";
      }
      else{

     
    

      
      // Create connection
      $conn = new mysqli($servername, $username, $password, $dbname);
      // Check connection
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }

      $chatis = addslashes($chat);
      
      

      $sql = "INSERT INTO `logs`(`id`, `chat`) VALUES ('$uid','$chatis') ";
    
      if ($conn->query($sql) === TRUE) {
        // echo "New record created successfully";
        $uid = $_POST['uid'];
        // echo $uid;
      } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
      }
    
      $conn->close();
      
      }
    }
      if(isset($_POST['deletebtn'])){

        include('dbcon.php');

        $uid = $_POST['uid'];
      
        $chat = $_POST['chat'];
        // Create connection
        // Check connection
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }
      
        $sql = "DELETE FROM `logs` WHERE Id = '$uid' ";
      
        if ($conn->query($sql) === TRUE) {
          // echo "New record created successfully";
          $uid = $_POST['uid'];
          // echo $uid;
        } else {
          echo "Error: " . $sql . "<br>" . $conn->error;
        }
      
        $conn->close();
        
      
      
        }
      if($uid == ""){
        echo("<script>location.href = '"."./queries.php';</script>");
      }


?>

<style>
textarea {
    resize: vertical;
    width: 100%;
}
.container2 {
  /* border: 2px solid #dedede; */
  background-color: #f1f1f1;
  border-radius: 5px;
  padding: 10px;
  margin: 10px 0;
}


.container2::after {
  content: "";
  clear: both;
  display: table;
}

.container2 p {
margin-top: 0.5rem;
    margin-bottom: 0.5rem;
  }

.container2 img {
  float: left;
  max-width: 60px;
  width: 100%;
  margin-right: 20px;
  border-radius: 50%;
}

.container2 img.right {
  float: right;
  margin-left: 20px;
  margin-right:0;
}

.time-right {
  float: right;
  color: #aaa;
}

.time-left {
  float: left;
  color: #999;
}
.chatu {
  border: 5px solid #ffffff;
    height: 403px;
    overflow-y: scroll;
    overflow-x: hidden;
    background: white;
    padding: 11px;
}
.card {
    border: none !important;
}
.card-body {
  padding: 0.1rem 1.25rem 1.1rem 1.25rem;
}
img.imgcar {
    height: 500px;
}
</style>

<?php




include('dbcon.php');
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM logs where Id = '$uid' ";
$result = $conn->query($sql);




?>




<form  method="POST">
    <!-- Main content -->
    <div class="content">
    <h4>Logs</h4>
    <div id="chati" class="chatu">
<?php

  if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

      
      echo "<div class='container2'>";
      echo "<p>".$row['chat']."</p>";
      echo "</div>";

    }

  }
  else {
    echo "Add Some Logs !";
  }

  $conn->close();

?>
</div>
      
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
            <textarea name="chat" id=""   placeholder="Enter Logs"></textarea>
            <input type="hidden" value="<?php echo $uid  ?>" name="uid">
            <input style="margin-top:10px;" type="submit" id="save" class="btn btn-success" value="Save"  name="insertdb"/>
            <input style="margin-top:10px;" type="submit" name="deletebtn" value="Delete All" class="btn btn-danger"> 
              <!-- <div id="summernote"></div> -->
            </div>
          </div>
          
          
        </div>
      </div>
    </div>
    <!-- /.content --> 
    </form>
    </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs"></div>
    Copyright © 2021 CTC. All rights reserved.</footer>
</div>
<!-- ./wrapper --> 

<!-- jQuery 3 --> 
<script src="dist/js/jquery.min.js"></script> 

<!-- v4.0.0-alpha.6 --> 

<script src="dist/plugins/popper/popper.min.js"></script> 
<script src="dist/bootstrap/js/bootstrap.beta.min.js"></script> 

<!-- template --> 
<script src="dist/js/niche.js"></script> 

<!-- summernote --> 

<script src="dist/plugins/summernote/summernote-bs4.js"></script> 
<script>
      $('#summernote').summernote({
            height: 300, // set editor height
			placeholder: 'Hello default Summernote',
            minHeight: null, // set minimum height of editor
            maxHeight: null, // set maximum height of editor
            focus: false // set focus to editable area after initializing summernote
        });
        var edit = function() {
  		$('.click2edit').summernote({focus: true});
		};

		var save = function() {
  		var markup = $('.click2edit').summernote('code');
  		$('.click2edit').summernote('destroy');
};
var messageBody = document.querySelector('#chati');
messageBody.scrollTop = messageBody.scrollHeight - messageBody.clientHeight;

</script>
</body>
</html>


