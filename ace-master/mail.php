<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title>Inbox - Training IT Institute</title>

		<meta name="description" content="Mailbox with tabbed area" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />
		<link rel="stylesheet" href="assets/css/ace-skins.min.css" />
		<link rel="stylesheet" href="assets/css/ace-rtl.min.css" />

		<!-- ace settings handler -->
		<script src="assets/js/ace-extra.min.js"></script>
	</head>

	<body class="no-skin">
		<div id="navbar" class="navbar navbar-default ace-save-state">
			<div class="navbar-container ace-save-state" id="navbar-container">
				<div class="navbar-header pull-left">
					<a href="index.php" class="navbar-brand">
						<small><i class="fa fa-laptop"></i> Training IT Institute</small>
					</a>
				</div>

				<div class="navbar-buttons navbar-header pull-right" role="navigation">
					<ul class="nav ace-nav">
						<li class="light-green dropdown-modal">
							<a data-toggle="dropdown" href="#" class="dropdown-toggle">
								<img class="nav-user-photo" src="assets/images/avatars/user.jpg" alt="Jason's Photo" />
								<span class="user-info"><small>Welcome,</small> Jason</span>
								<i class="ace-icon fa fa-caret-down"></i>
							</a>
							<ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
								<li><a href="#"><i class="ace-icon fa fa-cog"></i> Settings</a></li>
								<li><a href="#"><i class="ace-icon fa fa-user"></i> Profile</a></li>
								<li class="divider"></li>
								<li><a href="log_out.php"><i class="ace-icon fa fa-power-off"></i> Logout</a></li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>

		<div class="main-container ace-save-state" id="main-container">
			<div id="sidebar" class="sidebar responsive ace-save-state">
				<ul class="nav nav-list">
					<li>
						<a href="index.php">
							<i class="menu-icon fa fa-tachometer"></i>
							<span class="menu-text"> Dashboard </span>
						</a>
						<b class="arrow"></b>
					</li>

					<li class="active">
						<a href="mail.php">
							<i class="menu-icon fa fa-envelope"></i>
							<span class="menu-text"> Mailbox </span>
						</a>
						<b class="arrow"></b>
					</li>
				</ul>

				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i id="sidebar-toggle-icon" class="ace-icon fa fa-angle-double-left ace-save-state"></i>
				</div>
			</div>

			<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs ace-save-state" id="breadcrumbs">
						<ul class="breadcrumb">
							<li><i class="ace-icon fa fa-home home-icon"></i> <a href="index.php">Home</a></li>
							<li class="active">Mailbox</li>
						</ul>
					</div>

					<div class="page-content">
						<div class="page-header">
							<h1>
								Mailbox
								<small><i class="ace-icon fa fa-angle-double-right"></i> Send & Manage Emails</small>
							</h1>
						</div>

						<div class="row">
							<div class="col-xs-12">
								<div class="tabbable">
									<ul class="nav nav-tabs" id="myTab">
										<li class="active">
											<a data-toggle="tab" href="#inbox">
												<i class="green ace-icon fa fa-inbox bigger-120"></i> Inbox
											</a>
										</li>
										<li>
											<a data-toggle="tab" href="#sent">
												<i class="blue ace-icon fa fa-send bigger-120"></i> Sent
											</a>
										</li>
									</ul>

									<div class="tab-content">
										<div id="inbox" class="tab-pane fade in active">
											<button class="btn btn-sm btn-success" data-toggle="modal" data-target="#composeModal">
												<i class="ace-icon fa fa-pencil-square-o"></i> Compose New Mail
											</button>
											<hr />
											<table class="table table-striped table-bordered table-hover">
												<thead>
													<tr>
														<th>Sender</th>
														<th>Subject</th>
														<th>Date</th>
														<th>Action</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td>Student: Rahul Khan</td>
														<td>Leave Application</td>
														<td>27 Mar 2026</td>
														<td><button class="btn btn-xs btn-info"><i class="fa fa-eye"></i></button></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Compose Mail Modal -->
		<div id="composeModal" class="modal fade" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal">&times;</button>
						<h4 class="modal-title">Write New Email</h4>
					</div>
					<form action="send_mail.php" method="POST">
						<div class="modal-body">
							<div class="form-group">
								<label>To (Email):</label>
								<input type="email" name="to" class="form-control" placeholder="student@example.com" required>
							</div>
							<div class="form-group">
								<label>Subject:</label>
								<input type="text" name="subject" class="form-control" placeholder="Subject" required>
							</div>
							<div class="form-group">
								<label>Message:</label>
								<textarea name="message" class="form-control" rows="5"></textarea>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" name="send" class="btn btn-primary">Send Email</button>
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- basic scripts -->
		<script src="assets/js/jquery-2.1.4.min.js"></script>
		<script src="assets/js/bootstrap.min.js"></script>
		<script src="assets/js/ace-elements.min.js"></script>
		<script src="assets/js/ace.min.js"></script>
	</body>
</html>
