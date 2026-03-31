<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = htmlspecialchars($_POST['name']);
$phone = htmlspecialchars($_POST['phone']);

$to = "contact@elitelisten.com";
$subject = "New Free Hearing Test Booking - EliteListen";

$message = "
New Hearing Test Booking

Name: $name
Phone: $phone
";

$headers = "From: website@elitelisten.com\r\n";
$headers .= "Reply-To: contact@elitelisten.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

mail($to, $subject, $message, $headers);

echo "<script>
alert('Thank you! Our team will contact you shortly.');
window.location.href=document.referrer;
</script>";

}

?>