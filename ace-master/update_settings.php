<?php
// ১. ডাটাবেজ কানেকশন
$conn = new mysqli("localhost", "root", "", "it_institute");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ২. ফরম থেকে ডাটা রিসিভ করা
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $site_name = $_POST['site_name'];
    $contact_email = $_POST['contact_email'];
    $new_password = $_POST['new_password'];

    // ৩. পাসওয়ার্ড আপডেট করার লজিক (যদি নতুন পাসওয়ার্ড দেওয়া হয়)
    if (!empty($new_password)) {
        // এখানে আপনার এডমিন আইডি অনুযায়ী আপডেট হবে (যেমন ID = 1)
        $sql = "UPDATE admins SET password='$new_password', email='$contact_email' WHERE id=1";
    } else {
        // শুধু ইমেইল বা নাম আপডেট হবে
        $sql = "UPDATE admins SET email='$contact_email' WHERE id=1";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Settings updated successfully!');
                window.location.href='settings.php';
              </script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$conn->close();
?>
