<?php
include('db_connect.php'); 

// ফাইলগুলো ইনক্লুড করা
require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // ১. স্টুডেন্টের তথ্য খুঁজে বের করা
    $fetch_user = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
    
    if(mysqli_num_rows($fetch_user) > 0) {
        $user_data = mysqli_fetch_assoc($fetch_user);
        
        $student_name = isset($user_data['name']) ? $user_data['name'] : "Student"; 
        $student_email = $user_data['email'];

        // ২. ডাটাবেসে স্ট্যাটাস আপডেট করা
        if(mysqli_query($conn, "UPDATE students SET status='Approved' WHERE id = $id")){
            
            // ৩. ইমেইল পাঠানো শুরু
            $mail = new PHPMailer(true);
            
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mahimamasum31@gmail.com'; 
                $mail->Password   = 'eaxp jyeb ptrw pjos';      
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom('mahimamasum31@gmail.com', 'Training IT Institute');
                $mail->addAddress($student_email, $student_name);

                $mail->isHTML(true);
                $mail->Subject = 'Admission Approved - অভিনন্দন!';
                
                // ছবির একটি সচল লিঙ্ক (এটি এখন ইমেইলে দেখা যাবে)
                $imageUrl = "https://i.ibb.co"; 

                // Decorative HTML Body
                $mail->Body = "
                    <div style='max-width: 600px; margin: 0 auto; font-family: Arial, sans-serif; border: 1px solid #e0e0e0; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                        
                        <!-- টপ ব্যানার ইমেজ -->
                        <div style='text-align: center; background-color: #f8f9fa;'>
                            <img src='$imageUrl' alt='Success Banner' style='width: 100%; max-width: 600px; display: block;'>
                        </div>

                        <!-- কন্টেন্ট এরিয়া -->
                        <div style='padding: 30px; text-align: center; background-color: #ffffff;'>
                            <h1 style='color: #27ae60; margin-bottom: 10px;'>অভিনন্দন, $student_name!</h1>
                            <p style='font-size: 18px; color: #34495e; line-height: 1.6;'>আপনার অ্যাডমিশন আবেদনটি সফলভাবে <b>Approved</b> করা হয়েছে।</p>
                            
                            <p style='color: #7f8c8d; font-size: 14px; margin-bottom: 30px;'>আমাদের লার্নিং কমিউনিটিতে আপনাকে স্বাগতম। আপনার উজ্জ্বল ভবিষ্যৎ কামনায় আমরা সবসময় আপনার পাশে আছি।</p>

                            <!-- সুন্দর বাটন -->
                            <a href='http://localhost/Ace/Ace-master/index.php' style='display: inline-block; background-color: #27ae60; color: #ffffff; padding: 15px 35px; text-decoration: none; border-radius: 30px; font-weight: bold; font-size: 16px;'>ড্যাশবোর্ডে লগইন করুন</a>
                        </div>

                        <!-- ফুটার -->
                        <div style='background-color: #f9f9f9; padding: 20px; text-align: center; border-top: 1px solid #eeeeee;'>
                            <p style='color: #95a5a6; font-size: 12px; margin: 0;'>© 2026 Training IT Institute. All rights reserved.</p>
                        </div>
                    </div>
                ";

                $mail->send();
            } catch (Exception $e) { }

            header("Location: pending-application.php?status=approved");
            exit();
        }
    } else {
        echo "স্টুডেন্ট পাওয়া যায়নি!";
    }
} else {
    echo "কোনো আইডি পাওয়া যায়নি!";
}
?>

