<?php
session_start();

$servername = "localhost";
$valid=false;


// Check if user is already logged in, redirect to dashboard
if(isset($_SESSION['username'])) {
header("Location: dashboard.php");
exit();
}
// PHP logic for handling form submission and showing error will go here
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
// 1. Get username and password from $_POST
	$username = trim($_POST['username'] ?? '');
	$password = $_POST['password'] ?? '';

// 2. Connect to DB (mysqli_connect)
	if ($username !== '' && $password !== ''){
		$connect = mysqli_connect($servername, "root", "", "user_auth");
		// 3. Prepare a query to select user by username
		$sql = "SELECT username, password_hash FROM users WHERE username = ? LIMIT 1";

		if ($stmt = $connect->prepare($sql)){
			$stmt-> bind_param("s", $username);

			// 4. Execute query and get result
			$stmt -> execute();
			$result = $stmt->get_result();

			// 5. If user exists, get the stored password_hash
			if($user = $result->fetch_assoc()){
				// 6. Use password_verify() to check if submitted password matches the hash
				if(password_verify($password, $user['password_hash'])){
					$valid = true;
					$username = $user['username'];
				}

			}
			$stmt->close();
		}
		$connect->close();
	}






// 7. If it matches:
//
//  - Set $_SESSION['username'] = $username;
	if($valid){
		session_regenerate_id(true);
		$_SESSION['username'] = $username;
		header("Location: dashboard.php");
		exit();

	}
	else{
		$error = "Invalid username or password.";
	}
// //
//  - Redirect to dashboard.php
// 8. Else, set $error = "Invalid username or password.";


}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST" action="">
Username: <input type="text" name="username" required><br><br>
Password: <input type="password" name="password" required><br><br>
<input type="submit" value="Login">
</form>
</body>
</html>