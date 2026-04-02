<?php
$conn = new mysqli("localhost", "root", "", "it_institute");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id     = $_POST['id'];
    $name   = $_POST['student_name'];
    $phone  = $_POST['student_phone'];
    $course = $_POST['course_name'];

    // ছবি পরিবর্তনের লজিক
    if (!empty($_FILES["student_photo"]["name"])) {
        $target_dir = "uploads/students/";
        $photo_name = time() . "_" . basename($_FILES["student_photo"]["name"]);
        $target_file = $target_dir . $photo_name;
        
        move_uploaded_file($_FILES["student_photo"]["tmp_name"], $target_file);
        
        $sql = "UPDATE students SET fullname='$name', phone='$phone', course_name='$course', student_photo='$target_file' WHERE id=$id";
    } else {
        $sql = "UPDATE students SET fullname='$name', phone='$phone', course_name='$course' WHERE id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Student data updated successfully!'); window.location.href='admission-list.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
