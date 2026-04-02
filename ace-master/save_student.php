<?php
// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "it_institute"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Data Reaceive
    $name       = $_POST['student_name'] ?? '';
    $father     = $_POST['father_name'] ?? '';
    $mother     = $_POST['mother_name'] ?? '';
    $email      = $_POST['student_email'] ?? '';
    $dob        = $_POST['dob'] ?? '';
    $religion   = $_POST['religion'] ?? '';
    $phone      = $_POST['student_phone'] ?? '';
    $present    = $_POST['student_present_address'] ?? '';
    $permanent  = $_POST['student_permanent_address'] ?? '';
    $exam       = $_POST['exam_name'] ?? '';
    $year       = $_POST['passing_year'] ?? '';
    $cgpa       = $_POST['student_cgpa'] ?? '';
    $course     = $_POST['course_name'] ?? '';
    
    // Pic upload logic
    $target_dir = "uploads/students/";
    
    // Folder Create
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Pic Name unique
    $photo_name = time() . "_" . basename($_FILES["student_photo"]["name"]);
    $target_file = $target_dir . $photo_name;
    $student_photo = ""; // Default

    // Pic upload check
    if (isset($_FILES["student_photo"]) && $_FILES["student_photo"]["error"] == 0) {
        if (move_uploaded_file($_FILES["student_photo"]["tmp_name"], $target_file)) {
            $student_photo = $target_file;
 

        } else {
            // Error pic
            echo "Error logic: File could not be moved. Check folder permissions.";
            print_r($_FILES['student_photo']); 
            die();
        }
    } else {
        // no photo receive
        echo "Error logic: No photo received from form. Error Code: " . $_FILES['student_photo']['error'];
        die();
    }

    //  SQL Query
    $sql = "INSERT INTO students (fullname, father_name, mother_name, email, dob, religion, phone, present_address, permanent_address, exam_name, passing_year, cgpa, course_name, student_photo) 
            VALUES ('$name', '$father', '$mother', '$email', '$dob', '$religion', '$phone', '$present', '$permanent', '$exam', '$year', '$cgpa', '$course', '$student_photo')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Success: Student Information with Photo Saved!');
                window.location.href='index.php'; 
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
