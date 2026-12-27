<?php
$to = "ferditekin@outlook.com";
$subject = "Contact Form Submission";
$message = "Hello! Someone filled out your website form.";
$headers = "From: ferditekin@gmail.com";

mail($to, $subject, $message, $headers);
?>