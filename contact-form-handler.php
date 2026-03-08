<?php
/*if ($_SERVER["REQUEST_METHOD"] == "POST") {
   $name = $_POST['username'];
   $email = $_POST['email'];
   $message = $_POST['message'];
   $to = 'info@enrichbiz.ai';
   $subject = 'Customer Inquiry';
   $headers = 'From: info@enrichbiz.ai';

   $body = "From: $name\n E-Mail: $email\n Message:\n $message";

   if (mail($to, $subject, $body, $headers)) {
       header("Location: thankyou.html");
       exit();
   } else {
       echo '<p>Something went wrong, go back and try again!</p>';
   }
 }*/



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $message = $_POST['message'];
    $to = 'info@enrichbiz.ai';
    $subject = 'Customer Inquiry';
    $headers = "From: info@enrichbiz.ai\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $body = "From: $name\nE-Mail: $email\nMessage:\n$message";

    if (mail($to, $subject, $body, $headers)) {
        header("Location: thankyou.html");
        exit();
    } else {
        error_log("Mail failed to send to $to with subject $subject");
        echo '<p>Something went wrong, go back and try again!</p>';
    }
}
?>