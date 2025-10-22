<?php
    $currentPage = 'QueriesWV';
    include("header.php");

    

    ?>

  

 
  
    

    
    <!-- Main content -->
 <!-- Main content -->
 <div class="content">
      <div class="info-box">
      <!-- <h4 class="text-black">Data Export</h4>
      <p>Export data to Copy, CSV, Excel, PDF & Print</p> -->
      <div class="table-responsive">
                  <table id="example2" class="table table-bordered table-hover" data-name="cool-table">
                    <thead>
                      <tr>
                      
                        <th>Logs</th>
                        <th>Photos</th>
                        <th>Delete</th>
                        <th>ID </th>
                        <th>VinNumber</th>
                        <th>Maker</th>
                        <th>Year</th>
                        <th>Model</th>
                        <th>Engine</th>
                        <th>Style</th>
                        <th>MadeIn</th>
                        <th>Miles</th>
                        <th>ZipCode</th>
                        <th>AnyRepairs</th>
                        <th>RepairCost</th>
                        <th>Payoff</th>
                        <th>Payoff Amount</th>
                        <th>PreviousDamageHistory</th>
                        <th>ReplacingVehicle</th>
                        <th>VehicleDescription</th>
                        <th>Images</th>
                        <th>FirstName</th>
                        <th>LastName</th>
                        <th>Email</th>
                        <th>Phone</th>

                      </tr>
                    </thead>
                    <tbody>

                  <?php

                    if(isset($_POST['delquery'])){
                                        
                      require_once('dbcon.php');
                      // Check connection
                      if ($conn->connect_error) {
                          die("Connection failed: " . $conn->connect_error);
                      }

                      $delid =$_POST['delid'];

                      $sql = "DELETE FROM `data` WHERE Id = '$delid' ";
                    
                      if ($conn->query($sql) === TRUE) {
                        echo "Record Deleted successfully";
                        // $uid = $_POST['uid'];
                        // echo $uid;
                      } else {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                      }
                    
                      

                    }



                  ?>



                    <?php

                      require_once('dbcon.php');
                      // Check connection
                      if ($conn->connect_error) {
                          die("Connection failed: " . $conn->connect_error);
                      }

                      $sql = "SELECT * FROM data where VinNumber = 'N/A'";
                      $result = $conn->query($sql);


                      if ($result->num_rows > 0) {
                        // output data of each row
                        while($row = $result->fetch_assoc()) {

                          echo  "<tr>";
                          ?>

                          <form action="logs.php" method="POST">
                          <input type="hidden" value="<?php echo $row["Id"]  ?>" name="uid">
                          <td><a href="logs.php"><input type="submit" value="Add Logs" class="label label-success" name="addlog"></a></td>
                          </form>
                          <form action="cpic.php" method="POST">
                          <input type="hidden" value="<?php echo $row["Id"]  ?>" name="uid">
                          <td><a href="cpic.php"><input type="submit" value="View Photos" class="label label-primary" name="addlog"></a></td>
                          </form>
                          <form method="POST">
                          <input type="hidden" name="delid" value="<?php echo $row["Id"]  ?>">
                          <td><a href="queries.php"><input type="submit" value="Delete Query " class="label label-danger" name="delquery"></a></td>
                          </form>
                          
                          <?php
                          echo "<td>" . $row["Id"] . "</td>";
                          echo "<td>" . $row["VinNumber"] . "</td>";
                          echo "<td>" . $row["Maker"] . "</td>";
                          echo "<td>" . $row["Year"] . "</td>";
                          echo "<td>" . $row["Model"] . "</td>";
                          echo "<td>" . $row["Engine"] . "</td>";
                          echo "<td>" . $row["Style"] . "</td>";
                          echo "<td>" . $row["MadeIn"] . "</td>";
                          echo "<td>" . $row["Miles"] . "</td>";
                          echo "<td>" . $row["ZipCode"] . "</td>";
                          echo "<td>" . $row["AnyRepairs"] . "</td>";
                          echo "<td>" . $row["RepairCost"] . "</td>";
                          echo "<td>" . $row["Payoff"] . "</td>";
                          echo "<td>" . $row["Payoff Amount"] . "</td>";
                          echo "<td>" . $row["PreviousDamageHistory"] . "</td>";
                          echo "<td>" . $row["ReplacingVehicle"] . "</td>";
                          echo "<td>" . $row["VehicleDescription"] . "</td>";
                          echo "<td>" . $row["Images"] . "</td>";
                          echo "<td>" . $row["FirstName"] . "</td>";
                          echo "<td>" . $row["LastName"] . "</td>";
                          echo "<td>" . $row["Email"] . "</td>";
                          echo "<td>" . $row["Phone"] . "</td>";

                          
                          echo  "</tr>";



                        }
                      } 
                      else {
                        echo "No Result Found";
                      }
                      ?>

                      
                      
              <?php $conn->close(); ?>
                      
                    </tfoot>
                  </table>
                  </div>
      </div>
      
    </div>
    <!-- /.content --> 
    </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs"></div>
    Copyright © 2021 CTC. All rights reserved..</footer>
</div>
<!-- ./wrapper --> 

<!-- jQuery 3 --> 
<script src="dist/js/jquery.min.js"></script> 

<!-- v4.0.0-alpha.6 --> 
<script src="dist/bootstrap/js/bootstrap.min.js"></script> 

<!-- template --> 
<script src="dist/js/niche.js"></script> 

<!-- DataTable --> 
<script src="dist/plugins/datatables/jquery.dataTables.min.js"></script> 
<script src="dist/plugins/datatables/dataTables.bootstrap.min.js"></script> 
<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': true,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : true
    })
  })
</script>

<script src="dist/plugins/table-expo/filesaver.min.js"></script>
<script src="dist/plugins/table-expo/xls.core.min.js"></script>
<script src="dist/plugins/table-expo/tableexport.js"></script>
<script>
$("table").tableExport({formats: ["xlsx","xls", "csv", "txt"],    });
</script>

</body>
</html>