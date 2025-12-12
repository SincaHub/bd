<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // recipient email (must be your Strato email)
    $to = "info@bd-globalrecruiting.com";
    $subject = "New Contact Form Submission";

    // collect form fields
    $name       = htmlspecialchars($_POST['firstName']);
    $reference  = htmlspecialchars($_POST['lastName']);
    $email      = htmlspecialchars($_POST['email']);
    $phone      = htmlspecialchars($_POST['phone']);
    $msg        = htmlspecialchars($_POST['message']);

    // build the email body
    $message =
    "You received a new message from your website:\n\n" .
    "Name: $name\n" .
    "Reference: $reference\n" .
    "Email: $email\n" .
    "Phone: $phone\n\n" .
    "Message:\n$msg\n";

    // headers
    $headers = "From: info@bd-globalrecruiting.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // send the email
    mail($to, $subject, $message, $headers);

    // after sending email, redirect to thank-you page
    header("Location: thank-you.html");
    exit();
} else {
    // if someone tries to access directly
    echo "Access denied.";
}
?>
