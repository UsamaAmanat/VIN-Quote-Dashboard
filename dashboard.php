<?php
 


    $currentPage = 'Dashboard';
    include("header.php");
?>
    
    <!-- Main content -->
    <div class="content"> 
      <!-- Small boxes (Stat box) -->
    <a href="./queries.php"><button class="btn btn-primary btn-lg">Queries With VIN</button></a>
    <a href="./querieswv.php"><button class="btn btn-primary btn-lg">Queries Without VIN</button></a>
    <a href="./logout.php"><button class="btn btn-secondary  btn-lg">Logout</button></a>

    <!-- /.content --> 
    
    </div>
    <?php
    $currentPage = 'reviews';
    include("footer.php");
?>

