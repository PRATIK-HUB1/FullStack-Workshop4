<?php
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $pass  = $_POST["password"];
    $cpass = $_POST["confirm_password"];

    // Simple Validation
    if (empty($name)) {
        $errors["name"] = "Name is required";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Valid email is required";
    }

    if (strlen($pass) < 6) {
        $errors["password"] = "Password must be at least 6 characters";
    }

    if ($pass !== $cpass) {
        $errors["confirm"] = "Passwords do not match";
    }

    // If no errors
    if (empty($errors)) {

        // If file doesn't exist, create it
        if (!file_exists("users.json")) {
            file_put_contents("users.json", "[]");
        }

        // Read existing users
        $json = file_get_contents("users.json");
        $data = json_decode($json, true);

        // If json is invalid or empty, reset to array
        if (!is_array($data)) {
            $data = [];
        }

        // Hash password
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        // Create new user
        $newUser = [
            "name"     => $name,
            "email"    => $email,
            "password" => $hashed
        ];

        // Add user
        $data[] = $newUser;

        // Save back to JSON
        file_put_contents("users.json", json_encode($data, JSON_PRETTY_PRINT));

        $message = "✅ Registration successful!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Simple Registration</title>
</head>
<body>

<h2>User Registration</h2>

<form method="post">
    <label>Name:</label><br>
    <input type="text" name="name"><br>
    <span style="color:red"><?php echo $errors["name"] ?? ""; ?></span><br>

    <label>Email:</label><br>
    <input type="text" name="email"><br>
    <span style="color:red"><?php echo $errors["email"] ?? ""; ?></span><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <span style="color:red"><?php echo $errors["password"] ?? ""; ?></span><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password"><br>
    <span style="color:red"><?php echo $errors["confirm"] ?? ""; ?></span><br><br>

    <button type="submit">Register</button>
</form>

<h3 style="color:green;"><?php echo $message; ?></h3>

</body>
</html>