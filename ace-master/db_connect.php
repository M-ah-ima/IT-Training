<?php
$servername = "localhost";
$username = "root"; // XAMPP এর ডিফল্ট ইউজার
$password = "";     // পাসওয়ার্ড সাধারণত ফাঁকা থাকে
$dbname = "it_institute"; // আপনার ডাটাবেস নাম

// কানেকশন তৈরি করা
$conn = mysqli_connect($servername, $username, $password, $dbname);

// কানেকশন চেক করা (ভুল হলে এরর দেখাবে)
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
