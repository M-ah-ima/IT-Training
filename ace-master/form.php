<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta charset="utf-8" />
    <title>Dashboard - Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="assets/css/bootstrap-datepicker3.min.css" />
    <link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />
    <style>
        body { background-color: whitesmoke; }
        .form-section-title { color:red; margin-top: 30px; margin-bottom: 20px; text-align: center; font-weight: bold; }
    </style>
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
								<a href="#">Home</a>
							</li>
						<li>
								<i class="ace-icon fa fa-home home-icon"></i>
								<a href="students.html">Students</a>
							</li>
						
						</ul><!-- /.breadcrumb -->
</div>
</div>
</div>
 
 <!-- /.main-container -->
            <div class="page-content">
                
                <h2 class="form-section-title">Personal Information:</h2>
                
               <form class="form-horizontal" action="save_student.php" method="POST" enctype="multipart/form-data">
              


                    <!-- 1st Line Name, Father's Name, Mother's Name -->
                    <div style="display: flex; gap: 30px; margin-bottom: 20px;">
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Name:</label>
                            <input type="text" name="student_name" placeholder="Your Name" style="width: 100%; height: 35px;" class="form-control" />
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Father's Name:</label>
                            <input type="text" name="father_name" placeholder="Father Name" style="width: 100%; height: 35px;" class="form-control" />
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Mother's Name:</label>
                            <input type="text" name="mother_name" placeholder="Mother Name" style="width: 100%; height: 35px;" class="form-control" />
                        </div>
                    </div>

                    <!-- 2nd Line: E-mail, DOB, Religion -->
                    <div style="display: flex; gap: 30px; margin-bottom: 25px;">
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">E-mail:</label>
                            <input type="email" name="student_email" placeholder="Enter email" style="width: 100%; height: 35px;" class="form-control" />
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">DOB:</label>
                            <div class="input-group" style="width: 100%;">
                                <input class="form-control date-picker" type="text" name="dob" data-date-format="dd-mm-yyyy" placeholder="dd-mm-yyyy" style="height: 35px;" />
                                <span class="input-group-addon" style="height: 35px;"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <div style="flex: 1;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Religion:</label>
                            <select name="religion" class="form-control" style="width: 100%; height: 35px;">
                                <option value="I">Islam</option>
                                <option value="H">Hinduism</option>
                                <option value="C">Christianity</option>
                                <option value="B">Buddhism</option>
                            </select>
                        </div>
                    </div>
<h2 class="form-section-title">Contact Information:</h2>

<!-- 3rd Line: Phone, Present Address এবং Permanent Address -->
<div style="display: flex; gap: 30px; margin-bottom: 20px;">
    <!-- Phone Field -->
    <div style="flex: 1;"> 
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Phone:</label>
        <div class="input-group" style="width: 100%;">
            <span class="input-group-addon"><i class="fa fa-phone"></i></span>
            <input class="form-control input-mask-phone" type="text" name="student_phone" placeholder="Your Number" style="height: 35px;" />
        </div>
    </div>

    <!-- Present Address Field -->
    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Present Address:</label>
        <input type="text" name="student_present_address" placeholder="Full Address" style="width: 100%; height: 35px;" class="form-control" />
    </div>

    <!-- Permanent Address Field -->
    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Permanent Address:</label>
        <input type="text" name="student_permanent_address" placeholder="Full Address" style="width: 100%; height: 35px;" class="form-control" />
    </div>
</div>
            <h2 class="form-section-title">Academic Information:</h2>
            <!-- 4th Line: Exam Name, Passing Year, GPA -->
<div style="display: flex; gap: 30px; margin-bottom: 20px;">
    <!-- Exam Name -->
    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Exam Name:</label>
        <select name="exam_name" class="form-control" style="width: 100%; height: 35px;">
            
            <option value="SSC">SSC / Equivalent</option>
            <option value="HSC">HSC / Equivalent</option>
            <option value="Diploma">Diploma</option>
            <option value="Honours">Honours</option>
             <option value="Others">Others</option>
        </select>
    </div>

    <!-- Passing Year -->

    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Passing Year:</label>
        <input type="number" name="passing_year" placeholder="YYYY" style="width: 100%; height: 35px;" class="form-control" />
    </div>
    <!-- Result/GPA -->
    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">GPA / CGPA:</label>
        <input type="text" name="student_cgpa" placeholder="0.00" style="width: 100%; height: 35px;" class="form-control" />
    </div>
</div>

<h2 class="form-section-title">Academic & Media Information:</h2>
<!--  Course, Student Photo -->
<div style="display: flex; gap: 30px; margin-bottom: 20px;">
    <div style="flex: 1;">
    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Student Photo:</label>
    <input type="file" name="student_photo" class="form-control" style="width: 100%; height: 35px;" required />
</div>

    <!-- Course Selection -->
    <div style="flex: 1;">
        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Select Course:</label>
        <select name="course_name" class="form-control" style="width: 100%; height: 35px;" required>
            <option value="">-- Select Course --</option>
            <option value="Web Development">Web Development</option>
            <option value="Graphic Design">Graphic Design</option>
            <option value="Digital Marketing">Digital Marketing</option>
        </select>
    </div>

    <!-- blank place balance -->
    <div style="flex: 1;"></div>
</div>

<!-- Submit Button -->
<div class="clearfix form-actions" style="background-color: transparent; border-top: none; text-align: center;">
    <button class="btn btn-info" type="submit" style="border-radius: 5px;">
        <i class="ace-icon fa fa-check bigger-110"></i>
        Submit Information
    </button>
</div>
                </form>

            </div><!-- /.page-content -->
        </div>
    </div><!-- /.main-content -->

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
<script src="assets/js/jquery-2.1.4.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/ace-elements.min.js"></script>
<script src="assets/js/ace.min.js"></script>
<script src="assets/js/bootstrap-datepicker.min.js"></script>

<script src="assets/js/script.js"></script>

    </body>
    </html>