<?php
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";
    $code = trim($_POST["code"] ?? "");

    $codes = [
        "1" => "MEMB2026",
        "2" => "LIBR2026"
    ];

    if (strlen($username) < 3 || strlen($username) > 100) {
        $message = "Μη έγκυρο όνομα χρήστη.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 150) {
        $message = "Μη έγκυρο email.";
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $message = "Ο κωδικός πρέπει να έχει 8 έως 72 bytes.";
    } elseif (!isset($codes[$role]) || $codes[$role] !== $code) {
        $message = "Λανθασμένος κωδικός ρόλου.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT user_id FROM users
             WHERE email = ? OR username = ?"
        );

        $stmt->execute([$email, $username]);

        if ($stmt->fetch()) {
            $message = "Ο χρήστης ή το email υπάρχει ήδη.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO users
                    (username, email, password_hash, role_id)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $username, $email, $hash, $role
                ]);

                header("Location: login.php?registered=1");
                exit;

            } catch (PDOException $e) {
                $message = "Η εγγραφή απέτυχε.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Εγγραφή - Δημοτική Βιβλιοθήκη</title>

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
    margin: 40px auto;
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

input, select {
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
    color: #b91c1c;
    text-align: center;
}
</style>
</head>

<body>

<div class="container">

<h2>Εγγραφή χρήστη</h2>

<p class="message">
    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
</p>

<form method="POST" onsubmit="return validateForm()">

<label for="username">Όνομα χρήστη</label>
<input type="text" name="username" id="username"
       minlength="3" maxlength="100" required>

<label for="email">Email</label>
<input type="email" name="email" id="email"
       maxlength="150" required>

<label for="password">Κωδικός πρόσβασης</label>
<input type="password" name="password" id="password"
       minlength="8" maxlength="72" required>

<label for="role">Ρόλος χρήστη</label>
<select name="role" id="role" required>
    <option value="">Επιλέξτε ρόλο</option>
    <option value="1">Member</option>
    <option value="2">Librarian</option>
</select>

<label for="code">Ειδικός κωδικός ρόλου</label>
<input type="password" name="code" id="code" required>

<button type="submit">Εγγραφή</button>

</form>

<p>Έχετε λογαριασμό; <a href="login.php">Σύνδεση</a></p>

<a href="index.php">Επιστροφή στην αρχική</a>

</div>

<script>
function validateForm() {

    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value;
    const passwordBytes = new TextEncoder().encode(password).length;

    if (username.length < 3) {
        alert("Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.");
        return false;
    }

    if (password.length < 8 || passwordBytes > 72) {
        alert("Μη αποδεκτό μήκος κωδικού.");
        return false;
    }

    return true;
}
</script>

</body>
</html>