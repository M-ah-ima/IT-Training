<!-- প্রোফাইল সেকশন -->
<div class="row">
    <div class="col-xs-12 col-sm-4 center">
        <!-- প্রোফাইল পিকচার -->
        <span class="profile-picture">
            <img class="editable img-responsive" alt="Admin" src="assets/images/avatars/profile-pic.jpg" />
        </span>
        <div class="space-4"></div>
        <div class="width-80 label label-info label-xlg arrowed-in arrowed-in-right">
            <div class="inline position-relative">
                <span class="white">Admin Name</span>
            </div>
        </div>
    </div>

    <div class="col-xs-12 col-sm-8">
        <h4 class="blue">
            <span class="middle"><i class="fa fa-key"></i> Change Password</span>
        </h4>

        <!-- পাসওয়ার্ড পরিবর্তনের ফরম -->
        <form action="update_password.php" method="POST" class="form-horizontal">
            <div class="form-group">
                <label class="col-sm-3 control-label no-padding-right">Current Password</label>
                <div class="col-sm-9">
                    <input type="password" name="old_pass" placeholder="Old Password" class="col-xs-10 col-sm-5" required />
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-3 control-label no-padding-right">New Password</label>
                <div class="col-sm-9">
                    <input type="password" name="new_pass" placeholder="New Password" class="col-xs-10 col-sm-5" required />
                </div>
            </div>

            <div class="clearfix form-actions">
                <div class="col-md-offset-3 col-md-9">
                    <button class="btn btn-info" type="submit">
                        <i class="ace-icon fa fa-check bigger-110"></i> Update Password
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
