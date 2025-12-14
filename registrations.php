<?php
$errors = [];
$success = "";
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $pass  = $_POST["password"];
    $cpass = $_POST["confirm_password"];

    if (empty($name)) {
        $errors["name"] = "Name is required";
    }

    if (empty($email)) {
        $errors["email"] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format";
    }

    if (empty($pass)) {
        $errors["password"] = "Password is required";
    } elseif (strlen($pass) < 8) {
        $errors["password"] = "Password must be at least 8 characters";
    }

    // Confirm Password
    if ($pass !== $cpass) {
        $errors["confirm_password"] = "Passwords do not match";
    }

    if (empty($errors)) {
        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        $users = json_decode(file_get_contents($file), true);

        foreach ($users as $user) {
            if ($user["email"] === $email) {
                $errors["email"] = "Email already exists";
                break;
            }
        }

        if (empty($errors)) {
            $users[] = [
                "id" => uniqid(),
                "name" => $name,
                "email" => $email,
                "password" => password_hash($pass, PASSWORD_DEFAULT)
            ];

            file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

            $success = "Registration successful!";
            $name = "";
            $email = "";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="box">
    <h2>Register</h2>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" value="<?= htmlspecialchars($name) ?>">
        <small><?= $errors["name"] ?? "" ?></small>

        <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($email) ?>">
        <small><?= $errors["email"] ?? "" ?></small>

        <input type="password" name="password" placeholder="Password">
        <small><?= $errors["password"] ?? "" ?></small>

        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <small><?= $errors["confirm_password"] ?? "" ?></small>

        <button type="submit">Register</button>

    </form>
</div>

</body>
</html>
