<?php
// ১. ডাটাবেজ কানেকশন
$conn = new mysqli("localhost", "root", "", "it_institute");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM students WHERE id = $id";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
} else {
    header("Location: admission-list.php");
    exit();
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="page-header">
            <h1>Edit Student: <?php echo $row['fullname']; ?></h1>
        </div>

        <form action="update_student.php" method="POST" enctype="multipart/form-data">
            <!-- হিডেন আইডি (ডাটাবেজ আপডেট করার জন্য লাগবে) -->
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="row">
                <div class="col-md-4">
                    <label>Student Name:</label>
                    <input type="text" name="student_name" value="<?php echo $row['fullname']; ?>" class="form-control" required />
                </div>
                <div class="col-md-4">
                    <label>Phone Number:</label>
                    <input type="text" name="student_phone" value="<?php echo $row['phone']; ?>" class="form-control" required />
                </div>
                <div class="col-md-4">
                    <label>Course Name:</label>
                    <select name="course_name" class="form-control">
                        <option value="Web Development" <?php if($row['course_name'] == 'Web Development') echo 'selected'; ?>>Web Development</option>
                        <option value="Graphic Design" <?php if($row['course_name'] == 'Graphic Design') echo 'selected'; ?>>Graphic Design</option>
                        <option value="Digital Marketing" <?php if($row['course_name'] == 'Digital Marketing') echo 'selected'; ?>>Digital Marketing</option>
                    </select>
                </div>
            </div>

            <div class="row" style="margin-top: 20px;">
                <div class="col-md-4">
                    <label>Current Photo:</label><br>
                    <img src="<?php echo $row['student_photo']; ?>" width="100" style="border: 1px solid #ddd; border-radius: 5px;"><br><br>
                    <label>Change Photo (Optional):</label>
                    <input type="file" name="student_photo" class="form-control" />
                </div>
            </div>

            <div style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">Update Information</button>
                <a href="admission-list.php" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</div>
