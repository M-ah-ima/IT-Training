<?php
$conn = new mysqli("localhost", "root", "", "it_institute");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // প্রথমে ডাটাবেজ থেকে ছবির পাথ খুঁজে বের করা (যাতে ফাইলটিও কম্পিউটার থেকে ডিলিট হয়)
    $res = $conn->query("SELECT student_photo FROM students WHERE id = $id");
    $row = $res->fetch_assoc();
    if (!empty($row['student_photo']) && file_exists($row['student_photo'])) {
        unlink($row['student_photo']); // ফাইলটি ডিলিট করা
    }

    // ডাটাবেজ থেকে তথ্য ডিলিট করা
    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: admission-list.php"); // ডিলিট হওয়ার পর লিস্টে ফিরে যাবে
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
$conn->close();
?>
