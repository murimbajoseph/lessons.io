<?<php>
$name=$_POST['name'];
$visitor_email=$_POST['email'];
$subjects=$_POST['subjects'];
$message=$_POST['message'];

$email_from='joseph@website.com';
$email_subject='New Form Submission';
$email_body="User Name: $name.\n".
               "User Email: $visitor_email.\n".
               "Subjects: $subjects.\n".
               "User Message: $message.\n";
$to='murimbajoseph@gmail.com'
$headers="From: $email_from\r\n";
$headers.="Reply-To: $visitor_email\r\n";
mail($to,$email_subject,$email_body,$headers);
header("Location: contact.html");


?>