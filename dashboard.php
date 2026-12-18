<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
$role = (int) $_SESSION["role_id"];

if ($role !== 1 && $role !== 2) {
    http_response_code(403);
    exit("Forbidden Action");
}
?>

<!DOCTYPE html>
<html lang="el">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Δημοτική Βιβλιοθήκη</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f7f8f5;
    margin: 0;
}

header {
    background: #245c45;
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

header a {
    color: white;
    text-decoration: none;
    background: #397b5d;
    padding: 10px 15px;
    border-radius: 6px;
}

.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
}

h2 {
    color: #245c45;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 10px #00000015;
    text-align: center;
}

.card a {
    display: block;
    color: white;
    background: #245c45;
    padding: 12px;
    border-radius: 6px;
    text-decoration: none;
}

@media (max-width: 600px) {
    header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

</head>

<body>

<header>
    <h1>Δημοτική Βιβλιοθήκη</h1>
    <a href="logout.php">Αποσύνδεση</a>
</header>

<div class="container">

<h2>
    Καλώς ήρθες,
    <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!
</h2>

<?php if ($role === 1): ?>

<p>Ρόλος: Member (Μέλος)</p>

<div class="cards">

    <div class="card">
        <h3>Αναζήτηση βιβλίων</h3>
        <a href="member_books.php">Προβολή</a>
    </div>

    <div class="card">
        <h3>Οι κρατήσεις μου</h3>
        <a href="member_reservations.php">Προβολή</a>
    </div>

    <div class="card">
        <h3>Οι δανεισμοί μου</h3>
        <a href="member_loans.php">Προβολή</a>
    </div>

</div>

<?php elseif ($role === 2): ?>

<p>Ρόλος: Librarian (Βιβλιοθηκονόμος)</p>

<div class="cards">

    <div class="card">
        <h3>Διαχείριση βιβλίων</h3>
        <a href="manage_books.php">Διαχείριση</a>
    </div>

    <div class="card">
        <h3>Διαχείριση κρατήσεων</h3>
        <a href="manage_reservations.php">Διαχείριση</a>
    </div>

    <div class="card">
        <h3>Διαχείριση δανεισμών</h3>
        <a href="manage_loans.php">Διαχείριση</a>
    </div>

</div>

<?php endif; ?>

</div>

</body>
</html>
