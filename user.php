<html>
<head>
	<h1> Registration Details </h1>
</head>
<body>
<?php

$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$phone = $_POST['phone'];

echo "<h2>Registration Details</h2>";

echo "Username: " . $username . "<br><br>";
echo "Password: " . $password . "<br><br>";
echo "Email: " . $email . "<br><br>";
echo "Phone Number: " . $phone . "<br><br>";

?>