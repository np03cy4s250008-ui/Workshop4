<?php
// Initialize variables
$name = $email = "";
$errors = [];
$success = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Collecting form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // ---------------- VALIDATION ----------------

    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters.";
    } elseif (!preg_match('/[!@#$%^&*]/', $password)) {
        $errors['password'] = "Password must contain at least one special character.";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // If no errors → save user
    if (empty($errors)) {

        $file = "users.json";

        // Read existing users
        if (file_exists($file)) {
            $json_data = file_get_contents($file);
            $users = json_decode($json_data, true);
        } else {
            $errors['file'] = "User storage file not found.";
        }

        if (!isset($errors['file'])) {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Create user array
            $newUser = [
                "name" => $name,
                "email" => $email,
                "password" => $hashedPassword
            ];

            // Add new user
            $users[] = $newUser;

            // Save back to JSON
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registration successful!";
                // Clear fields
                $name = $email = "";
            } else {
                $errors['file'] = "Error writing to JSON file.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: #eef2f7;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card {
        width: 380px;
        background: #fff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 10px 35px rgba(0,0,0,0.10);
        animation: fadeIn 0.5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0px); }
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #2c3e50;
        font-weight: 600;
    }

    label {
        font-size: 14px;
        color: #34495e;
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
    }

    input {
        width: 100%;
        padding: 6px;
        border: 1px solid #d0d7de;
        border-radius: 8px;
        margin-bottom: 14px;
        font-size: 14px;
        transition: 0.25s;
    }

    input:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 6px rgba(74,144,226,0.4);
        outline: none;
    }

    button {
        width: 100%;
        padding: 13px;
        background: #4a90e2;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin-top: 5px;
        font-weight: 600;
        transition: 0.3s;
    }

    button:hover {
        background: #357ABD;
    }

    .error {
        color: #e74c3c;
        font-size: 13px;
        margin-top: -10px;
        margin-bottom: 10px;
    }

    .success {
        text-align: center;
        margin-top: 15px;
        font-size: 15px;
        color: #27ae60;
        font-weight: 600;
    }
</style>

</head>
<body>

<div class="card">
<h2>Create an Account</h2>

<form method="POST" action="">

    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
    <div class="error"><?php echo $errors['name'] ?? ''; ?></div>

    <label>Email</label>
    <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>">
    <div class="error"><?php echo $errors['email'] ?? ''; ?></div>

    <label>Password</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors['password'] ?? ''; ?></div>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors['confirm_password'] ?? ''; ?></div>

    <button type="submit">Register</button>
</form>

<?php if ($success): ?>
    <div class="success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if (isset($errors['file'])): ?>
    <div class="error"><?php echo $errors['file']; ?></div>
<?php endif; ?>

</div>

</body>
</html>
