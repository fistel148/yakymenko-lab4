<?php
// Лабораторна робота №4, варіант 3. Якименко Даніл
// Сценарій проходження форми логіну. Правильні логіни та паролі
// зберігаються у текстовому файлі users.txt у форматі «логін;пароль».

$usersFile = "users.txt";
$message = "";
$success = false;
$login = "";

// Зчитування облікових записів з файлу в асоціативний масив
function readUsers($fileName)
{
    $users = [];
    if (!file_exists($fileName)) {
        return $users;
    }
    $lines = file($fileName, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = explode(";", $line);
        if (count($parts) == 2) {
            $users[trim($parts[0])] = trim($parts[1]);
        }
    }
    return $users;
}

// Обробка форми, надісланої методом POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = isset($_POST["login"]) ? trim($_POST["login"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($login == "" || $password == "") {
        $message = "Помилка: заповніть обидва поля.";
    } else {
        $users = readUsers($usersFile);
        if (isset($users[$login]) && $users[$login] === $password) {
            $success = true;
            $message = "Ви залогінені! Вітаємо, " . htmlspecialchars($login) . ".";
        } else {
            $message = "Помилка: неправильний логін або пароль.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Лабораторна робота №4 – Якименко Даніл</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <h1>Вхід до особистого кабінету</h1>

    <?php if ($message != ""): ?>
      <p class="<?= $success ? "ok" : "error" ?>"><?= $message ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
      <p>Поточний час на сервері: <?= date("d.m.Y H:i:s") ?></p>
      <p><a href="index.php">Вийти</a></p>
    <?php else: ?>
      <form action="index.php" method="post">
        <p>
          <label for="login">Логін:</label><br>
          <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>">
        </p>
        <p>
          <label for="password">Пароль:</label><br>
          <input type="password" id="password" name="password">
        </p>
        <p><button type="submit">Увійти</button></p>
      </form>
    <?php endif; ?>
  </div>
  <p class="footer">&copy; 2026 Якименко Даніл, група КІУКІу-25-1</p>
</body>
</html>
