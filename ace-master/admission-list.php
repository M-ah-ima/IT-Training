<?php include('header.php'); ?>
<?php include('db_connect.php'); ?>

<div class="main-content">
    <div class="main-content-inner">
        <div class="page-content">
            <div class="page-header">
                <h1>
                    Admission
                    <small>
                        <i class="ace-icon fa fa-angle-double-right"></i>
                        Approved Students List
                    </small>
                </h1>
            </div>

            <div class="row">
                <div class="col-xs-12">
                    <table id="simple-table" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="center">SL</th>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th class="center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                            // এখানে শুধু 'Approved' স্ট্যাটাসওয়ালা স্টুডেন্টদের আনা হচ্ছে
                            $sql = "SELECT * FROM students WHERE status = 'Approved'";
                            $result = mysqli_query($conn, $sql);
                            $sl = 1;

                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) { 
                            ?>
                            <tr>
                                <td class="center"><?php echo $sl++; ?></td>
                                <td><?php echo $row['fullname']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td>
                                    <span class="label label-sm label-success">
                                        <i class="ace-icon fa fa-check"></i> Approved
                                    </span>
                                </td>
                                <td class="center">
                                    <div class="btn-group">
                                        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-xs btn-info" title="Edit">
                                            <i class="ace-icon fa fa-pencil bigger-120"></i>
                                        </a>
                                        <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-xs btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                            <i class="ace-icon fa fa-trash-o bigger-120"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                                echo "<tr><td colspan='5' class='center'>কোনো অনুমোদিত স্টুডেন্ট পাওয়া যায়নি।</td></tr>";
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
