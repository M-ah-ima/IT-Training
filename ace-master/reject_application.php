<?php
include('db_connect.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // SQL কুয়েরি: স্ট্যাটাস 'Rejected' করা
    $sql = "UPDATE students SET status='Rejected' WHERE id = $id";
    
    if(mysqli_query($conn, $sql)){
        // সফল হলে রেড মেসেজ সহ আগের পেজে ফেরত পাঠানো
        header("Location: pending-application.php?status=rejected");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
