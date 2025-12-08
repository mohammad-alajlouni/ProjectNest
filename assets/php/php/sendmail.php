<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $to = "projectnest926@gmail.com"; 
  $subject = "New Message from Contact Form";
  
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $subject_input = htmlspecialchars($_POST['subject']);
  $message = htmlspecialchars($_POST['message']);

  $headers = "From: $name <$email>\r\n";
  $fullMessage = "Name: $name\nEmail: $email\nSubject: $subject_input\n\nMessage:\n$message";

  if (mail($to, $subject, $fullMessage, $headers)) {
    echo "Message sent successfully!";
  } else {
    echo "Message failed to send.";
  }
}
?>