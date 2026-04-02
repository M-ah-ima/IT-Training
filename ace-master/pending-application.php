<?php include('header.php'); ?>
<?php include('db_connect.php'); // ডাটাবেস কানেকশন ফাইল ?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content">
            <div class="page-header">
                <h1>
                    Admission
                    <small>
                        <i class="ace-icon fa fa-angle-double-right"></i>
                        Pending Applications
                    </small>
                </h1>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <!-- সাকসেস/রিজেক্ট মেসেজ অংশ -->
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'rejected'): ?>
                        <div class="alert alert-danger">
                            <button type="button" class="close" data-dismiss="alert"><i class="ace-icon fa fa-times"></i></button>
                            <strong>আবেদনটি বাতিল করা হয়েছে!</strong>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($_GET['status']) && $_GET['status'] == 'approved'): ?>
                        <div class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert"><i class="ace-icon fa fa-times"></i></button>
                            <strong>আবেদনটি সফলভাবে অনুমোদন করা হয়েছে!</strong>
                        </div>
                    <?php endif; ?>

                    <!-- Table Start -->
                    <table id="simple-table" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="center">SL</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th class="center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            // ডাটাবেস থেকে শুধু 'Pending' স্টুডেন্টদের তথ্য আনা
                            $sql = "SELECT id, fullname, email FROM students WHERE status = 'Pending'";
                            $result = mysqli_query($conn, $sql);
                            $sl = 1;

                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) { 
                            ?>
                            <tr>
                                <td class="center"><?php echo $sl++; ?></td>
                                <td><?php echo $row['fullname']; ?></td>
                                <td>Web Development</td> 
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <span class="label label-sm label-warning">
                                        <i class="ace-icon fa fa-clock-o bigger-110"></i> Pending
                                    </span>
                                </td>
                                <td class="center">
                                    <div class="btn-group">
                                        <!-- Approve Button ডাইনামিক আইডি সহ -->
                                        <a href="approve_application.php?id=<?php echo $row['id']; ?>" class="btn btn-xs btn-success" title="Approve">
                                            <i class="ace-icon fa fa-check bigger-120"></i>
                                        </a>

                                        <!-- Reject Button ডাইনামিক আইডি এবং পপ-আপ সহ -->
                                        <a href="reject_application.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-xs btn-danger" 
                                           title="Reject" 
                                           onclick="return confirm('আপনি কি নিশ্চিত যে এই আবেদনটি বাতিল করতে চান?')">
                                            <i class="ace-icon fa fa-times bigger-120"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='6' class='center'>কোনো পেন্ডিং আবেদন পাওয়া যায়নি।</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
