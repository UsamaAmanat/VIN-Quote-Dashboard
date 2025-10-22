<?php
  $uid = "";

    // $currentPage = 'Queries';
    include("header.php");

    if(isset($_POST['addlog'])){
      $uid = $_POST['uid']; 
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
	width:100%;
    height: 500px;
}

</style>

<?php

include('dbcon.php');
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM images where Id = '$uid' ";
$result = $conn->query($sql);




?>




<form  method="POST">
    <!-- Main content -->
    <div class="content">
    <h4>Images</h4>
    
<?php

  if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {

      
      
      echo "<img src="."http://ctc.techviq.com/uploads/".$row['imagename']." class='imgcar'/>";

      echo "<br>";
      echo "<br>";
    //   echo "<img>".$row['imagename']."</0>";
    

    }

  }
  else {
    echo "Add Some Logs !";
  }

  $conn->close();

?>

      
      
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


