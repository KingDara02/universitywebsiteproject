<?php
$name = $_POST['name'];
$visitor_ email= $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_from = 'tofadesamuel0211@gmail.com';

$email_subject = 'New form submission'

$email_body = "User Name: $name.\n".
               "User email: $vistor_email.\n".
               "Subject: $subject.\n".
               "User Message: message.\n";

$to = 'tofadesamuel1@gmail.com'

$headers= "From: $emailfrom \r\n";

$headers .= "Reply-To: $vistor_email \r\n";

mail($to,$email_subject,$headers);

header("Location: contact.html");
?>