<?php
session_start(); // সেশন শুরু করা

// ১. সব সেশন ডাটা মুছে ফেলা
session_unset(); 

// ২. সেশনটি পুরোপুরি ধ্বংস করা
session_destroy(); 

// ৩. লগইন পেজে পাঠিয়ে দেওয়া (আপনার লগইন ফাইলের নাম index.php হলে সেটি লিখুন)
header("Location: login.php"); 
exit();
?>
