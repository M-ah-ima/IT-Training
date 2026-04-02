<?php
// 1. Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "it_institute";

$conn = new mysqli($servername, $username, $password, $dbname);

// Connection Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2.Database Receiver
    $name  = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $pass  = $_POST['password'] ?? ''; 

    // ৩. Pic Upload
    $target_dir = "uploads/";
    
    // Upload Folder
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Picture Uniue Id
    $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
        
        // ৪. SQL Query
        $sql = "INSERT INTO users (fullname, email, phone, profile_pic, password) 
                VALUES ('$name', '$email', '$phone', '$target_file', '$pass')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Registration Successful!');
                    window.location.href='new-admission.php';
                  </script>";
        } else {
            // Email Error
            if ($conn->errno == 1062) {
                echo "<script>alert('Error: This Email is already registered!'); window.history.back();</script>";
            } else {
                echo "Error: " . $conn->error;
            }
        }
    } else {
        echo "<script>alert('Error: Profile picture could not be uploaded.'); window.history.back();</script>";
    }
}

$conn->close();
?>
