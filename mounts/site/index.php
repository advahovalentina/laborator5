<?php
// простейший «роутер» через ?page=
$page = $_GET['page'] ?? 'home';

// обработка формы (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['message'])) {
    $row = date('c') . "," . str_replace([",", "\n"], " ", $_POST['name']) . "," . str_replace([",", "\n"], " ", $_POST['message']) . PHP_EOL;
    @file_put_contents(__DIR__ . '/data/submissions.csv', $row, FILE_APPEND | LOCK_EX);
    $flash = "Спасибо! Сообщение сохранено.";
}

function render($contentFile, $vars = []) {
    extract($vars);
    ?><!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Лаба №5: Nginx + PHP-FPM</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
  <header>
    <h1>Лабораторная №5</h1>
    <nav>
      <a href="/index.php?page=home">Главная</a>
      <a href="/index.php?page=contact">Форма</a>
      <a href="/index.php?page=phpinfo">phpinfo()</a>
      <a href="/index.php?page=submissions">Заявки</a>
    </nav>
  </header>
  <main>
    <?php if (!empty($flash)): ?><div class="flash"><?=$flash?></div><?php endif; ?>
    <?php include __DIR__ . "/pages/$contentFile.php"; ?>
  </main>
  <footer>© <?php echo date('Y'); ?>, демо для Nginx+PHP-FPM</footer>
</body>
</html><?php
}

switch ($page) {
  case 'home':        render('home'); break;
  case 'contact':     render('contact'); break;
  case 'submissions': render('submissions'); break;
  case 'phpinfo':     phpinfo(); break;
  default:            http_response_code(404); render('home', ['flash' => 'Страница не найдена']); break;
}
