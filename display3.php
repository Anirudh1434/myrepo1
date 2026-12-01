<?php
	if(isset($_POST["login"])){
		$username = $_POST['username'];
		$password = $_POST['password'];

		if ($username == "Admin" && $password == "GodsGift") {
			echo "<h3>Welcome Admin!</h3>";
		} else {
			echo "<h3>Error: Invalid username or password!</h3>";
		}
	}
?>