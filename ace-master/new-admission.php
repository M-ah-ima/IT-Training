

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title>New Admission</title>

		<meta name="description" content="overview &amp; stats" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />

		<!-- page specific plugin styles -->
		 <link rel="stylesheet" href="assets/css/style.css" />

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/css/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />

		<!--[if lte IE 9]>
			<link rel="stylesheet" href="assets/css/ace-part2.min.css" class="ace-main-stylesheet" />
		<![endif]-->
		<link rel="stylesheet" href="assets/css/ace-skins.min.css" />
		<link rel="stylesheet" href="assets/css/ace-rtl.min.css" />

		<!--[if lte IE 9]>
		  <link rel="stylesheet" href="assets/css/ace-ie.min.css" />
		<![endif]-->

		<!-- inline styles related to this page -->

		<!-- ace settings handler -->
		<script src="assets/js/ace-extra.min.js"></script>

		<!-- HTML5shiv and Respond.js for IE8 to support HTML5 elements and media queries -->

		<!--[if lte IE 8]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
		<![endif]-->
		
	</head>
	
<body class="no-skin">
		<div id="navbar" class="navbar navbar-default          ace-save-state">
			<div class="navbar-container ace-save-state" id="navbar-container">
				<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
					<span class="sr-only">Toggle sidebar</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>
				</button>
				<style>
  body {
    background-color: black;
  }
</style>


				<div class="navbar-header pull-left">
					<a href="index.php" class="navbar-brand">
						<small>
							<i class="fa fa-laptop"></i>
							Training IT Institute
						</small>
					</a>
				</div>
        </div>
</div>
<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="index.php">Home</a>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="students.html">Students</a>
							</li>
							
							
						</ul><!-- /.breadcrumb -->
</div>
</div>
</div>

<div class="row">
					<div class="col-sm-10 col-sm-offset-1">
						<div class="login-container">
							<div class="center">
								<h1>
								
					<i class="ace-icon fa fa-sign-in" style="color: deepskyblue;"></i>




									<span class="red">Student</span>
									<span class="white" id="id-text2">Login</span>
								</h1>
								<h4 class="blue" id="id-company-text">&copy; Training IT Institute</h4>
							</div>

							<div class="space-6"></div>

							<div class="position-relative">
								<div id="login-box" class="login-box visible widget-box no-border">
									<div class="widget-body">
										<div class="widget-main">
											<h4 class="blacklist">
												<i class="ace-icon fa fa-user"></i>

												Please Enter Your Information
											</h4>

											<div class="space-6"></div>
										<div class="space-6"></div>
<form action="login_process.php" method="POST">
    <fieldset>
		<label class="block clearfix">
            <span class="block input-icon input-icon-right">
                <!-- Add"username"  -->
                <input type="email" name="email" class="form-control" placeholder="E-mail" required />
                <i class="ace-icon fa fa-lock"></i>
            </span>
        </label>

        <label class="block clearfix">
            <span class="block input-icon input-icon-right">
                <!-- Add"username"  -->
                <input type="text" name="username" class="form-control" placeholder="Username" autocomplete="off" />

                <i class="ace-icon fa fa-lock"></i>
            </span>
        </label>

        <label class="block clearfix">
            <span class="block input-icon input-icon-right">
                <!--  name="password"  -->
                <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="new-password" />

                <i class="ace-icon fa fa-lock"></i>
            </span>
        </label>

        <div class="space"></div>

        <div class="clearfix">
            <label class="inline">
                <input type="checkbox" class="ace" />
                <span class="lbl"> Remember Me</span>
            </label>

            <!-- type="submit" & name="login_btn" -->
            <button type="submit" name="login_btn" class="width-35 pull-right btn btn-sm btn-primary">
                <i class="ace-icon fa fa-key"></i>
                <span class="bigger-110">Login</span>
            </button>
			 
        </div>
		<!-- Login Button -->
<div class="space-4"></div>
<div class="center">
    <p class="white">Don't have an account?</p> 
    
    <div style="text-align: center; margin-top: 10px;"> 
        <a href="register.php" class="orange bolder">Create New Account</a>
    </div>
</div>


        <div class="space-4"></div>
    </fieldset>
</form>



<div class="footer">
				<div class="footer-inner">
					<div class="footer-content">
						<span class="bigger-120">
							<span class="blue bolder">Training IT Institute</span>
							All rights reserved &copy; 2013-2014
						</span>

						&nbsp; &nbsp;
						<span class="action-buttons">
							<a href="#">
								<i class="ace-icon fa fa-twitter-square light-blue bigger-150"></i>
							</a>

							<a href="#">
								<i class="ace-icon fa fa-facebook-square text-primary bigger-150"></i>
							</a>

							<a href="#">
								<i class="ace-icon fa fa-rss-square orange bigger-150"></i>
							</a>
						</span>
					</div>
				</div>
			</div>

			<a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
				<i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
			</a>
		</div>
 
 </body>
 </html>