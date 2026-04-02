<?php
session_start();
$conn = new mysqli("localhost", "root", "", "it_institute");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $admin_id = $_SESSION['admin_id']; // আপনার সেশন অনুযায়ী ID দিন

    // ১. প্রথমে চেক করুন পুরনো পাসওয়ার্ড ঠিক আছে কি না
    $sql = "SELECT password FROM admins WHERE id = '$admin_id'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if ($row['password'] == $old_pass) {
        // ২. পাসওয়ার্ড আপডেট করুন
        $update_sql = "UPDATE admins SET password = '$new_pass' WHERE id = '$admin_id'";
        if ($conn->query($update_sql)) {
            echo "<script>alert('Password updated successfully!'); window.location='profile.php';</script>";
        }
    } else {
        echo "<script>alert('Old password did not match!'); window.location='profile.php';</script>";
    }
}
?>
