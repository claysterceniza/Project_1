<?php
// Array of users (username, email, password)
$users = array(
    array("Dave", "silva@gmail.com", "12345"),
    array("Tyson", "ceniza@gmail.com", "password"),
    array("Alden", "gerasta@gmail.com", "pogi123")
);

$message = "";

// Check if login button is clicked
if (isset($_POST['btnLogin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $found = false;

    foreach ($users as $user) {
        if ($user[0] == $username && $user[2] == $password) {
            $found = true;
            break;
        }
    }

    if ($found) {
        $message = "✅ Welcome, " . $username . "!";
    } else {
        $message = "❌ Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Result</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background: #f0e9e9ff;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            text-align: center;
            width: 350px;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login Result</h2>
        <p><?php echo $message; ?></p>
        <a href="index.php">Back to Login</a>
    </div>
</body>
</html>