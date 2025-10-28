<?php
// hash_admin.php

// Cek apakah form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    // Hash password menggunakan password_hash()
    $hash = password_hash($password, PASSWORD_DEFAULT);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Generate Password Hash</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }

        input[type="text"],
        input[type="submit"] {
            padding: 10px;
            width: 300px;
            margin-bottom: 10px;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background-color: #f3f3f3;
            border: 1px solid #ccc;
            width: fit-content;
        }
    </style>
</head>

<body>
    <h2>🔐 Generator Password Hash</h2>
    <form method="POST">
        <input type="text" name="password" placeholder="Masukkan password..." required />
        <br>
        <input type="submit" value="Generate Hash" />
    </form>

    <?php if (!empty($hash)): ?>
        <div class="hasil">
            <strong>Hasil Hash:</strong><br>
            <code><?= htmlspecialchars($hash) ?></code>
        </div>
    <?php endif; ?>
</body>

</html>