<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$errors = [];
$success = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // ---- VALIDATION ----
    if (empty($name)) {
        $errors['name'] = "Name is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Enter a valid email";
    }

    if (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match";
    }

    // If no errors, save user to JSON
    if (empty($errors)) {

        $jsonFile = "users.json";

        // If file doesn't exist, create it with empty array
        if (!file_exists($jsonFile)) {
            file_put_contents($jsonFile, "[]");
        }

        // Read old data
        $users = json_decode(file_get_contents($jsonFile), true);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user data
        $newUser = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Add to array
        $users[] = $newUser;

        // Save back to JSON
        if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
            $success = "Registration Successful!";
        } else {
            $errors['general'] = "Error writing to users.json";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body{ font-family: Arial; width: 400px; margin: auto; }
        .error{ color: red; font-size: 14px; }
        .success{ color: green; margin-top: 10px; }
        input{ width: 100%; padding: 8px; margin: 5px 0; }
        button{ padding: 10px; width: 100%; background: blue; color: white; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <div class="error"><?php echo $errors['name'] ?? ""; ?></div>

    <label>Email:</label>
    <input type="text" name="email" value="<?php echo $email; ?>">
    <div class="error"><?php echo $errors['email'] ?? ""; ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors['password'] ?? ""; ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors['confirm_password'] ?? ""; ?></div>

    <div class="error"><?php echo $errors['general'] ?? ""; ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
