<?php
session_start();
$conn = new mysqli("localhost", "root", "", "it_institute");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // আপনার লগইন ফর্মে input-এর name যা দেওয়া আছে (username বা email)
    $user_email = $_POST['username']; // 
    $user_pass = $_POST['password'];

    // Data Search
    $sql = "SELECT * FROM users WHERE email = '$user_email' AND password = '$user_pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Login Safe
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['fullname'];
        
        echo "<script>
                alert('Login Successful! Welcome " . $row['fullname'] . "');
                window.location.href='form.php'; 
              </script>";
    } else {
        // Login Fail
        echo "<script>
                alert('Invalid Email or Password!');
                window.history.back();
              </script>";
    }
}
$conn->close();
?>
