<?php
session_start();
require_once 'db.php';

$message = "";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

if (isset($_GET["registered"])) {
    $message = "Η εγγραφή ολοκληρώθηκε επιτυχώς!";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || empty($password)) {

        $message = "Συμπληρώστε σωστά τα στοιχεία σας.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = ?"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify(
            $password, $user["password_hash"]
        )) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role_id"] = $user["role_id"];

            header("Location: dashboard.php");
            exit;

        } else {
            $message = "Λανθασμένο email ή κωδικός.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Σύνδεση - Δημοτική Βιβλιοθήκη</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #e4eee5;
    margin: 0;
    padding: 20px;
}

.container {
    max-width: 450px;
    margin: 60px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #00000015;
}

h2 {
    text-align: center;
    color: #245c45;
}

label {
    display: block;
    margin-top: 15px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: #245c45;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

a {
    color: #245c45;
}

.message {
    text-align: center;
    color: #245c45;
}
</style>

</head>

<body>

<div class="container">

<h2>Σύνδεση χρήστη</h2>

<p class="message">
    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
</p>

<form method="POST">

<label for="email">Email</label>
<input type="email" name="email" id="email" required>

<label for="password">Κωδικός πρόσβασης</label>
<input type="password" name="password" id="password" required>

<button type="submit">Σύνδεση</button>

</form>

<p>Δεν έχετε λογαριασμό;
<a href="register.php">Εγγραφή</a></p>

<a href="index.php">Επιστροφή στην αρχική</a>

</div>

</body>
</html>