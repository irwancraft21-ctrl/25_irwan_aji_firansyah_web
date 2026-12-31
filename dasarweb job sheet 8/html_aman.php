<!DOCTYPE html>
<html>
<head>
    <title>HTML Aman</title>
</head>
<body>
    <form method="post" action="">
        <label for="input">Input Teks:</label>
        <input type="text" name="input" id="input"><br><br>
        <label for="email">Email:</label>
        <input type="text" name="email" id="email"><br><br>
        <button type="submit">Kirim</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $input = $_POST['input'] ?? '';
        $inputAman = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        echo "<p>Hasil input aman: " . $inputAman . "</p>";

        $email = $_POST['email'] ?? '';
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<p>Email valid: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
        } else {
            echo "<p>Format email tidak valid.</p>";
        }
    }
    ?>
</body>
</html>