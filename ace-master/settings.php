<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Settings - Training IT Institute</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- আপনার আগের ফাইল থেকে CSS লিঙ্কগুলো এখানে দিন (যেমন নিচে দেওয়া হলো) -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/font-awesome/4.5.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />
</head>

<body class="no-skin">
    <!-- Navbar এখানে ইনক্লুড করতে পারেন অথবা সরাসরি কোড দিতে পারেন -->
    <div class="main-content">
        <div class="main-content-inner">
            <div class="page-content">
                <div class="page-header">
                    <h1>System Settings <small><i class="ace-icon fa fa-angle-double-right"></i> Update Your Information</small></h1>
                </div>

                <div class="row">
                    <div class="col-xs-12">
                        <!-- সেটিংস ফরম -->
                        <form class="form-horizontal" action="update_settings.php" method="POST">
                            
                            <h3 class="header smaller lighter blue">General Information</h3>
                            <div class="form-group">
                                <label class="col-sm-3 control-label no-padding-right"> Institute Name </label>
                                <div class="col-sm-9">
                                    <input type="text" name="site_name" value="Training IT Institute" class="col-xs-10 col-sm-5" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-3 control-label no-padding-right"> Contact Email </label>
                                <div class="col-sm-9">
                                    <input type="email" name="contact_email" value="admin@it-institute.com" class="col-xs-10 col-sm-5" />
                                </div>
                            </div>

                            <h3 class="header smaller lighter red">Security Settings</h3>
                            <div class="form-group">
                                <label class="col-sm-3 control-label no-padding-right"> New Password </label>
                                <div class="col-sm-9">
                                    <input type="password" name="new_password" placeholder="Leave blank to keep current password" class="col-xs-10 col-sm-5" />
                                </div>
                            </div>

                            <div class="clearfix form-actions">
                                <div class="col-md-offset-3 col-md-9">
                                    <button class="btn btn-info" type="submit">
                                        <i class="ace-icon fa fa-check bigger-110"></i> Save Changes
                                    </button>
                                    &nbsp; &nbsp;
                                    <button class="btn" type="reset">
                                        <i class="ace-icon fa fa-undo bigger-110"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.page-content -->
        </div>
    </div>
</body>
</html>
