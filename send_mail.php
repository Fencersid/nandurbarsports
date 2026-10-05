<?php
session_start();

if(isset($_POST['submit'])){

  $cooldown = 300; // 5 minutes
  $ip = $_SERVER['REMOTE_ADDR']; // user IP
  $from = $_POST['email'];
  $log_file = 'mail_log.txt'; // file to store last submit time

  // READ LOG FILE
  $logs = [];
  if(file_exists($log_file)){
    $logs = json_decode(file_get_contents($log_file), true);
  }

  // CHECK IF IP OR EMAIL TRIED IN LAST 5 MIN
  $now = time();
  if(isset($logs[$ip]) && ($now - $logs[$ip]['time']) < $cooldown){
    $wait = $cooldown - ($now - $logs[$ip]['time']);
    $minutes = ceil($wait / 60);
    echo "<script>alert('या IP वरून आधीच मेल पाठवला आहे. कृपया $minutes मिनिटानंतर प्रयत्न करा.'); window.location='contact.php';</script>";
    exit;
  }

  if(isset($logs[$from]) && ($now - $logs[$from]['time']) < $cooldown){
    $wait = $cooldown - ($now - $logs[$from]['time']);
    $minutes = ceil($wait / 60);
    echo "<script>alert('या ईमेल वरून आधीच मेल पाठवला आहे. कृपया $minutes मिनिटानंतर प्रयत्न करा.'); window.location='contact.php';</script>";
    exit;
  }

  $to = "dsonbd@gmail.com"; 
  $full_name = $_POST['full_name'];
  $phone = $_POST['phone'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];

  $email_subject = "नवीन चौकशी: " . $subject;

  $email_body = "
नाव: $full_name
ईमेल: $from
फोन: $phone
विषय: $subject

संदेश:
$message
";

  $headers = "From: $from\r\n";
  $headers .= "Reply-To: $from\r\n";
  $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

  // SEND MAIL
  if(mail($to, $email_subject, $email_body, $headers)){
    
    // SAVE IP AND EMAIL WITH CURRENT TIME
    $logs[$ip] = ['time' => $now];
    $logs[$from] = ['time' => $now];
    file_put_contents($log_file, json_encode($logs));

    echo "<script>alert('आपला संदेश पाठवला गेला. धन्यवाद!'); window.location='contact.php';</script>";
  } else {
    echo "<script>alert('क्षमस्व, संदेश पाठवता आला नाही.'); window.location='contact.php';</script>";
  }
}
?>