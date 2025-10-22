<?php
 session_start();
 if(!empty($_SESSION["userId"])) {
   // header("Location: dashboard.php");
 } else {
   header("Location: index.php");
 }

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>CTC Panel</title>
<!-- Tell the browser to be responsive to screen width -->
<meta name="viewport" content="width=device-width, minimum-scale=1, maximum-scale=1" />

<!-- v4.0.0-alpha.6 -->
<link rel="stylesheet" href="dist/bootstrap/css/bootstrap.min.css">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

<!-- Theme style -->
<link rel="stylesheet" href="dist/css/style.css">
<link rel="stylesheet" href="dist/css/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="dist/css/et-line-font/et-line-font.css">
<link rel="stylesheet" href="dist/css/themify-icons/themify-icons.css">

<link rel="stylesheet" href="dist/plugins/datatables/css/dataTables.bootstrap.min.css">
<!-- Chartist CSS --><link rel="stylesheet" href="dist/plugins/summernote/summernote-bs4.css">
<link rel="stylesheet" href="dist/plugins/chartist-js/chartist.min.css">
<link rel="stylesheet" href="dist/plugins/chartist-js/chartist-init.css">
<link rel="stylesheet" href="dist/plugins/chartist-js/chartist-plugin-tooltip.css">

<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
<![endif]-->

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper boxed-wrapper">
  <header class="main-header"> 
    <!-- Logo --> 
    <a href="dashboard.php" class="logo blue-bg"> 
    <!-- mini logo for sidebar mini 50x50 pixels --> 
    <span class="logo-mini">CTC </span> 
    <!-- <span class="logo-mini"><img src="dist/img/logo-n.png" alt=""></span>  -->
    <!-- logo for regular state and mobile devices --> 
    <span class="logo-lg">CTC PORTAL</span> </a> 
    <!-- <span class="logo-lg"><img src="dist/img/logo.png" alt=""></span> </a>  -->
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar blue-bg navbar-static-top"> 
      <!-- Sidebar toggle button-->
      <ul class="nav navbar-nav pull-left">
        <li><a class="sidebar-toggle" data-toggle="push-menu" href=""></a> </li>
      </ul>
      <div class="pull-left search-box">
        </div>
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          
         
          <li class="dropdown user user-menu p-ph-res"> <a href="#" class="dropdown-toggle" data-toggle="dropdown">  <span class="hidden-xs">Hye , Admin</span> </a>
            <ul class="dropdown-menu">
          
              <li role="separator" class="divider"></li>
              <li><a href="logout.php"><i class="fa fa-power-off"></i> Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <aside class="main-sidebar"> 
    <div class="sidebar"> 
     <ul class="sidebar-menu" data-widget="tree">

        <!-- <li class="<?php if($currentPage == "Dashboard"){echo "active";} ?> "> <a href="dashboard.php"> <i class="fa fa-dashboard"></i> <span>Dashboard</span> <span class="pull-right-container">  </span> </a>
        </li> -->
        <li class="<?php if($currentPage == "Queries"){echo "active";} ?> "> <a href="queries.php"> <i class="fa  fa-envelope"></i> <span>Queries with VIN</span> <span class="pull-right-container"> </span> </a>
        </li>
        <li class="<?php if($currentPage == "QueriesWV"){echo "active";} ?> "> <a href="querieswv.php"> <i class="fa  fa-envelope"></i> <span>Queries without VIN</span> <span class="pull-right-container"> </span> </a>
        </li>
        <li class=" "> <a href="logout.php"> <i class="fa fa-power-off"></i> <span>Logout</span> <span class="pull-right-container">  </span> </a>
        </li>
       
      </ul>
    </div>
    <!-- /.sidebar --> 
  </aside>
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper"> 
    <!-- Content Header (Page header) -->
    <div class="content-header sty-one">
      <h1>Dashboard</h1>
      <!-- <ol class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li><i class="fa fa-angle-right"></i> <?php echo $currentPage ?></li>
      </ol> -->
    </div>