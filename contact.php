<?php
/*if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company'];
    $name = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $to = "info@enrichbiz.ai";

    $email_body = "Name: $name\nEmail: $email\nPhone: $phone\n\n$message";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "CC: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    $headers .= "X-Priority: 1\r\n";

    mail($to, $company, $email_body, $headers);

    header("Location: thankyou.html");
    exit;
}*/


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $company = $_POST['company'];
    $name = $_POST['username'];
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $to = "info@enrichbiz.ai";

    $email_body = "Name: $name\nEmail: $email\nPhone: $phone\n\n$message";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "CC: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";
    $headers .= "X-Priority: 1\r\n";

    $subject = !empty($company) ? $company : "No Subject";

    if (mail($to, $subject, $email_body, $headers)) {
        header("Location: thankyou.html");
        exit;
    } else {
        error_log("Failed to send email to $to with subject $subject");
        echo '<p>Something went wrong, go back and try again!</p>';
    }
}
?>